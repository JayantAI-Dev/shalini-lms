<?php
defined('ABSPATH') || exit;

function sr_page_content_fields(string $page): array {
    static $pages;
    if ($pages === null) {
        $file = get_template_directory() . '/page-content.json';
        $pages = is_readable($file) ? (json_decode((string) file_get_contents($file), true) ?: []) : [];
    }
    return $pages[$page] ?? [];
}

function sr_page_content_values(string $page): array {
    return (array) get_option('sr_page_content_' . $page, []);
}

function sr_page_content_override(string $page, string $key): ?string {
    $value = sr_page_content_values($page)[$key] ?? null;
    return is_string($value) ? $value : null;
}

function sr_page_content_edited_attribute(string $page, string $key): void {
    if (isset(sr_page_content_values($page)[$key])) echo ' data-page-content-edited="true"';
}

function sr_page_content_html_tags(): array {
    return ['em'=>[], 'strong'=>[], 'i'=>[], 'b'=>[], 'br'=>['class'=>true], 'span'=>['class'=>true], 'small'=>['class'=>true]];
}

function sr_page_content_text(string $page, string $key): void {
    $field = sr_page_content_fields($page)[$key];
    $value = sr_page_content_override($page, $key) ?? $field['default'];
    echo $field['type'] === 'html' ? wp_kses($value, sr_page_content_html_tags()) : esc_html($value);
}

function sr_page_content_image(string $page, string $key): array {
    $field = sr_page_content_fields($page)[$key];
    $attachment = (int) (sr_page_content_values($page)[$key] ?? 0);
    $uri = $attachment ? wp_get_attachment_image_url($attachment, 'large') : false;
    if (!$uri) {
        return ['url'=>sr_theme_asset($field['default']), 'alt'=>$field['alt']];
    }
    $alt = (string) get_post_meta($attachment, '_wp_attachment_image_alt', true);
    return ['url'=>$uri, 'alt'=>$alt !== '' ? $alt : $field['alt']];
}

function sr_page_content_image_attributes(string $page, string $key, bool $decorative = false): void {
    $image = sr_page_content_image($page, $key);
    printf('src="%s" alt="%s"', esc_url($image['url']), esc_attr($decorative ? '' : $image['alt']));
}

function sr_page_content_package_copy(string $offer): array {
    $copy = [];
    foreach (sr_page_content_fields('enroll') as $key=>$field) {
        if ($field['type'] === 'image' || !str_starts_with($key, $offer . '.')) continue;
        $property = substr($key, strlen($offer) + 1);
        $value = sr_page_content_override('enroll', $key);
        if ($value === null) continue;
        $copy[$property] = $field['type'] === 'html' ? wp_kses($value, sr_page_content_html_tags()) : $value;
    }
    return $copy;
}

function sr_page_content_pages(): array {
    return [
        'site'=>['Site-wide', '/'],
        'home'=>['Home', '/'],
        'about'=>['About', '/about/'],
        'services'=>['Consultations & Services', '/services/'],
        'contact'=>['Contact', '/contact/'],
        'courses'=>['Course Catalog', '/courses/'],
        'course'=>['Course Details', '/course/?course=speakathon'],
        'enroll'=>['Enrollment & Coaching Packages', '/enroll/?offer=comm-package'],
        'student-portal'=>['Student Portal', '/student-portal/'],
        'dashboard'=>['Student Dashboard', '/dashboard/'],
        'learn'=>['Learning Studio', '/learn/?course=speakathon'],
    ];
}

function sr_page_content_default(string $page, string $key, array $field): string {
    if ($page === 'site' && function_exists('get_field')) {
        $stored = get_field($key, 'option');
        if ($stored !== null && $stored !== '') return is_bool($stored) ? ($stored ? '1' : '0') : (string) $stored;
    }
    return $field['default'];
}

function sr_page_content_sanitize(string $value, string $type): string {
    return match ($type) {
        'html' => trim(wp_kses($value, sr_page_content_html_tags())),
        'url' => esc_url_raw($value, ['http', 'https']),
        'email' => sanitize_email($value),
        'select' => $value === '0' ? '0' : '1',
        default => sanitize_textarea_field($value),
    };
}

function sr_page_content_admin_url(string $page = 'home'): string {
    return add_query_arg(['page'=>'sr-page-content', 'content_page'=>$page], admin_url('admin.php'));
}

function sr_page_content_page_for_post(WP_Post $post): string {
    if ($post->post_type !== 'page' || in_array($post->post_status, ['auto-draft', 'trash'], true)) return '';
    if (get_option('show_on_front') === 'page' && (int) get_option('page_on_front') === $post->ID) return 'home';
    $slug = $post->post_name;
    return $slug !== 'site' && isset(sr_page_content_pages()[$slug]) ? $slug : '';
}

function sr_page_content_uses_alternative_layout(string $page, int $post_id): bool {
    return in_array($page, ['about', 'services', 'contact', 'courses'], true)
        && function_exists('get_field') && get_field('sr_page_layout_mode', $post_id) === 'editable'
        && (get_field('sr_hero_title', $post_id) || get_field('sr_page_sections', $post_id));
}

function sr_page_content_settings_url(WP_Post $post): string {
    $url = get_edit_post_link($post->ID, 'raw');
    return $url ? add_query_arg('sr_page_settings', '1', $url) : '';
}

add_action('load-post.php', static function (): void {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET' || isset($_GET['sr_page_settings'])) return;
    if (isset($_GET['action']) && $_GET['action'] !== 'edit') return;
    if (!isset($_GET['post']) || !is_string($_GET['post'])) return;
    $post_id = absint($_GET['post']);
    if (!$post_id || !current_user_can('edit_pages') || !current_user_can('edit_post', $post_id)) return;
    $post = get_post($post_id);
    if (!$post) return;
    $page = sr_page_content_page_for_post($post);
    if (!$page || sr_page_content_uses_alternative_layout($page, $post_id)) return;

    wp_safe_redirect(sr_page_content_admin_url($page));
    exit;
});

add_filter('page_row_actions', static function (array $actions, WP_Post $post): array {
    if (!isset($actions['edit']) || !current_user_can('edit_pages')) return $actions;
    $page = sr_page_content_page_for_post($post);
    if ($page && !sr_page_content_uses_alternative_layout($page, $post->ID)) {
        $actions['sr_page_settings'] = '<a href="' . esc_url(sr_page_content_settings_url($post)) . '">Page settings</a>';
    }
    return $actions;
}, 10, 2);

add_action('admin_menu', static function (): void {
    $screen = add_menu_page('Academy Page Content', 'Page Content', 'edit_pages', 'sr-page-content', 'sr_page_content_editor', 'dashicons-edit-page', 21);
    add_action('admin_enqueue_scripts', static function (string $hook) use ($screen): void {
        if ($hook !== $screen) return;
        if (current_user_can('upload_files')) {
            wp_enqueue_media();
        }
        $file = get_template_directory() . '/assets/js/admin-page-content.js';
        wp_enqueue_script('sr-page-content-editor', sr_theme_asset('assets/js/admin-page-content.js'), [], (string) filemtime($file), true);
    });
});

add_action('admin_bar_menu', static function (WP_Admin_Bar $bar): void {
    if (is_admin() || !current_user_can('edit_pages')) return;
    $page = sr_theme_slug();
    if (!isset(sr_page_content_pages()[$page])) return;
    $bar->add_node(['id'=>'sr-edit-page-content','title'=>'Edit Page Content','href'=>sr_page_content_admin_url($page)]);
}, 90);

function sr_page_content_editor(): void {
    if (!current_user_can('edit_pages')) wp_die('You do not have permission to edit Academy pages.', '', ['response'=>403]);
    $pages = sr_page_content_pages();
    $page = isset($_GET['content_page']) && is_string($_GET['content_page']) ? sanitize_key(wp_unslash($_GET['content_page'])) : 'home';
    if (!isset($pages[$page])) $page = 'home';
    $post = $page === 'home' && get_option('show_on_front') === 'page' ? get_post((int) get_option('page_on_front')) : get_page_by_path($page);
    $settings_url = $post && sr_page_content_page_for_post($post) === $page ? sr_page_content_settings_url($post) : '';
    $fields = sr_page_content_fields($page);
    $values = sr_page_content_values($page);
    $sections = [];
    foreach ($fields as $key=>$field) $sections[$field['section']][$key] = $field;
    ?>
    <div class="wrap">
        <h1>Academy Page Content</h1>
        <p>Choose a page to update its text and images. Use the Media Library to replace an image, or restore the original content for any field.</p>
        <p><a href="<?php echo esc_url(admin_url('edit.php?post_type=sr_course')); ?>">Course titles and lesson content</a></p>
        <?php if (isset($_GET['saved'])) { ?><div class="notice notice-success is-dismissible"><p>Page content saved.</p></div><?php } ?>
        <nav class="nav-tab-wrapper" aria-label="Academy pages">
            <?php foreach ($pages as $slug=>[$title]) { ?>
                <a class="nav-tab<?php echo $slug === $page ? ' nav-tab-active' : ''; ?>"<?php if ($slug === $page) { ?> aria-current="page"<?php } ?> href="<?php echo esc_url(sr_page_content_admin_url($slug)); ?>"><?php echo esc_html($title); ?></a>
            <?php } ?>
        </nav>
        <h2><?php echo esc_html($pages[$page][0]); ?></h2>
        <p>
            <a href="<?php echo esc_url(home_url($pages[$page][1])); ?>" target="_blank" rel="noopener">View published page ↗</a>
            <?php if ($settings_url) { ?> · <a href="<?php echo esc_url($settings_url); ?>">Page settings</a><?php } ?>
            <?php if ($page === 'enroll') { ?>
                · <a href="<?php echo esc_url(home_url('/enroll/?offer=style-package')); ?>" target="_blank" rel="noopener">View Style Package ↗</a>
            <?php } ?>
        </p>
        <?php if ($settings_url && sr_page_content_uses_alternative_layout($page, $post->ID)) { ?>
            <div class="notice notice-warning"><p>This page uses its alternative WordPress layout. Edit that content under <a href="<?php echo esc_url($settings_url); ?>">Page settings</a>. The fields here update its designed layout.</p></div>
        <?php } ?>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" id="sr-page-content-editor">
            <input type="hidden" name="action" value="sr_save_page_content">
            <input type="hidden" name="content_page" value="<?php echo esc_attr($page); ?>">
            <?php wp_nonce_field('sr_save_page_content_' . $page); ?>
            <?php foreach ($sections as $section=>$section_fields) { ?>
                <details <?php if ($section === array_key_first($sections)) echo 'open'; ?> style="background:#fff;border:1px solid #dcdcde;padding:12px 16px;margin:10px 0;max-width:860px">
                    <summary style="cursor:pointer;font-size:15px;font-weight:600"><?php echo esc_html($section); ?></summary>
                    <?php foreach ($section_fields as $key=>$field) {
                        $id = 'sr-content-' . $key;
                        $is_image = $field['type'] === 'image';
                        ?>
                        <div data-content-field style="border-top:1px solid #eee;margin-top:12px;padding-top:12px">
                            <label for="<?php echo esc_attr($id); ?>"><strong><?php echo esc_html($field['label']); ?></strong></label>
                            <?php if ($is_image) {
                                $image = sr_page_content_image($page, $key);
                                ?>
                                <p><img data-image-preview src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" style="max-width:160px;max-height:140px;object-fit:contain"></p>
                                <input type="hidden" id="<?php echo esc_attr($id); ?>" data-content-value data-original-image="<?php echo esc_url(sr_theme_asset($field['default'])); ?>" data-original-alt="<?php echo esc_attr($field['alt']); ?>" name="content[<?php echo esc_attr($key); ?>]" value="<?php echo esc_attr((string) ($values[$key] ?? '')); ?>">
                                <?php if (current_user_can('upload_files')) { ?><button class="button" type="button" data-select-image>Choose image</button><?php } ?>
                            <?php } else {
                                $default = sr_page_content_default($page, $key, $field);
                                $value = $values[$key] ?? $default;
                                $preview = wp_trim_words(wp_strip_all_tags($default), 12, '…');
                                $reset = wp_json_encode($default, JSON_HEX_AMP);
                                ?>
                                <?php if ($preview !== '') { ?><p class="description"><?php echo esc_html(html_entity_decode($preview, ENT_QUOTES, 'UTF-8')); ?></p><?php } ?>
                                <?php if ($field['type'] === 'select') { ?>
                                    <select id="<?php echo esc_attr($id); ?>" name="content[<?php echo esc_attr($key); ?>]" data-content-value data-original="<?php echo esc_attr($reset); ?>"><option value="1" <?php selected($value, '1'); ?>>Show</option><option value="0" <?php selected($value, '0'); ?>>Hide</option></select>
                                <?php } elseif (in_array($field['type'], ['text', 'email', 'url'], true)) { ?>
                                    <input type="<?php echo esc_attr($field['type']); ?>" class="large-text" id="<?php echo esc_attr($id); ?>" name="content[<?php echo esc_attr($key); ?>]" data-content-value data-original="<?php echo esc_attr($reset); ?>" value="<?php echo esc_attr($value); ?>">
                                <?php } else { ?>
                                    <textarea class="large-text" rows="<?php echo $field['type'] === 'html' ? 3 : 4; ?>" id="<?php echo esc_attr($id); ?>" name="content[<?php echo esc_attr($key); ?>]" data-content-value data-original="<?php echo esc_attr($reset); ?>"><?php echo esc_textarea($value); ?></textarea>
                                    <?php if ($field['type'] === 'html') { ?><p class="description">Keep the existing formatting tags to preserve emphasis and line breaks.</p><?php } ?>
                                <?php } ?>
                            <?php } ?>
                            <button class="button-link" type="button" data-reset-content>Restore original</button>
                        </div>
                    <?php } ?>
                </details>
            <?php } ?>
            <?php submit_button('Save page content'); ?>
        </form>
    </div>
    <?php
}

function sr_page_content_save(string $page, array $submitted): bool {
    $values = sr_page_content_values($page);
    foreach (sr_page_content_fields($page) as $key=>$field) {
        if (!isset($submitted[$key]) || !is_string($submitted[$key])) continue;
        $raw = $submitted[$key];
        if ($field['type'] === 'image') {
            if (!current_user_can('upload_files')) continue;
            if ($raw === '' || $raw === '0') {
                unset($values[$key]);
            } elseif (ctype_digit($raw) && wp_attachment_is_image((int) $raw)) {
                $values[$key] = (int) $raw;
            }
            continue;
        }
        $value = sr_page_content_sanitize($raw, $field['type']);
        $default = sr_page_content_sanitize(sr_page_content_default($page, $key, $field), $field['type']);
        if ($value === $default || ($page === 'site' && $value === '')) {
            unset($values[$key]);
        } else {
            $values[$key] = $value;
        }
    }
    return update_option('sr_page_content_' . $page, $values, false) || sr_page_content_values($page) === $values;
}

add_action('admin_post_sr_save_page_content', static function (): void {
    if (!current_user_can('edit_pages')) wp_die('You do not have permission to edit Academy pages.', '', ['response'=>403]);
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') wp_die('Use the page content form.', '', ['response'=>405]);
    $page = isset($_POST['content_page']) && is_string($_POST['content_page']) ? sanitize_key(wp_unslash($_POST['content_page'])) : '';
    $pages = sr_page_content_pages();
    if (!isset($pages[$page])) wp_die('Unknown Academy page.', '', ['response'=>400]);
    check_admin_referer('sr_save_page_content_' . $page);
    $submitted = isset($_POST['content']) && is_array($_POST['content']) ? wp_unslash($_POST['content']) : [];
    if (!sr_page_content_save($page, $submitted)) wp_die('Page content could not be saved. Please try again.', '', ['response'=>500]);
    if ($page === 'site') {
        do_action('litespeed_purge_all');
    } else {
        $path = wp_parse_url($pages[$page][1], PHP_URL_PATH);
        do_action('litespeed_purge_url', home_url($path ?: '/'));
    }
    wp_safe_redirect(add_query_arg('saved', '1', sr_page_content_admin_url($page)));
    exit;
});
