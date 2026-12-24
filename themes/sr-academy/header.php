<?php defined('ABSPATH') || exit; ?><!doctype html>
<html <?php language_attributes(); ?>>
<?php
$meta_pixel_enabled = in_array(wp_parse_url(home_url('/'), PHP_URL_HOST), ['shalinirathod.in', 'www.shalinirathod.in'], true)
    && in_array(sr_theme_slug(), ['home', 'about', 'services', 'contact', 'courses', 'course'], true);
?>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width,initial-scale=1">
<?php if ($meta_pixel_enabled) : ?>
<!-- Meta Pixel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '266293019844779');
fbq('track', 'PageView');
</script>
<!-- End Meta Pixel Code -->
<?php endif; ?>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?> data-lms-page="<?php echo esc_attr(sr_theme_slug() === 'learn' ? 'academy-player' : sr_theme_slug()); ?>">
<?php wp_body_open(); ?>
<?php if ($meta_pixel_enabled) : ?>
<noscript><img height="1" width="1" style="display:none" alt="" src="https://www.facebook.com/tr?id=266293019844779&amp;ev=PageView&amp;noscript=1"></noscript>
<?php endif; ?>
<?php if (in_array(sr_theme_slug(), ['student-portal','dashboard'], true)) : ?>
<a class="sr-skip-link" href="#main-content">Skip to content</a>
<header class="sr-student-header"><a class="sr-student-brand" href="<?php echo esc_url(home_url('/')); ?>">SHALINI RATHOD <span>ACADEMY</span></a><nav aria-label="Student navigation"><a href="<?php echo esc_url(sr_theme_url('lms.html')); ?>">Explore courses</a><a class="sr-student-nav-cta" href="<?php echo esc_url(is_user_logged_in() ? sr_theme_url('dashboard.html') : sr_theme_url('lms-auth.html')); ?>"><?php echo is_user_logged_in() ? 'My learning' : 'Student sign in'; ?></a></nav></header>
<?php else : ?>
<a class="sr-skip-link" href="#main-content">Skip to content</a>
<?php if (function_exists('sr_theme_option') ? sr_theme_option('sr_banner_enabled', true) : true) : ?><aside class="sr-announcement" aria-label="Announcement"><span class="sr-announcement-label"><?php echo esc_html(function_exists('sr_theme_option')?sr_theme_option('sr_banner_label','NEW'):'NEW'); ?></span><span class="sr-announcement-message"><?php echo esc_html(function_exists('sr_theme_option')?sr_theme_option('sr_banner_text','Become confident before 2027'):'Become confident before 2027'); ?></span><a class="sr-announcement-link" href="<?php echo esc_url(function_exists('sr_theme_option')?sr_theme_option('sr_banner_url',sr_theme_url('services.html')):sr_theme_url('services.html')); ?>"><?php echo esc_html(function_exists('sr_theme_option')?sr_theme_option('sr_banner_link_label','Find out areas you can work on'):'Find out areas you can work on'); ?><svg viewBox="0 0 20 20" aria-hidden="true"><path d="M3 10h13m-5-5 5 5-5 5"/></svg></a></aside><?php endif; ?>
<header class="sr-header" id="site-top"><div class="sr-header-inner">
<a class="sr-logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr(get_bloginfo('name') . ' — Home'); ?>"><?php $logo = get_theme_mod('custom_logo'); if ($logo) { echo wp_get_attachment_image($logo, 'full'); } else { echo 'SHALINI RATHOD'; } ?></a>
<nav aria-label="Primary navigation" class="sr-desktop-nav"><?php sr_theme_navigation(); ?></nav>
<div class="sr-header-actions"><div class="sr-student-menu"><button class="sr-student-button" type="button" aria-label="Student Portal" aria-haspopup="true" aria-expanded="false"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="m2.5 9 9.5-5 9.5 5-9.5 5-9.5-5Z"/><path d="M6 11.8V16c0 1.6 2.9 3 6 3s6-1.4 6-3v-4.2M21.5 9v7"/></svg><span>Student Portal</span></button><div class="sr-student-dropdown" role="menu"><?php if (is_user_logged_in()) : ?><a role="menuitem" href="<?php echo esc_url(sr_theme_url('dashboard.html')); ?>">Dashboard</a><a role="menuitem" href="<?php echo esc_url(wp_logout_url(home_url('/'))); ?>">Log out</a><?php else : ?><a role="menuitem" href="<?php echo esc_url(sr_theme_url('lms-auth.html')); ?>">Student sign in</a><?php endif; ?></div></div><a class="sr-book-button booking-trigger" href="<?php echo esc_url(sr_theme_url('contact.html?type=consultation')); ?>" data-booking-offer="comm-call">Book Call <svg aria-hidden="true" viewBox="0 0 20 20"><path d="M5 15 15 5M8 5h7v7"/></svg></a></div>
<button class="sr-menu-toggle" type="button" aria-expanded="false" aria-controls="sr-mobile-menu" aria-label="Open navigation" data-sr-toggle><span></span><span></span><span></span></button></div>
<div class="sr-mobile-menu" id="sr-mobile-menu" hidden><nav aria-label="Mobile navigation" class="sr-mobile-links"><?php sr_theme_navigation(true); ?><a class="sr-mobile-link sr-mobile-lms" href="<?php echo esc_url(sr_theme_url('lms-auth.html')); ?>"><span>Student Portal</span><svg class="cta-arrow-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16m-7-7 7 7-7 7"/></svg></a><a class="sr-mobile-book booking-trigger" href="<?php echo esc_url(sr_theme_url('contact.html?type=consultation')); ?>" data-booking-offer="comm-call">Book Call <svg class="cta-arrow-icon" focusable="false" viewBox="0 0 20 20" aria-hidden="true"><path d="M5 15 15 5M8 5h7v7"/></svg></a></nav></div></header>
<?php endif; ?>
