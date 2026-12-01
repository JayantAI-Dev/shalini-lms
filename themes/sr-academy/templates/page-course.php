<?php defined('ABSPATH') || exit;
$sr_public_courses = function_exists('sr_lms_courses') ? sr_lms_courses() : [];
$sr_course_slug = isset($_GET['course']) && is_string($_GET['course']) ? sanitize_key(wp_unslash($_GET['course'])) : 'speakathon';
$sr_public_course = $sr_public_courses[$sr_course_slug] ?? [];
$sr_inclusions_key = 'includes.' . $sr_course_slug;
$sr_inclusions_default = sr_page_content_fields('course')[$sr_inclusions_key]['default'] ?? null;
$sr_inclusions_text = sr_page_content_override('course', $sr_inclusions_key) ?? $sr_inclusions_default;
$sr_inclusions = $sr_inclusions_text === null
    ? ($sr_public_course['includes'] ?? [])
    : preg_split('/\R/', trim($sr_inclusions_text), -1, PREG_SPLIT_NO_EMPTY);
$sr_is_power_dressing = $sr_course_slug === 'power-dressing';
$sr_learning_url = sr_theme_course_learning_url($sr_course_slug);
$sr_live_check = function_exists('sr_lms_live_payment_check_active') && sr_lms_live_payment_check_active('course');
$sr_course_action_url = $sr_learning_url ?: sr_theme_url('package-enroll.html?course=' . rawurlencode($sr_course_slug) . ($sr_live_check ? '&checkout_check=1' : ''));
$sr_course_action_label = $sr_learning_url ? 'Continue learning' : 'Enroll in course';
$sr_schema = ['@context'=>'https://schema.org','@type'=>'Course','name'=>$sr_public_course['title'] ?? 'Academy course','description'=>$sr_public_course['description'] ?? '', 'provider'=>['@type'=>'Organization','name'=>get_bloginfo('name'),'url'=>home_url('/')],'courseMode'=>'Online'];
?><script type="application/ld+json" id="course-structured-data"><?php echo wp_json_encode($sr_schema, JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?></script>
<main id="main-content"><section class="lms-detail-hero lms-grid-bg"><div class="lms-container"><div class="lms-breadcrumb"><a href="<?php echo esc_url(sr_theme_url('lms.html')); ?>">Academy</a><span>›</span><span id="lms-breadcrumb-name">Communication Course</span></div><div class="lms-detail-hero-grid"><div class="lms-detail-copy"><span class="lms-eyebrow" id="lms-detail-category">21-DAY CHALLENGE</span><h1 id="lms-detail-title">21-Day Speakathon Challenge</h1><p id="lms-detail-summary">Submit your recordings every day for 21 days and receive personalised feedback from Shalini within 24 hours.</p><div class="lms-detail-badges"><span id="lms-detail-rating"><span class="lms-rating-star" aria-hidden="true">★</span> 4.9 <small>sample rating</small></span><span id="lms-detail-learners" hidden></span><span id="lms-detail-count">21 guided challenges</span><span id="lms-detail-session" hidden></span><span id="lms-detail-mode">Self-paced</span></div><div class="lms-buttons"><a href="#lms-previews" class="lms-secondary">Watch previews <span aria-hidden="true">↓</span></a><a href="#lms-curriculum-section" class="lms-secondary">View curriculum <span aria-hidden="true">↓</span></a></div><p class="lms-field-note" id="lms-detail-note"><?php echo esc_html($sr_learning_url ? 'Your course is available in the learning studio.' : 'Continue to enrollment for available purchase and access options.'); ?></p></div><aside class="lms-purchase-card" id="course-purchase"><div class="lms-purchase-visual"><img id="lms-detail-photo" <?php sr_page_content_image_attributes('course', isset(sr_page_content_fields('course')['cover.' . $sr_course_slug]) ? 'cover.' . $sr_course_slug : 'cover.speakathon'); ?> width="1300" height="515" ><div class="lms-purchase-label">COURSE OVERVIEW</div></div><div class="lms-purchase-content">
    <?php if ($sr_learning_url) { ?>
        <span class="lms-eyebrow">ENROLLED</span>
    <?php } else { ?>
        <span class="lms-eyebrow">COURSE PRICE</span>
        <strong id="lms-detail-price"<?php if ($sr_live_check) { ?> data-live-check="1"<?php } ?>>₹<?php echo esc_html($sr_live_check ? '1' : number_format_i18n((float) ($sr_public_course['price'] ?? 5999))); ?></strong>
    <?php } ?>
    <p>Communicate with confidence. Create opportunities. Transform your life.</p>
    <a id="lms-enroll-cta" href="<?php echo esc_url($sr_course_action_url); ?>" class="lms-primary full" data-enrolled="<?php echo $sr_learning_url ? '1' : '0'; ?>"><?php echo esc_html($sr_course_action_label); ?></a>
    <?php if (!$sr_learning_url) { ?><span class="lms-quiet-disclaimer">Access is confirmed after a verified purchase or an academy grant.</span><?php } ?>
    <hr><h3>What’s included</h3><ul class="lms-checks" id="lms-inclusions">
        <?php foreach ($sr_inclusions as $point) : ?>
            <li><?php echo esc_html(trim($point)); ?></li>
        <?php endforeach; ?>
    </ul></div></aside></div></div></section>
<?php if ($sr_course_slug === 'speakathon' || $sr_is_power_dressing) : ?>
<section class="lms-section lms-certificate-section" id="lms-certificate">
    <div class="lms-container lms-certificate-grid">
        <div class="lms-certificate-copy">
            <span class="lms-eyebrow">A MILESTONE WORTH CELEBRATING</span>
            <?php if ($sr_is_power_dressing) : ?>
                <h2>Acknowledging Your Eye for <em>Personal Style</em></h2>
                <p>Complete your learning journey with a certificate recognising your expertise in image styling.</p>
            <?php else : ?>
                <h2>Celebrate Your Progress with a <em>Certificate</em></h2>
                <p>Complete all 21 Speakathon challenges to receive a personalised certificate of completion from Shalini Rathod Academy.</p>
            <?php endif; ?>
            <ul class="lms-certificate-points">
                <li>Personalised with your name</li>
                <li>Course and completion date included</li>
                <li>Print or save as a PDF</li>
            </ul>
            <a class="lms-primary" id="lms-certificate-cta" href="<?php echo esc_url($sr_course_action_url); ?>">
                <?php echo esc_html($sr_learning_url ? $sr_course_action_label : ($sr_is_power_dressing ? 'Start Power Dressing / Styling' : 'Start the Speakathon')); ?>
                <span aria-hidden="true">→</span>
            </a>
        </div>
        <figure class="lms-certificate-preview">
            <img <?php sr_page_content_image_attributes('course', $sr_is_power_dressing ? 'certificate.image-power-dressing' : 'certificate.image-speakathon-certificate.1'); ?> loading="lazy" width="800" height="566">
        </figure>
    </div>
</section>
<?php endif; ?>
<section class="lms-section" id="lms-previews"><div class="lms-container"><div class="lms-section-heading"><div><span class="lms-eyebrow">SEE WHAT YOU’LL PRACTICE</span><h2>A little Preview of the <em>Course</em></h2><p>Explore the real Speakathon challenge topics. Full recordings and available practice PDFs are provided to enrolled students in the learning studio.</p></div></div><div class="lms-preview-grid"><article class="lms-preview-card"><div class="lms-preview-portrait"><video controls playsinline preload="metadata" poster="<?php echo esc_url(sr_theme_asset('assets/lms/previews/speak-confidently-thumbnail.jpg')); ?>" aria-label="Day 1 excerpt from 00:26 to 01:05"><source src="<?php echo esc_url(sr_theme_asset('assets/lms/previews/day-01-excerpt.mp4')); ?>" type="video/mp4">Your browser does not support HTML video.</video></div><div class="lms-preview-copy"><span class="lms-eyebrow">PREVIEW LESSON 1 · CHALLENGE 1</span><h3>Speak Confidently in front of the Camera</h3><p>Learn a simple exercise that helps you stop overthinking before speaking.</p><div class="lms-preview-tags"><span>3-minute lesson</span><span>Actionable Plan included</span></div></div></article><article class="lms-preview-card"><div class="lms-preview-portrait"><video controls playsinline preload="metadata" poster="<?php echo esc_url(sr_theme_asset('assets/lms/previews/confident-smile-thumbnail.jpg')); ?>" aria-label="Day 4 excerpt from 00:05 to 00:19"><source src="<?php echo esc_url(sr_theme_asset('assets/lms/previews/day-04-excerpt.mp4')); ?>" type="video/mp4">Your browser does not support HTML video.</video></div><div class="lms-preview-copy"><span class="lms-eyebrow">PREVIEW LESSON 2 · CHALLENGE 4</span><h3>The Easiest Way to Look More Confident Without Saying a Word ⭐</h3><p>See how a genuine smile can help you build trust, create stronger first impressions, and connect effortlessly.</p><div class="lms-preview-tags"><span>😊 Body language tip</span><span>⚡ Easy to apply</span></div></div></article></div></div></section><section class="lms-section lms-warm"><div class="lms-container lms-benefits-grid"><div><span class="lms-eyebrow"><?php sr_page_content_text('course', 'lms.span.1'); ?></span><h2<?php sr_page_content_edited_attribute('course', 'lms.h2.1'); ?>><?php sr_page_content_text('course', 'lms.h2.1'); ?></h2><div id="lms-outcomes" class="lms-outcomes"></div></div><div class="lms-bonus-panel"><span class="lms-eyebrow"><?php sr_page_content_text('course', 'lms.span.2'); ?></span><h3<?php sr_page_content_edited_attribute('course', 'lms.h3.1'); ?>><?php sr_page_content_text('course', 'lms.h3.1'); ?></h3><div id="lms-bonuses"></div></div></div></section><section class="lms-section" id="lms-curriculum-section"><div class="lms-container lms-curriculum-grid"><div><span class="lms-eyebrow">YOUR LEARNING ROADMAP</span><h2>Course <em>Modules</em></h2><p>Browse the 21 challenges taken from the provided study materials. Videos and available practice PDFs are provided in the student learning studio.</p><div class="lms-curriculum-tools"><button type="button" id="lms-expand-all" class="lms-secondary small">Expand all</button><button type="button" id="lms-collapse-all" class="lms-secondary small">Collapse all</button></div><div id="lms-curriculum" class="lms-curriculum"></div></div><aside class="lms-curriculum-aside"><div class="lms-curriculum-number">21</div><span>TRANSFORMATIONAL STEPS</span><h3<?php sr_page_content_edited_attribute('course', 'curriculum-aside.h3.1'); ?>><?php sr_page_content_text('course', 'curriculum-aside.h3.1'); ?></h3><p<?php sr_page_content_edited_attribute('course', 'curriculum-aside.p.1'); ?>><?php sr_page_content_text('course', 'curriculum-aside.p.1'); ?></p><a id="lms-curriculum-enroll" class="lms-primary" href="<?php echo esc_url($sr_course_action_url); ?>"><?php echo esc_html($sr_learning_url ? $sr_course_action_label : 'Enroll Now'); ?> <span aria-hidden="true">→</span></a></aside></div></section><section class="lms-section lms-grid-bg"><div class="lms-container"><div class="lms-section-heading"><div><h2<?php sr_page_content_edited_attribute('course', 'lms.h2.2'); ?>><?php sr_page_content_text('course', 'lms.h2.2'); ?></h2></div></div><div class="lms-review-grid">
<div class="lms-review"><div class="lms-review-person"><img <?php sr_page_content_image_attributes('course', 'lms.image-793db49e138bad64.1'); ?><?php sr_page_content_edited_attribute('course', 'lms.image-793db49e138bad64.1'); ?> loading="lazy" width="400" height="400" ><span><strong>Ananya S.</strong><small>Marketing associate · Mumbai</small></span></div><span class="lms-review-quote">“</span><p<?php sr_page_content_edited_attribute('course', 'lms.p.1'); ?>><?php sr_page_content_text('course', 'lms.p.1'); ?></p></div>
<div class="lms-review"><div class="lms-review-person"><img <?php sr_page_content_image_attributes('course', 'lms.image-468301241c467415.1'); ?><?php sr_page_content_edited_attribute('course', 'lms.image-468301241c467415.1'); ?> loading="lazy" width="400" height="600" style="object-position:50% 24%" ><span><strong>Aditi R.</strong><small>Graduate student · Pune</small></span></div><span class="lms-review-quote">“</span><p<?php sr_page_content_edited_attribute('course', 'lms.p.2'); ?>><?php sr_page_content_text('course', 'lms.p.2'); ?></p></div>
<div class="lms-review"><div class="lms-review-person"><img <?php sr_page_content_image_attributes('course', 'lms.image-e4172fd74a32e067.1'); ?><?php sr_page_content_edited_attribute('course', 'lms.image-e4172fd74a32e067.1'); ?> loading="lazy" width="256" height="256" ><span><strong>Priya K.</strong><small>Team lead · Bengaluru</small></span></div><span class="lms-review-quote">“</span><p<?php sr_page_content_edited_attribute('course', 'lms.p.3'); ?>><?php sr_page_content_text('course', 'lms.p.3'); ?></p></div>
</div></div></section></main>

