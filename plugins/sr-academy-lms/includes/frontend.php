<?php
if (!defined('ABSPATH')) exit;
function sr_lms_input(string $key,string $method='GET'): string {$source=$method==='POST'?$_POST:$_GET;return isset($source[$key])&&is_string($source[$key])?wp_unslash($source[$key]):'';}
function sr_lms_return_url(string $candidate=''): string {
    $fallback=sr_lms_page_url('dashboard');$candidate=trim($candidate);
    if($candidate==='')return $fallback;
    $valid=wp_validate_redirect($candidate,$fallback);if($valid==='')return $fallback;
    $parts=wp_parse_url($valid);if($parts===false)return $fallback;
    if(isset($parts['scheme'])&&!in_array(strtolower($parts['scheme']),['http','https'],true))return $fallback;
    if(!isset($parts['scheme']))return str_starts_with($valid,'/')&&!str_starts_with($valid,'//')?home_url($valid):$fallback;
    return $valid;
}
function sr_lms_email_is_verified(int $user_id): bool {
    $status=get_user_meta($user_id,'sr_lms_email_verified',true);
    if($status===''||$status==='1')return true;
    return $status==='0'&&is_user_logged_in()&&get_current_user_id()===$user_id&&(int)get_user_meta($user_id,'sr_lms_payment_access_until',true)>time();
}

/** Allow the email address shown in purchase emails to be used at student login. */
add_filter('authenticate', static function($user, $username, $password) {
    if ($user instanceof WP_User || !is_string($username) || !is_email($username) || !is_string($password) || $password === '') { return $user; }
    $account = get_user_by('email', sanitize_email($username));
    if (!$account) { return $user; }
    return wp_authenticate_username_password($user, $account->user_login, $password);
}, 30, 3);
function sr_lms_send_verification(int $user_id,string $return=''): bool {
    $user=get_userdata($user_id);if(!$user||sr_lms_email_is_verified($user_id))return false;
    try{$token=bin2hex(random_bytes(32));}catch(Throwable $e){return false;}
    update_user_meta($user_id,'sr_lms_email_verify_hash',hash('sha256',$token));update_user_meta($user_id,'sr_lms_email_verify_expires',time()+48*HOUR_IN_SECONDS);
    $url=add_query_arg(['action'=>'sr_lms_verify_email','uid'=>$user_id,'token'=>$token,'return_to'=>sr_lms_return_url($return)],admin_url('admin-post.php'));
    return function_exists('sr_lms_send_email')&&sr_lms_send_email('verification',$user_id,['verify_url'=>$url]);
}
function sr_lms_verify_email_handler(): void {
    $user_id=isset($_GET['uid'])?absint($_GET['uid']):0;$token=isset($_GET['token'])&&is_string($_GET['token'])?sanitize_text_field(wp_unslash($_GET['token'])):'';$user=$user_id?get_userdata($user_id):false;
    if(!$user||!preg_match('/^[a-f0-9]{64}$/D',$token)){wp_safe_redirect(sr_lms_page_url('student-portal',['notice'=>'verification-invalid']));exit;}
    if(sr_lms_email_is_verified($user_id)){wp_safe_redirect(sr_lms_page_url('student-portal',['notice'=>'already-verified']));exit;}
    $saved=(string)get_user_meta($user_id,'sr_lms_email_verify_hash',true);$expires=(int)get_user_meta($user_id,'sr_lms_email_verify_expires',true);
    if(!$saved||!$expires||$expires<time()||!hash_equals($saved,hash('sha256',$token))){wp_safe_redirect(sr_lms_page_url('student-portal',['notice'=>$expires&&$expires<time()?'verification-expired':'verification-invalid','mode'=>'resend']));exit;}
    update_user_meta($user_id,'sr_lms_email_verified','1');delete_user_meta($user_id,'sr_lms_email_verify_hash');delete_user_meta($user_id,'sr_lms_email_verify_expires');wp_set_current_user($user_id);wp_set_auth_cookie($user_id,false,is_ssl());do_action('wp_login',$user->user_login,$user);
    if(function_exists('sr_lms_send_email'))sr_lms_send_email('welcome',$user_id);
    $return=isset($_GET['return_to'])&&is_string($_GET['return_to'])?sr_lms_return_url(wp_unslash($_GET['return_to'])):sr_lms_page_url('dashboard');wp_safe_redirect(add_query_arg('notice','email-verified',$return));exit;
}
function sr_lms_auth_redirect(string $code,string $return='',string $mode='login'): void {wp_safe_redirect(sr_lms_page_url('student-portal',['notice'=>$code,'mode'=>$mode,'redirect_to'=>sr_lms_return_url($return)]));exit;}

function sr_lms_student_password_account($user): bool {
    return $user instanceof WP_User && in_array('subscriber', $user->roles, true) && !user_can($user, 'edit_posts');
}

function sr_lms_password_reset_url(string $login, string $key, $user): string {
    if (sr_lms_student_password_account($user)) {
        return sr_lms_page_url('student-portal', ['mode'=>'reset-password', 'key'=>$key, 'login'=>$login]);
    }
    return network_site_url('wp-login.php?action=rp&key='.rawurlencode($key).'&login='.rawurlencode($login), 'login');
}

function sr_lms_password_reset_cookie_name(): string {
    return 'sr-lms-reset-' . COOKIEHASH;
}

function sr_lms_password_reset_cookie(string $name): array {
    $value = $_COOKIE[$name] ?? '';
    return is_string($value) ? array_pad(explode(':', wp_unslash($value), 2), 2, '') : ['', ''];
}

function sr_lms_set_password_reset_cookie(string $value): bool {
    $path = wp_parse_url(sr_lms_page_url('student-portal'), PHP_URL_PATH) ?: '/';
    return setcookie(sr_lms_password_reset_cookie_name(), $value, [
        'expires'=>$value === '' ? time() - HOUR_IN_SECONDS : 0,
        'path'=>$path, 'secure'=>is_ssl(), 'httponly'=>true, 'samesite'=>'Lax',
    ]);
}

function sr_lms_start_student_password_reset(string $login, string $key): void {
    sr_lms_private_headers();
    header('Referrer-Policy: no-referrer');
    $account = check_password_reset_key($key, $login);
    if (!sr_lms_student_password_account($account)) sr_lms_auth_redirect('password-link-invalid', '', 'recover');
    if (!sr_lms_set_password_reset_cookie($login . ':' . $key)) wp_die('Could not start password setup. Reopen the link in your email.', 'Password setup', ['response'=>500]);
    wp_safe_redirect(sr_lms_page_url('student-portal', ['mode'=>'reset-password']));
    exit;
}

function sr_lms_redirect_legacy_student_reset(): void {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') return;
    if (isset($_GET['login'], $_GET['key'])) {
        [$login, $key] = [sr_lms_input('login'), sr_lms_input('key')];
    } else {
        [$login, $key] = sr_lms_password_reset_cookie('wp-resetpass-' . COOKIEHASH);
    }
    if ($login !== '' && sr_lms_student_password_account(get_user_by('login', $login))) {
        sr_lms_start_student_password_reset($login, $key);
    }
}
add_action('login_form_rp', 'sr_lms_redirect_legacy_student_reset');
add_action('login_form_resetpass', 'sr_lms_redirect_legacy_student_reset');

function sr_lms_handle_student_password_reset(): void {
    header('Referrer-Policy: no-referrer');
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'GET' && (isset($_GET['key']) || isset($_GET['login']))) {
        sr_lms_start_student_password_reset(sr_lms_input('login'), sr_lms_input('key'));
    }
    [$login, $key] = sr_lms_password_reset_cookie(sr_lms_password_reset_cookie_name());
    $account = check_password_reset_key($key, $login);
    if (!sr_lms_student_password_account($account)) {
        sr_lms_set_password_reset_cookie('');
        sr_lms_auth_redirect('password-link-invalid', '', 'recover');
    }
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') return;

    $action = 'sr_lms_reset_password_' . hash('sha256', $key);
    if (!wp_verify_nonce(sr_lms_input('_wpnonce', 'POST'), $action)) sr_lms_auth_redirect('password-form-expired', '', 'reset-password');
    $password = trim(sr_lms_input('pass1', 'POST'));
    $errors = new WP_Error();
    if (strlen($password) < 10 || strlen($password) > 4096 || $password !== trim(sr_lms_input('pass2', 'POST'))) {
        $errors->add('password_invalid', 'Enter the same password in both fields. Use 10 to 4096 characters.');
    }
    do_action('validate_password_reset', $errors, $account);
    if ($errors->has_errors()) sr_lms_auth_redirect('password-invalid', '', 'reset-password');
    reset_password($account, $password);
    sr_lms_set_password_reset_cookie('');
    if (get_current_user_id() === $account->ID) wp_clear_auth_cookie();
    sr_lms_auth_redirect('password-saved');
}

function sr_lms_auth_handler(): void {
    if(($_SERVER['REQUEST_METHOD']??'')!=='POST')wp_die('Use the account form.','Invalid request',['response'=>405]);
    check_admin_referer('sr_lms_auth');$mode=sr_lms_input('mode','POST');$return=sr_lms_return_url(sr_lms_input('redirect_to','POST'));
    if($mode==='logout'){wp_logout();wp_safe_redirect(sr_lms_page_url('student-portal',['notice'=>'logged-out']));exit;}
    if($mode==='resend'){$email=sanitize_email(sr_lms_input('email','POST'));$return=sr_lms_return_url(sr_lms_input('redirect_to','POST'));$user=is_email($email)?get_user_by('email',$email):false;if($user&&!sr_lms_email_is_verified((int)$user->ID)){$sent=(array)get_user_meta($user->ID,'sr_lms_verification_resends',true);$sent=array_values(array_filter($sent,static fn($time)=>is_numeric($time)&&(int)$time>time()-HOUR_IN_SECONDS));if(count($sent)<3){$sent[]=time();update_user_meta($user->ID,'sr_lms_verification_resends',$sent);sr_lms_send_verification((int)$user->ID,$return);}}wp_safe_redirect(sr_lms_page_url('student-portal',['notice'=>'resend-sent']));exit;}
    if(is_user_logged_in()){wp_safe_redirect($return);exit;}
    if($mode==='login'){
        $email=sanitize_email(sr_lms_input('email','POST'));$user=wp_signon(['user_login'=>$email,'user_password'=>sr_lms_input('password','POST'),'remember'=>!empty($_POST['remember'])],is_ssl());
        if(is_wp_error($user))sr_lms_auth_redirect('login-error',$return);
        if(!sr_lms_email_is_verified((int)$user->ID)){wp_logout();sr_lms_auth_redirect('verification-required',$return);}
        if(function_exists('sr_lms_send_email'))sr_lms_send_email('login',(int)$user->ID);
        wp_safe_redirect($return);exit;
    }
    if($mode==='register'){
        if(!get_option('users_can_register'))sr_lms_auth_redirect('registration-disabled',$return,'signup');
        $name=sanitize_text_field(sr_lms_input('name','POST'));$email=sanitize_email(sr_lms_input('email','POST'));$password=sr_lms_input('password','POST');
        if(!$name||!is_email($email)||strlen($password)<10||strlen($password)>4096)sr_lms_auth_redirect('registration-invalid',$return,'signup');
        if(email_exists($email))sr_lms_auth_redirect('registration-error',$return,'signup');
        $username=sanitize_user(strstr($email,'@',true),true);if(!$username)$username='student';$base=$username;$suffix=1;while(username_exists($username))$username=$base.'-'.$suffix++;
        $id=wp_insert_user(['user_login'=>$username,'user_email'=>$email,'user_pass'=>$password,'display_name'=>$name,'first_name'=>$name,'role'=>'subscriber']);
        if(is_wp_error($id))sr_lms_auth_redirect('registration-error',$return,'signup');
        update_user_meta((int)$id,'sr_lms_email_verified','0');$sent=sr_lms_send_verification((int)$id,$return);wp_safe_redirect(sr_lms_page_url('student-portal',['notice'=>$sent?'verification-sent':'verification-mail-error']));exit;
    }
    if($mode==='recover'){
        $email=sanitize_email(sr_lms_input('email','POST'));if(is_email($email))retrieve_password($email);
        sr_lms_auth_redirect('recovery-sent',$return,'recover');
    }sr_lms_auth_redirect('login-error',$return);
}
function sr_lms_guard_pages(): void {
    if(is_page(['learn','dashboard','student-portal','enroll']))sr_lms_private_headers();
    if(is_page('student-portal')&&sr_lms_input('mode')==='reset-password'){sr_lms_handle_student_password_reset();return;}
    if(is_user_logged_in()&&!sr_lms_email_is_verified(get_current_user_id())&&is_page(['dashboard','enroll','learn'])){wp_logout();wp_safe_redirect(sr_lms_page_url('student-portal',['notice'=>'verification-required','mode'=>'resend']));exit;}
    if(is_page('dashboard')&&!is_user_logged_in()){wp_safe_redirect(sr_lms_page_url('student-portal',['redirect_to'=>sr_lms_page_url('dashboard')]));exit;}
    if(!is_page('learn'))return;
    $course=sr_lms_id(sr_lms_input('course')?:'speakathon');
    if(!$course||!isset(sr_lms_catalog()[$course]))wp_die('This course could not be found.','Course not found',['response'=>404]);
    if(!is_user_logged_in()){wp_safe_redirect(sr_lms_page_url('student-portal',['redirect_to'=>sr_lms_page_url('learn',['course'=>$course])]));exit;}
    if(!sr_lms_has_access(get_current_user_id(),$course)){wp_safe_redirect(sr_lms_page_url('enroll',['course'=>$course,'notice'=>'enrollment-required']));exit;}
}
function sr_lms_enqueue(): void {
    wp_enqueue_style('sr-lms',SR_LMS_URL.'assets/lms.css',[],(string) filemtime(SR_LMS_DIR.'assets/lms.css'));
    if(is_page('student-portal')){
        wp_enqueue_script('sr-lms-auth',SR_LMS_URL.'assets/auth.js',[],SR_LMS_VERSION,true);
    }
    if(!is_page('learn'))return;
    $course=sr_lms_id(sr_lms_input('course')?:'speakathon');$state=sr_lms_student_state(get_current_user_id(),$course);if(!$state)return;
    $player_version = (string) filemtime(SR_LMS_DIR . 'assets/academy-learn.js');
    wp_enqueue_script('sr-lms-player',SR_LMS_URL.'assets/academy-learn.js',[],$player_version,true);
    wp_add_inline_script('sr-lms-player','window.SR_LMS='.wp_json_encode(['restUrl'=>rest_url('sr-lms/v1/'),'nonce'=>wp_create_nonce('wp_rest'),'state'=>$state,'dashboardUrl'=>sr_lms_page_url('dashboard')],JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT).';','before');
}
function sr_lms_notice(): void {
    $password_notices = [
        'password-link-invalid'=>'This password link is invalid or has expired. Request a new link below.',
        'password-form-expired'=>'The password form expired. Enter your password again.',
        'password-invalid'=>'Use a password of at least 10 characters and enter the same password in both fields.',
        'password-saved'=>'Your password is ready. Sign in with your email address to open your courses.',
    ];
    $password_notice = $password_notices[sr_lms_input('notice')] ?? '';
    if ($password_notice !== '') {
        echo '<p class="sr-lms-notice" role="status">' . esc_html($password_notice) . '</p>';
        return;
    }
    $notices=['login-error'=>'The email or password was not accepted. Please try again.','registration-disabled'=>'Student registration is currently closed. Please contact the academy.','registration-invalid'=>'Enter your name, a valid email and a password of at least 10 characters.','registration-error'=>'We could not create this account. Try signing in or recovering your password.','recovery-sent'=>'If an account matches that address, WordPress will send a password reset link.','logged-out'=>'You have signed out.','requested'=>'Your enrollment request is pending administrator review. No payment has been taken.','enrollment-required'=>'Request enrollment to access this classroom.','invalid-offer'=>'Please choose a course or package.','verification-sent'=>'Your account was created. Check your inbox for a confirmation link before signing in.','verification-mail-error'=>'Your account was created, but the confirmation email could not be sent. Check your address and try resending, or contact the academy.','verification-required'=>'Please confirm your email address before accessing your student account.','verification-expired'=>'That confirmation link has expired. Request a fresh link below.','verification-invalid'=>'That confirmation link is invalid. Request a fresh link below.','already-verified'=>'Your email address is already confirmed. You can sign in.','email-verified'=>'Your email is confirmed. Your student account is ready.','resend-sent'=>'If that address needs confirmation, a fresh email will arrive shortly. Check your inbox and spam folder.' ];
    $notice=sr_lms_input('notice');if(isset($notices[$notice])){echo '<p class="sr-lms-notice" role="status">'.esc_html($notices[$notice]);if(in_array($notice,['verification-required','verification-expired','verification-invalid','verification-mail-error'],true))echo ' <a href="'.esc_url(sr_lms_page_url('student-portal',['mode'=>'resend','redirect_to'=>sr_lms_return_url(sr_lms_input('redirect_to'))])).'">Resend confirmation email</a>';echo '</p>';}
}
function sr_lms_auth_fields(string $mode,string $return): void {echo '<input type="hidden" name="action" value="sr_lms_auth"><input type="hidden" name="mode" value="'.esc_attr($mode).'"><input type="hidden" name="redirect_to" value="'.esc_attr($return).'">';wp_nonce_field('sr_lms_auth');}
function sr_lms_logout_form(): void {echo '<form action="'.esc_url(admin_url('admin-post.php')).'" method="post" class="sr-lms-inline">';sr_lms_auth_fields('logout',sr_lms_page_url('student-portal'));echo '<button class="lms-text-button" type="submit">Sign out</button></form>';}
function sr_lms_profile_handler(): void {
    if(!is_user_logged_in())wp_die('Please sign in to edit your profile.','Account',['response'=>401]);
    check_admin_referer('sr_lms_profile');$user=wp_get_current_user();$email=sanitize_email(sr_lms_input('email','POST'));$first=sanitize_text_field(sr_lms_input('first_name','POST'));$last=sanitize_text_field(sr_lms_input('last_name','POST'));$phone=sanitize_text_field(sr_lms_input('phone','POST'));
    if(!$email||!is_email($email)||($owner=email_exists($email))&&$owner!==(int)$user->ID){wp_safe_redirect(sr_lms_page_url('dashboard',['dashboard_tab'=>'profile','profile_result'=>'invalid']));exit;}
    $display=trim($first.' '.$last);$updated=wp_update_user(['ID'=>$user->ID,'user_email'=>$email,'first_name'=>$first,'last_name'=>$last,'display_name'=>$display?:$user->user_login]);
    if(is_wp_error($updated)){wp_safe_redirect(sr_lms_page_url('dashboard',['dashboard_tab'=>'profile','profile_result'=>'error']));exit;}
    update_user_meta($user->ID,'sr_lms_phone',$phone);wp_safe_redirect(sr_lms_page_url('dashboard',['dashboard_tab'=>'profile','profile_result'=>'saved']));exit;
}
function sr_lms_page_copy(string $page, string $field, string $fallback): void {
    if (function_exists('sr_page_content_text')) {
        sr_page_content_text($page, $field);
    } else {
        echo esc_html($fallback);
    }
}

function sr_lms_render_auth(): void {
    $return=sr_lms_return_url(sr_lms_input('redirect_to'));$mode=sr_lms_input('mode')?:'login';
    ?><section class="lms-auth-wrap lms-grid-bg"><div class="lms-container lms-auth-layout"><div class="lms-auth-intro"><span class="lms-eyebrow"><?php sr_lms_page_copy('student-portal', 'intro.label', 'CONFIDENCE ACADEMY'); ?></span><h1><?php sr_lms_page_copy('student-portal', 'intro.heading', 'Welcome to your Learning Space'); ?></h1><p><?php sr_lms_page_copy('student-portal', 'intro.description', 'Find your courses, revisit lessons and access your practice resources from one place.'); ?></p><div class="lms-auth-benefits"><div>✓ Your learning progress saved across devices</div><div>✓ Private course videos and worksheets</div><div>✓ A completion certificate when every lesson is complete</div></div><?php if(function_exists('sr_theme_asset')): ?><div class="lms-auth-signature"><img src="<?php echo esc_url(sr_theme_asset('assets/hero-seated.webp')); ?>" alt="Shalini Rathod" width="1100" height="1531"><div><strong>Shalini Rathod</strong><small>Confidence &amp; Image Coach</small></div></div><?php endif; ?><div class="lms-auth-orbit" aria-hidden="true">✳</div></div><div class="lms-auth-card"><?php sr_lms_notice();
    if($mode==='reset-password'){
        [, $key] = sr_lms_password_reset_cookie(sr_lms_password_reset_cookie_name());
        ?>
        <h2>Set your password</h2>
        <p>Choose a password for your Shalini Rathod Academy account.</p>
        <form class="lms-auth-form" method="post" action="<?php echo esc_url(sr_lms_page_url('student-portal',['mode'=>'reset-password'])); ?>">
            <?php wp_nonce_field('sr_lms_reset_password_' . hash('sha256', $key), '_wpnonce', false); ?>
            <label>New password<span class="sr-password-field"><input name="pass1" type="password" autocomplete="new-password" aria-describedby="student-password-hint" minlength="10" maxlength="4096" required><button class="sr-password-toggle" type="button" aria-label="Show password" aria-pressed="false"><svg class="sr-password-eye" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.7"/></svg><svg class="sr-password-eye-off" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 3 18 18M10.6 6.2A10.5 10.5 0 0 1 12 6c6.1 0 9.5 6 9.5 6a16 16 0 0 1-3.1 3.7M6.2 6.3C3.9 7.8 2.5 12 2.5 12a16 16 0 0 0 3.1 3.7M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg></button></span></label>
            <p id="student-password-hint" class="sr-lms-auth-note">Use at least 10 characters.</p>
            <label>Confirm password<span class="sr-password-field"><input name="pass2" type="password" autocomplete="new-password" minlength="10" maxlength="4096" required><button class="sr-password-toggle" type="button" aria-label="Show password" aria-pressed="false"><svg class="sr-password-eye" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.7"/></svg><svg class="sr-password-eye-off" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 3 18 18M10.6 6.2A10.5 10.5 0 0 1 12 6c6.1 0 9.5 6 9.5 6a16 16 0 0 1-3.1 3.7M6.2 6.3C3.9 7.8 2.5 12 2.5 12a16 16 0 0 0 3.1 3.7M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg></button></span></label>
            <button class="lms-primary full" type="submit">Save password</button>
        </form>
        <?php
    }
    elseif(is_user_logged_in()){$current=wp_get_current_user();if(!sr_lms_email_is_verified((int)$current->ID)){echo '<h2>Confirm your email</h2><p>Check your inbox to verify your address before opening your student dashboard.</p><a class="lms-primary full" href="'.esc_url(sr_lms_page_url('student-portal',['mode'=>'resend'])).'">Resend confirmation email</a>';}else{echo '<h2>Welcome, '.esc_html($current->display_name).'.</h2><p>Your account is ready.</p><a class="lms-primary full" href="'.esc_url(sr_lms_page_url('dashboard')).'">Go to your dashboard →</a>';}sr_lms_logout_form();}
    else { ?><nav class="lms-tabbar sr-lms-tabs" aria-label="Account views"><?php foreach(['login'=>'Login','signup'=>'Sign Up'] as $key=>$label)echo '<a '.($mode===$key?'aria-current="page"':'').' href="'.esc_url(sr_lms_page_url('student-portal',['mode'=>$key,'redirect_to'=>$return])).'">'.esc_html($label).'</a>'; ?></nav><?php
        if($mode==='resend'){?><h2>Resend confirmation</h2><p>Enter the email address you used to create your account. If it still needs confirmation, we’ll send a fresh link.</p><form class="lms-auth-form" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post"><?php sr_lms_auth_fields('resend',$return); ?><label>Email address<input type="email" name="email" autocomplete="email" required></label><button class="lms-primary full" type="submit">Send confirmation email</button></form><?php }
        elseif($mode==='signup'&&!get_option('users_can_register')){echo '<h2>Student registration is closed</h2><p>Please contact the academy to create your account.</p>';}
        else { ?><h2><?php echo $mode==='signup'?'Start your journey.':($mode==='recover'?'Reset your password.':'Welcome back.'); ?></h2><?php if($mode==='signup')echo '<p class="sr-lms-auth-note">We’ll email you a confirmation link. You can sign in and access courses after confirming.</p>'; ?><form class="lms-auth-form" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post"><?php sr_lms_auth_fields($mode==='signup'?'register':($mode==='recover'?'recover':'login'),$return);if($mode==='signup'): ?><label>Full name<input type="text" name="name" autocomplete="name" required maxlength="100"></label><?php endif; ?><label>Email address<input type="email" name="email" autocomplete="email" required></label><?php if($mode!=='recover'): ?><label><?php echo $mode==='signup'?'Create password':'Password'; ?><span class="sr-password-field"><input type="password" name="password" autocomplete="<?php echo $mode==='signup'?'new-password':'current-password'; ?>" <?php if($mode==='signup')echo 'minlength="10"'; ?> required><button class="sr-password-toggle" type="button" aria-label="Show password" aria-pressed="false"><svg class="sr-password-eye" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.7"/></svg><svg class="sr-password-eye-off" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 3 18 18M10.6 6.2A10.5 10.5 0 0 1 12 6c6.1 0 9.5 6 9.5 6a16 16 0 0 1-3.1 3.7M6.2 6.3C3.9 7.8 2.5 12 2.5 12s3.4 6 9.5 6c1.4 0 2.7-.4 3.8-1"/></svg></button></span></label><?php if($mode==='login'): ?><div class="sr-auth-remember-row"><label class="lms-checkbox"><input type="checkbox" name="remember" value="1"> Remember me</label><a href="<?php echo esc_url(sr_lms_page_url('student-portal',['mode'=>'recover','redirect_to'=>$return])); ?>">Forgot password?</a></div><?php endif;endif; if($mode==='recover'): ?><a class="sr-auth-back-link" href="<?php echo esc_url(sr_lms_page_url('student-portal',['mode'=>'login','redirect_to'=>$return])); ?>">← Back to login</a><?php endif; ?><button class="lms-primary full" type="submit"><?php echo $mode==='signup'?'Create student account':($mode==='recover'?'Send password reset link':'Login Now'); ?></button></form><?php }
    } ?><div class="lms-auth-end"><span>Explore your next step</span><?php if(!is_user_logged_in()&&$mode!=='resend'): ?><a href="<?php echo esc_url(sr_lms_page_url('student-portal',['mode'=>'resend'])); ?>">Resend confirmation</a><?php endif; ?><a href="<?php echo esc_url(sr_lms_page_url('courses')); ?>">Browse courses →</a></div></div></div></section><?php
}
function sr_lms_selected_offer(): string {return sr_lms_id(sr_lms_input('course')?:sr_lms_input('offer'));}
function sr_lms_render_enrollment(): void {
    $offer=sr_lms_selected_offer();$offers=sr_lms_offers();$selected=$offers[$offer]??null;
    ?><section class="lms-auth-wrap lms-grid-bg"><div class="lms-container sr-lms-enrollment"><span class="lms-eyebrow"><?php sr_lms_page_copy('enroll', 'course.label', 'YOUR NEXT CHAPTER'); ?></span><h1><?php echo esc_html($selected?$selected['title']:'Request course enrollment'); ?></h1><?php sr_lms_notice();if(!$selected){echo '<p>Choose a course to request administrator-approved access.</p><div class="sr-lms-course-grid">';foreach($offers as $slug=>$item)echo '<article class="lms-auth-card"><h2>'.esc_html($item['title']).'</h2><p>₹'.esc_html(number_format_i18n($item['price'],2)).'</p><a class="lms-primary" href="'.esc_url(sr_lms_page_url('enroll',['offer'=>$slug])).'">View enrollment →</a></article>';echo '</div>';}
    else { $scope=isset(sr_lms_catalog()[$offer])?'course':'services'; ?><div class="lms-auth-card"><p class="sr-lms-price">₹<?php echo esc_html(number_format_i18n(sr_lms_live_payment_check_active($scope) ? 1 : $selected['price'],2)); ?></p><?php if(function_exists('sr_lms_render_purchase') && sr_lms_render_purchase($offer)){echo '</div></div></section>';return;} ?><p>Enrollment is reviewed by the academy. Sending this request does not charge you or immediately unlock lessons.</p><?php if(in_array($offer,['comm-package','style-package'],true)): ?><p>Private coaching sessions are arranged directly with the academy. This portal manages the included self-paced course access; booking and coaching delivery are confirmed separately.</p><?php endif; ?><h2>Included course access</h2><ul><?php foreach($selected['courses'] as $slug)echo '<li>'.esc_html(sr_lms_catalog()[$slug]['title']).'</li>'; ?></ul><?php
        if(!is_user_logged_in())echo '<a class="lms-primary" href="'.esc_url(sr_lms_page_url('student-portal',['redirect_to'=>sr_lms_page_url('enroll',['offer'=>$offer])])).'">Sign in to request enrollment →</a>';
        else {
            global $wpdb;$status=$wpdb->get_var($wpdb->prepare('SELECT status FROM '.sr_lms_table('requests').' WHERE user_id=%d AND offer=%s',get_current_user_id(),$offer));$all=true;foreach($selected['courses'] as $slug)if(!sr_lms_has_access(get_current_user_id(),$slug))$all=false;
            if($all)echo '<p>You have access to the included course'.(count($selected['courses'])>1?'s':'').'.</p><a class="lms-primary" href="'.esc_url(sr_lms_page_url('dashboard')).'">Open your dashboard →</a>';
            elseif($status==='pending')echo '<p role="status"><strong>Request pending.</strong> The academy will review your enrollment. No payment has been taken.</p>';
            else { ?><form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post"><input type="hidden" name="action" value="sr_lms_enroll"><input type="hidden" name="offer" value="<?php echo esc_attr($offer); ?>"><?php wp_nonce_field('sr_lms_enroll'); ?><button class="lms-primary" type="submit">Request enrollment →</button></form><?php }
        } ?></div><?php } ?></div></section><?php
}
function sr_lms_enroll_handler(): void {
    if(($_SERVER['REQUEST_METHOD']??'')!=='POST')wp_die('Use the enrollment form.','Invalid request',['response'=>405]);check_admin_referer('sr_lms_enroll');$offer=sr_lms_id(sr_lms_input('offer','POST'));
    if(!is_user_logged_in()){wp_safe_redirect(sr_lms_page_url('student-portal',['redirect_to'=>sr_lms_page_url('enroll',['offer'=>$offer])]));exit;}
    if(!sr_lms_email_is_verified(get_current_user_id())){wp_logout();wp_safe_redirect(sr_lms_page_url('student-portal',['notice'=>'verification-required','mode'=>'resend']));exit;}
    if(function_exists('sr_lms_manual_requests_enabled')&&!sr_lms_manual_requests_enabled())wp_die('Manual enrollment requests are disabled. Please use course checkout.','Enrollment',['response'=>403]);
    $result=sr_lms_request_enrollment(get_current_user_id(),$offer);if(is_wp_error($result))wp_die(esc_html($result->get_error_message()),'Enrollment request',['response'=>400]);wp_safe_redirect(sr_lms_page_url('enroll',['offer'=>$offer,'notice'=>'requested']));exit;
}
function sr_lms_render_dashboard(): void {
    if(!is_user_logged_in()){echo '<a href="'.esc_url(sr_lms_page_url('student-portal')).'">Sign in to your dashboard</a>';return;}
    $user=wp_get_current_user();$tabs=['courses'=>'My courses','certificates'=>'Certificates','profile'=>'Edit profile','activity'=>'Account activity'];$active=sr_lms_input('dashboard_tab');if(!isset($tabs[$active]))$active='courses';
    ?><section class="lms-auth-wrap lms-grid-bg"><div class="lms-container sr-dashboard-container"><div class="sr-dashboard-heading"><div><span class="lms-eyebrow"><?php sr_lms_page_copy('dashboard', 'intro.label', 'YOUR LEARNING SPACE'); ?></span><h1><?php sr_lms_page_copy('dashboard', 'intro.greeting', 'Welcome back,'); ?> <?php echo esc_html($user->display_name); ?>.</h1><p><?php sr_lms_page_copy('dashboard', 'intro.description', 'Your course access and progress are saved to your student account.'); ?></p></div><div class="sr-dashboard-actions"><?php sr_lms_logout_form(); ?><a href="<?php echo esc_url(sr_lms_page_url('courses')); ?>">Browse courses</a></div></div>
    <nav class="sr-dashboard-tabs" aria-label="Student account sections"><?php foreach($tabs as $key=>$label): ?><a href="<?php echo esc_url(sr_lms_page_url('dashboard',['dashboard_tab'=>$key])); ?>" <?php echo $active===$key?'aria-current="page"':''; ?>><?php echo esc_html($label); ?></a><?php endforeach; ?></nav>
    <?php if($active==='courses'): ?><section class="sr-dashboard-panel" aria-labelledby="sr-dashboard-panel-title"><div class="sr-dashboard-section-heading"><div><span class="lms-eyebrow">PICK UP WHERE YOU LEFT OFF</span><h2 id="sr-dashboard-panel-title"><?php sr_lms_page_copy('dashboard', 'courses.heading', 'Your courses'); ?></h2></div></div><div class="sr-lms-course-grid"><?php $count=0;foreach(sr_lms_catalog() as $slug=>$course){if(!sr_lms_has_access($user->ID,$slug))continue;$count++;$completion=sr_lms_completion($user->ID,$slug); ?><article class="lms-auth-card sr-dashboard-course"><div class="sr-dashboard-course-top"><span class="sr-course-mark" aria-hidden="true"><?php echo esc_html(mb_strtoupper(mb_substr($course['title'],0,1))); ?></span><span class="sr-course-state">ENROLLED</span></div><h3><?php echo esc_html($course['title']); ?></h3><p><?php echo esc_html($course['description']); ?></p><div class="sr-course-progress-label"><span>Course progress</span><strong><?php echo esc_html($completion['percent']); ?>%</strong></div><progress max="100" value="<?php echo esc_attr($completion['percent']); ?>"><?php echo esc_html($completion['percent']); ?>%</progress><p class="sr-course-progress-copy"><?php echo esc_html($completion['completed'].' of '.$completion['total'].' lessons complete'); ?></p><a class="lms-primary full" href="<?php echo esc_url(sr_lms_page_url('learn',['course'=>$slug])); ?>">Continue learning <span aria-hidden="true">→</span></a></article><?php }if(!$count)echo '<article class="sr-dashboard-empty"><span class="lms-eyebrow">YOUR NEXT CHAPTER STARTS HERE</span><h3>Build confidence, one lesson at a time.</h3><p>You don’t have a course in your learning space yet. Explore the academy courses to find the right place to begin.</p><a class="lms-primary" href="'.esc_url(sr_lms_page_url('courses')).'">Explore courses <span aria-hidden="true">→</span></a></article>'; ?></div></section>
    <?php elseif($active==='profile'): ?><section class="sr-dashboard-panel sr-profile-panel"><span class="lms-eyebrow">ACCOUNT DETAILS</span><h2>Keep your profile up to date</h2><p>These details are used for your course access and completion certificates.</p><?php $profile_result=sr_lms_input('profile_result');if($profile_result==='saved')echo '<p class="sr-lms-notice" role="status">Your profile has been updated.</p>';elseif($profile_result==='invalid'||$profile_result==='error')echo '<p class="sr-lms-notice" role="alert">We could not save those details. Check the email address and try again.</p>'; ?><form class="sr-profile-form" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post"><input type="hidden" name="action" value="sr_lms_profile"><?php wp_nonce_field('sr_lms_profile'); ?><label>First name<input name="first_name" autocomplete="given-name" maxlength="60" value="<?php echo esc_attr($user->first_name); ?>" required></label><label>Last name<input name="last_name" autocomplete="family-name" maxlength="60" value="<?php echo esc_attr($user->last_name); ?>"></label><label>Email address<input name="email" type="email" autocomplete="email" maxlength="100" value="<?php echo esc_attr($user->user_email); ?>" required></label><label>Phone number <span>(optional)</span><input name="phone" type="tel" autocomplete="tel" maxlength="40" value="<?php echo esc_attr(get_user_meta($user->ID,'sr_lms_phone',true)); ?>"></label><p class="sr-profile-note">To change your password, use <a href="<?php echo esc_url(wp_lostpassword_url()); ?>">password reset</a>.</p><button class="lms-primary" type="submit">Save profile</button></form></section>
    <?php elseif($active==='certificates'): ?><section class="sr-dashboard-panel"><span class="lms-eyebrow">MILESTONES</span><h2><?php sr_lms_page_copy('dashboard', 'certificates.heading', 'Your certificates'); ?></h2><p class="sr-dashboard-intro">Certificates become available after all required lesson recordings and practice are complete.</p><div class="sr-certificate-list"><?php $earned=0;foreach(sr_lms_catalog() as $slug=>$course){if(!sr_lms_has_access($user->ID,$slug))continue;$completion=sr_lms_completion($user->ID,$slug);if(!$completion['eligible'])continue;$earned++; ?><article><span class="sr-certificate-icon" aria-hidden="true">✦</span><div><strong><?php echo esc_html($course['title']); ?></strong><span>Course completion certificate</span></div><a class="lms-primary" target="_blank" rel="noopener" href="<?php echo esc_url(add_query_arg(['action'=>'sr_lms_certificate','course'=>$slug],admin_url('admin-post.php'))); ?>">View certificate ↗</a></article><?php }if(!$earned)echo '<div class="sr-dashboard-empty"><h3>Your next achievement is in progress</h3><p>Complete every required recording and practice acknowledgement in an enrolled course. Your certificate will appear here automatically.</p><a href="'.esc_url(sr_lms_page_url('dashboard',['dashboard_tab'=>'courses'])).'">Continue a course →</a></div>'; ?></div></section>
    <?php else: global $wpdb;$requests=$wpdb->get_results($wpdb->prepare('SELECT offer,status,updated_at FROM '.sr_lms_table('requests').' WHERE user_id=%d ORDER BY updated_at DESC',get_current_user_id()),ARRAY_A);$payments=$wpdb->get_results($wpdb->prepare('SELECT offer,amount,status,created_at FROM '.sr_lms_table('payments').' WHERE user_id=%d ORDER BY created_at DESC LIMIT 20',get_current_user_id()),ARRAY_A); ?><section class="sr-dashboard-panel"><span class="lms-eyebrow">RECENT ACCOUNT HISTORY</span><h2>Account activity</h2><div class="sr-activity-block"><h3>Enrollment requests</h3><?php if($requests): ?><ul class="sr-activity-list"><?php foreach($requests as $request): ?><li><span><?php echo esc_html(sr_lms_offers()[$request['offer']]['title']??$request['offer']); ?></span><span class="sr-activity-status"><?php echo esc_html(ucfirst($request['status'])); ?></span><time><?php echo esc_html(wp_date(get_option('date_format'),strtotime($request['updated_at'].' UTC'))); ?></time></li><?php endforeach; ?></ul><?php else: ?><p>No enrollment requests yet.</p><?php endif; ?></div><div class="sr-activity-block"><h3>Course purchases</h3><?php if($payments): ?><ul class="sr-activity-list"><?php foreach($payments as $payment): ?><li><span><?php echo esc_html(sr_lms_offers()[$payment['offer']]['title']??$payment['offer']); ?></span><span class="sr-activity-status"><?php echo esc_html(ucfirst(str_replace('_',' ',$payment['status']))); ?></span><time>₹<?php echo esc_html(number_format_i18n(((int)$payment['amount'])/100,2)); ?> · <?php echo esc_html(wp_date(get_option('date_format'),strtotime($payment['created_at'].' UTC'))); ?></time></li><?php endforeach; ?></ul><?php else: ?><p>No online purchases yet.</p><?php endif; ?></div><div class="sr-account-help"><strong>Need help with your account?</strong><p>Contact the academy if you need help with access, a purchase, or your student details.</p><a href="<?php echo esc_url(sr_theme_url('contact.html')); ?>">Contact the academy →</a></div></section><?php endif; ?></div></section><?php
}

