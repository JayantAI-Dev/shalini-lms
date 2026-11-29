<?php defined('ABSPATH') || exit; ?>
<main id="main-content" class="about-redesign">
  <section class="about-hero" aria-labelledby="about-title">
    <div class="about-hero-shape about-hero-shape-a" aria-hidden="true"></div>
    <div class="about-hero-shape about-hero-shape-b" aria-hidden="true"></div>
    <div class="academy-container about-hero-grid">
      <div class="about-hero-copy">
        <span class="about-kicker"><?php sr_page_content_text('about', 'about.span.1'); ?></span>
        <h1 id="about-title"><?php sr_page_content_text('about', 'about.h1.1'); ?></h1>
        <p><?php sr_page_content_text('about', 'about.p.1'); ?></p>
        <div class="about-hero-actions">
          <a class="about-button about-button-dark" href="<?php echo esc_url(sr_theme_url('services.html')); ?>"><?php sr_page_content_text('about', 'about.a.1'); ?></a>
          <a class="about-text-link" href="#meet-shalini">Meet Shalini <span aria-hidden="true">↓</span></a>
        </div>
        <div class="about-hero-signoff"><span class="about-signoff-line"></span><span>Practical guidance. Personal growth.</span></div>
      </div>
      <div class="about-photo-collage" aria-label="Portraits of Shalini Rathod">
        <figure class="about-photo about-photo-main"><img <?php sr_page_content_image_attributes('about', 'about.image-shalini-close.1'); ?> fetchpriority="high" width="1100" height="1270" ><figcaption><?php sr_page_content_text('about', 'about.figcaption.1'); ?></figcaption></figure>
        <figure class="about-photo about-photo-reading"><img <?php sr_page_content_image_attributes('about', 'about.image-shalini-reading.1'); ?> loading="lazy" width="1100" height="1531" ></figure>
        <figure class="about-photo about-photo-seated"><img <?php sr_page_content_image_attributes('about', 'about.image-shalini-seated.1'); ?> loading="lazy" width="1100" height="1531" ></figure>
        <span class="about-photo-sticker" aria-hidden="true">Find<br>your<br>voice <b>✳</b></span>
      </div>
    </div>
    <div class="about-color-ribbon" aria-hidden="true"><span></span><span></span><span></span><span></span></div>
  </section>

  <section class="about-intro academy-section" id="meet-shalini" aria-labelledby="about-story-title">
    <div class="academy-container about-intro-grid">
      <div class="about-intro-label"><span class="about-kicker"><?php sr_page_content_text('about', 'story.span.1'); ?></span><span class="about-intro-number">01 <i>—</i> 04</span></div>
      <div class="about-intro-copy">
        <h2 id="about-story-title"><?php sr_page_content_text('about', 'story.h2.1'); ?></h2>
        <p class="about-intro-lead"><?php sr_page_content_text('about', 'story.p.1'); ?></p>
        <p><?php sr_page_content_text('about', 'story.p.2'); ?></p>
        <p><?php sr_page_content_text('about', 'story.p.3'); ?></p>
        <a class="about-text-link" href="<?php echo esc_url(sr_theme_url('contact.html?type=consultation')); ?>">Talk with Shalini <span aria-hidden="true">→</span></a>
      </div>
      <aside class="about-impact-card" aria-label="Shalini's work">
        <span class="about-impact-spark" aria-hidden="true">✳</span>
        <strong>15,000<span>+</span></strong>
        <span>people supported on their confidence journey</span>
        <small>Communication · Presence · Personal image</small>
      </aside>
    </div>
  </section>

  <section class="about-focus" aria-labelledby="about-focus-title">
    <div class="academy-container">
      <div class="about-section-heading"><span class="about-kicker"><?php sr_page_content_text('about', 'focus.span.1'); ?></span><h2 id="about-focus-title"><?php sr_page_content_text('about', 'focus.h2.1'); ?></h2><p><?php sr_page_content_text('about', 'focus.p.1'); ?></p></div>
      <div class="about-focus-grid">
        <article class="about-focus-card about-focus-card-coral"><span class="about-focus-number">01</span><span class="about-focus-icon" aria-hidden="true">◉</span><h3><?php sr_page_content_text('about', 'focus.h3.1'); ?></h3><p><?php sr_page_content_text('about', 'focus.p.2'); ?></p><span class="about-focus-caption">VOICE &amp; COMMUNICATION</span></article>
        <article class="about-focus-card about-focus-card-lime"><span class="about-focus-number">02</span><span class="about-focus-icon" aria-hidden="true">✳</span><h3><?php sr_page_content_text('about', 'focus.h3.2'); ?></h3><p><?php sr_page_content_text('about', 'focus.p.3'); ?></p><span class="about-focus-caption">PRESENCE &amp; BODY LANGUAGE</span></article>
        <article class="about-focus-card about-focus-card-lilac"><span class="about-focus-number">03</span><span class="about-focus-icon" aria-hidden="true">◇</span><h3><?php sr_page_content_text('about', 'focus.h3.3'); ?></h3><p><?php sr_page_content_text('about', 'focus.p.4'); ?></p><span class="about-focus-caption">IMAGE &amp; PERSONAL STYLE</span></article>
      </div>
    </div>
  </section>

  <section class="about-method academy-section" aria-labelledby="about-method-title">
    <div class="academy-container about-method-grid">
      <div class="about-method-heading"><span class="about-kicker"><?php sr_page_content_text('about', 'method.span.1'); ?></span><h2 id="about-method-title"><?php sr_page_content_text('about', 'method.h2.1'); ?></h2><p><?php sr_page_content_text('about', 'method.p.1'); ?></p><a class="about-button about-button-outline" href="<?php echo esc_url(sr_theme_url('lms.html')); ?>"><?php sr_page_content_text('about', 'method.a.1'); ?></a></div>
      <div class="about-method-steps">
        <article><span>01</span><div><h3><?php sr_page_content_text('about', 'method.h3.1'); ?></h3><p><?php sr_page_content_text('about', 'method.p.2'); ?></p></div><b aria-hidden="true">↘</b></article>
        <article><span>02</span><div><h3><?php sr_page_content_text('about', 'method.h3.2'); ?></h3><p><?php sr_page_content_text('about', 'method.p.3'); ?></p></div><b aria-hidden="true">↘</b></article>
        <article><span>03</span><div><h3><?php sr_page_content_text('about', 'method.h3.3'); ?></h3><p><?php sr_page_content_text('about', 'method.p.4'); ?></p></div><b aria-hidden="true">✳</b></article>
      </div>
    </div>
  </section>

  <section class="about-cta" aria-labelledby="about-cta-title"><div class="academy-container about-cta-inner"><div><span class="about-kicker"><?php sr_page_content_text('about', 'cta.span.1'); ?></span><h2 id="about-cta-title"><?php sr_page_content_text('about', 'cta.h2.1'); ?></h2></div><div class="about-cta-actions"><a class="about-button about-button-light" href="<?php echo esc_url(sr_theme_url('contact.html?type=consultation')); ?>"><?php sr_page_content_text('about', 'cta.a.1'); ?></a><a class="about-cta-secondary" href="<?php echo esc_url(sr_theme_url('lms.html')); ?>"><?php sr_page_content_text('about', 'cta.a.2'); ?></a></div></div><div class="about-cta-orb" aria-hidden="true"></div></section>
</main>
