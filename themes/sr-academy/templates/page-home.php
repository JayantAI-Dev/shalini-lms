<?php defined('ABSPATH') || exit; ?>


<main class="page-main" id="home">
<section aria-labelledby="hero-title" class="hero">
<div class="portrait-column">
<div class="portrait-card">
<img class="portrait-image" decoding="async" loading="eager" <?php sr_page_content_image_attributes('home', 'photo.hero-seated'); ?> width="1100" height="1531" />
<div aria-hidden="true" class="portrait-gradient"></div>
<div class="portrait-copy">
<h2><?php sr_page_content_text('home', 'hero.h2.1'); ?></h2>
<p><?php sr_page_content_text('home', 'hero.p.1'); ?></p>
</div>
<div class="portrait-badge"><em>Shalini</em>  2x TEDx Speaker</div>
</div>
</div>
<div class="hero-content">
<div class="hero-intro">
<div class="eyebrow-row">
<span class="eyebrow"><?php sr_page_content_text('home', 'hero.span.1'); ?></span>
<span aria-hidden="true" class="slash">/</span>
<span class="eyebrow-muted"><?php sr_page_content_text('home', 'hero.span.2'); ?></span>
</div>
<h1 id="hero-title"><?php sr_page_content_text('home', 'hero.h1.1'); ?></h1>
<p class="hero-subtitle"><?php sr_page_content_text('home', 'hero.p.2'); ?></p>
</div>
<section aria-labelledby="impact-title" class="impact-card">
<h2 id="impact-title"><?php sr_page_content_text('home', 'impact.h2.1'); ?></h2>
<div class="stats-grid">
<article class="stat">
<strong>15,000<span>+</span></strong>
<p><?php sr_page_content_text('home', 'impact.p.1'); ?></p>
</article>
<article class="stat">
<strong>600,000<span>+</span></strong>
<p><?php sr_page_content_text('home', 'impact.p.2'); ?></p>
</article>
<article class="stat">
<strong>35<span>+</span></strong>
<p><?php sr_page_content_text('home', 'impact.p.3'); ?></p>
</article>
<article class="stat">
<strong>250<span>+</span></strong>
<p><?php sr_page_content_text('home', 'impact.p.4'); ?></p>
</article>
</div>
</section>
<div class="hero-actions">
<a class="btn btn-primary" href="<?php echo esc_url(sr_theme_url('services.html#consultations')); ?>" id="consultations">Book 1-on-1 Consultation <svg aria-hidden="true" class="icon icon-arrow-right" viewbox="0 0 20 20"><path d="M3.5 10h13M11 4.5 16.5 10 11 15.5"></path></svg></a>
<a class="btn btn-secondary" href="<?php echo esc_url(sr_theme_url('lms.html')); ?>" id="courses">
<svg aria-hidden="true" viewbox="0 0 24 24"><path d="m12 3 1.2 3.5L17 8l-3.8 1.5L12 13l-1.2-3.5L7 8l3.8-1.5L12 3Zm7 9 .8 2.2L22 15l-2.2.8L19 18l-.8-2.2L16 15l2.2-.8L19 12ZM5 12l1 2.8L9 16l-3 1.2L5 20l-1-2.8L1 16l3-1.2L5 12Z"></path></svg>
<span>Explore Courses</span>
</a>
</div>
<a class="corporate-inquiries" href="<?php echo esc_url(sr_theme_url('contact.html')); ?>">Corporate Inquiries <svg aria-hidden="true" class="icon icon-arrow-right" viewbox="0 0 20 20"><path d="M3.5 10h13M11 4.5 16.5 10 11 15.5"></path></svg></a>
</div>
</section>
<section aria-labelledby="about-title" class="about-section" id="about">
<div class="about-inner">
<div aria-label="About Shalini Rathod, Confidence, Styling and Presence" class="about-kicker">
<span>ABOUT SHALINI RATHOD</span>
<span aria-hidden="true" class="about-slash">/</span>
<span>MY JOURNEY &amp; METHODOLOGY</span>
</div>
<h2 id="about-title"><?php sr_page_content_text('home', 'about.h2.1'); ?></h2>
<div class="about-card">
<div class="about-copy">
<p><?php sr_page_content_text('home', 'about.p.1'); ?></p>
</div>
<a class="about-link" href="<?php echo esc_url(sr_theme_url('about.html')); ?>">Read More <svg aria-hidden="true" class="icon icon-arrow-right" viewBox="0 0 20 20"><path d="M3.5 10h13M11 4.5 16.5 10 11 15.5"></path></svg></a>
</div>
</div>
</section>
<section aria-labelledby="appearances-title" class="appearances-section" id="keynotes">
<div class="appearances-inner">
<div class="appearances-heading-row">
<div class="appearances-heading-copy">
<div class="appearances-kicker">
<span>GUEST APPEARANCES &amp; SPEAKING ENGAGEMENTS</span>
<span aria-hidden="true" class="appearances-slash">/</span>
<span>IN THE SPOTLIGHT</span>
</div>
<h2 id="appearances-title"><?php sr_page_content_text('home', 'appearances.h2.1'); ?></h2>
<p><?php sr_page_content_text('home', 'appearances.p.1'); ?></p>
</div>
<div aria-label="Appearance carousel controls" class="carousel-controls">
<button aria-label="Previous appearances" class="carousel-arrow carousel-prev" type="button"><svg aria-hidden="true" class="icon icon-chevron" viewbox="0 0 20 20"><path d="M11.75 5.5 7.25 10l4.5 4.5"></path></svg></button>
<button aria-label="Next appearances" class="carousel-arrow carousel-next" type="button"><svg aria-hidden="true" class="icon icon-chevron" viewbox="0 0 20 20"><path d="M8.25 5.5 12.75 10l-4.5 4.5"></path></svg></button>
</div>
</div>
<div aria-label="Guest appearances" class="appearance-carousel" tabindex="0">
<article class="appearance-card">
<div class="appearance-media">
<img data-fallback="<?php echo esc_url(sr_theme_asset('assets/hero-seated.webp')); ?>" decoding="async" loading="lazy" <?php sr_page_content_image_attributes('home', 'photo.37d4b95a0f45285b'); ?>/>
<span class="appearance-badge"><?php sr_page_content_text('home', 'appearances.span.1'); ?></span>
</div>
<div class="appearance-card-body">
<div class="appearance-meta"><span>TEDx Guest Appearance</span><span>2023</span></div>
<h3><?php sr_page_content_text('home', 'appearances.h3.1'); ?></h3>
<p><?php sr_page_content_text('home', 'appearances.p.2'); ?></p>
</div>
</article>
<article class="appearance-card">
<div class="appearance-media">
<img data-fallback="<?php echo esc_url(sr_theme_asset('assets/hero-seated.webp')); ?>" decoding="async" loading="lazy" <?php sr_page_content_image_attributes('home', 'photo.f63f4fdfd59be419'); ?>/>
<span class="appearance-badge"><?php sr_page_content_text('home', 'appearances.span.2'); ?></span>
</div>
<div class="appearance-card-body">
<div class="appearance-meta"><span>Podcast Guest</span><span>2024</span></div>
<h3><?php sr_page_content_text('home', 'appearances.h3.2'); ?></h3>
<p><?php sr_page_content_text('home', 'appearances.p.3'); ?></p>
</div>
</article>
<article class="appearance-card">
<div class="appearance-media">
<img data-fallback="<?php echo esc_url(sr_theme_asset('assets/hero-seated.webp')); ?>" decoding="async" loading="lazy" <?php sr_page_content_image_attributes('home', 'photo.55ffb19fa5f07e27'); ?>/>
<span class="appearance-badge"><?php sr_page_content_text('home', 'appearances.span.3'); ?></span>
</div>
<div class="appearance-card-body">
<div class="appearance-meta"><span>Celebrity &amp; Media Dialogue</span><span>2024</span></div>
<h3><?php sr_page_content_text('home', 'appearances.h3.3'); ?></h3>
<p><?php sr_page_content_text('home', 'appearances.p.4'); ?></p>
</div>
</article>
<article class="appearance-card">
<div class="appearance-media">
<img data-fallback="<?php echo esc_url(sr_theme_asset('assets/hero-seated.webp')); ?>" decoding="async" loading="lazy" <?php sr_page_content_image_attributes('home', 'photo.58b5c82a1c331696'); ?>/>
<span class="appearance-badge"><?php sr_page_content_text('home', 'appearances.span.4'); ?></span>
</div>
<div class="appearance-card-body">
<div class="appearance-meta"><span>Guest Talk &amp; Video</span><span>2024</span></div>
<h3><?php sr_page_content_text('home', 'appearances.h3.4'); ?></h3>
<p><?php sr_page_content_text('home', 'appearances.p.5'); ?></p>
</div>
</article>
<article class="appearance-card">
<div class="appearance-media">
<img data-fallback="<?php echo esc_url(sr_theme_asset('assets/hero-seated.webp')); ?>" decoding="async" loading="lazy" <?php sr_page_content_image_attributes('home', 'photo.46fff289999521e8'); ?>/>
<span class="appearance-badge"><?php sr_page_content_text('home', 'appearances.span.5'); ?></span>
</div>
<div class="appearance-card-body">
<div class="appearance-meta"><span>Conclave Panel</span><span>2024</span></div>
<h3><?php sr_page_content_text('home', 'appearances.h3.5'); ?></h3>
<p><?php sr_page_content_text('home', 'appearances.p.6'); ?></p>
</div>
</article>
</div>
<div aria-label="Choose carousel position" class="carousel-dots">
<button aria-label="Show slide group 1" class="carousel-dot active" type="button"></button>
<button aria-label="Show slide group 2" class="carousel-dot" type="button"></button>
<button aria-label="Show slide group 3" class="carousel-dot" type="button"></button>
<button aria-label="Show slide group 4" class="carousel-dot" type="button"></button>
<button aria-label="Show slide group 5" class="carousel-dot" type="button"></button>
</div>
<div aria-hidden="true" class="appearances-divider"></div>
<div class="appearances-cta-row">
<a class="btn appearances-primary" href="<?php echo esc_url(sr_theme_url('contact.html#academy-contact-form')); ?>">Corporate Inquiries <svg aria-hidden="true" class="icon icon-arrow-right" viewbox="0 0 20 20"><path d="M3.5 10h13M11 4.5 16.5 10 11 15.5"></path></svg></a>
<a class="btn appearances-secondary" href="<?php echo esc_url(sr_theme_url('contact.html#academy-contact-form')); ?>">
<svg aria-hidden="true" viewbox="0 0 24 24"><path d="m12 3 1.2 3.5L17 8l-3.8 1.5L12 13l-1.2-3.5L7 8l3.8-1.5L12 3Zm7 9 .8 2.2L22 15l-2.2.8L19 18l-.8-2.2L16 15l2.2-.8L19 12ZM5 12l1 2.8L9 16l-3 1.2L5 20l-1-2.8L1 16l3-1.2L5 12Z"></path></svg>
<span>Group Sessions</span>
</a>
</div>
</div>
</section>
<section aria-labelledby="tedx-coaching-title" class="tedx-coaching-section">
  <div class="tedx-coaching-inner">
    <div class="tedx-coaching-copy">
      <p class="tedx-coaching-kicker"><?php sr_page_content_text('home', 'tedx-coaching.p.1'); ?></p>
      <h2 id="tedx-coaching-title"><?php sr_page_content_text('home', 'tedx-coaching.h2.1'); ?></h2>
      <p><?php sr_page_content_text('home', 'tedx-coaching.p.2'); ?></p>
      <button class="btn tedx-coaching-cta" type="button" data-tedx-open>Enquire about TEDx coaching <svg aria-hidden="true" class="icon icon-arrow-right" viewBox="0 0 20 20"><path d="M3.5 10h13M11 4.5 16.5 10 11 15.5"></path></svg></button>
    </div>
    <?php $tedx_testimonials = [
      ['tedx-coaching.image-priya-munjal-tedx.1', 'tedx-coaching.blockquote.1', 'tedx-coaching.p.3', 1122, 1402],
      ['tedx-coaching.image-pranav-shah', 'tedx-coaching.pranav-quote', 'tedx-coaching.pranav-attribution', 1448, 1086],
    ]; ?>
    <div class="tedx-testimonial-carousel" data-tedx-testimonials role="group" aria-label="TEDx coaching testimonials">
      <div class="tedx-testimonial-slides" id="tedx-testimonial-slides">
        <?php foreach ($tedx_testimonials as [$photo, $quote, $attribution, $width, $height]) { ?>
          <article class="tedx-testimonial">
            <div class="tedx-testimonial-portrait">
              <img <?php sr_page_content_image_attributes('home', $photo); ?> loading="lazy" decoding="async" width="<?php echo (int) $width; ?>" height="<?php echo (int) $height; ?>">
            </div>
            <div class="tedx-testimonial-copy">
              <span class="tedx-testimonial-quote-mark" aria-hidden="true">“</span>
              <blockquote><?php sr_page_content_text('home', $quote); ?></blockquote>
              <p class="tedx-testimonial-attribution"><?php sr_page_content_text('home', $attribution); ?></p>
            </div>
          </article>
        <?php } ?>
      </div>
      <div class="tedx-testimonial-controls" data-testimonial-controls hidden>
        <span class="tedx-testimonial-status" data-testimonial-count aria-live="off"></span>
        <div class="tedx-testimonial-dots" role="group" aria-label="Choose a testimonial">
          <?php foreach ($tedx_testimonials as $index => $testimonial) { ?>
            <button type="button" class="tedx-testimonial-dot" data-testimonial-slide="<?php echo (int) $index; ?>" aria-label="<?php echo esc_attr(sprintf('Show testimonial %d of %d', $index + 1, count($tedx_testimonials))); ?>" aria-controls="tedx-testimonial-slides"></button>
          <?php } ?>
        </div>
        <button type="button" class="tedx-testimonial-rotation" data-testimonial-rotation aria-controls="tedx-testimonial-slides">Pause</button>
      </div>
    </div>
  </div>
</section>
<div class="tedx-enquiry-modal" id="tedx-enquiry-modal" hidden aria-hidden="true">
  <button class="tedx-enquiry-backdrop" type="button" data-tedx-close aria-label="Close TEDx enquiry"></button>
  <section class="tedx-enquiry-dialog" role="dialog" aria-modal="true" aria-labelledby="tedx-enquiry-title" aria-describedby="tedx-enquiry-intro" tabindex="-1">
    <button class="tedx-enquiry-close" type="button" data-tedx-close aria-label="Close">×</button>
    <p class="tedx-coaching-kicker">TEDx PREPARATION &amp; COACHING</p>
    <h2 id="tedx-enquiry-title">Let’s prepare your <em>TEDx talk.</em></h2>
    <p id="tedx-enquiry-intro" class="tedx-enquiry-intro">Share a few details and the Academy will get back to you shortly.</p>
    <form class="tedx-enquiry-form" id="tedx-enquiry-form" action="<?php echo esc_url(rest_url('sr-lms/v1/tedx-enquiry')); ?>" method="post">
      <label class="tedx-enquiry-honeypot" aria-hidden="true">Leave this field empty<input name="website" tabindex="-1" autocomplete="off"></label>
      <div class="tedx-enquiry-fields">
        <label>Full name<input name="name" type="text" autocomplete="name" maxlength="100" required></label>
        <label>Email address<input name="email" type="email" autocomplete="email" maxlength="100" required></label>
        <label class="tedx-enquiry-phone">Phone / WhatsApp<input name="phone" type="tel" autocomplete="tel" maxlength="40" required></label>
        <label class="tedx-enquiry-message">What do you need coaching for?<textarea name="message" rows="4" maxlength="3000" placeholder="Tell us a little about your TEDx talk or preparation goals…" required></textarea></label>
      </div>
      <p class="tedx-enquiry-status" id="tedx-enquiry-status" role="status" aria-live="polite"></p>
      <button class="btn tedx-coaching-cta tedx-enquiry-submit" type="submit">Send enquiry <svg aria-hidden="true" class="icon icon-arrow-right" viewBox="0 0 20 20"><path d="M3.5 10h13M11 4.5 16.5 10 11 15.5"></path></svg></button>
    </form>
    <div class="tedx-enquiry-success" id="tedx-enquiry-success" hidden tabindex="-1">
      <span class="tedx-enquiry-success-mark" aria-hidden="true">✓</span>
      <h3>Enquiry received</h3>
      <p></p>
      <button class="btn tedx-coaching-cta" type="button" data-tedx-close>Done</button>
    </div>
  </section>
</div>
<script>
(function(){
  var modal=document.getElementById('tedx-enquiry-modal');
  var form=document.getElementById('tedx-enquiry-form');
  if(!modal||!form)return;
  var dialog=modal.querySelector('.tedx-enquiry-dialog');
  var status=document.getElementById('tedx-enquiry-status');
  var success=document.getElementById('tedx-enquiry-success');
  var successText=success.querySelector('p');
  var lastFocus=null;
  function close(){modal.hidden=true;modal.setAttribute('aria-hidden','true');document.body.classList.remove('tedx-enquiry-open');if(lastFocus)lastFocus.focus();}
  document.addEventListener('click',function(event){
    var trigger=event.target.closest('[data-tedx-open]');
    if(trigger){event.preventDefault();lastFocus=trigger;form.hidden=false;success.hidden=true;status.textContent='';modal.hidden=false;modal.setAttribute('aria-hidden','false');document.body.classList.add('tedx-enquiry-open');window.setTimeout(function(){var first=form.querySelector('input[name="name"]');if(first)first.focus();},20);return;}
    if(event.target.closest('[data-tedx-close]')&&modal.contains(event.target))close();
  });
  document.addEventListener('keydown',function(event){if(event.key==='Escape'&&!modal.hidden)close();});
  form.addEventListener('submit',async function(event){
    event.preventDefault();status.textContent='Sending your enquiry…';status.classList.remove('is-error');
    var submit=form.querySelector('[type="submit"]');submit.disabled=true;
    try{
      var fields=Object.fromEntries(new FormData(form).entries());
      var response=await fetch(form.action,{method:'POST',body:JSON.stringify(fields),credentials:'same-origin',headers:{'Accept':'application/json','Content-Type':'application/json'}});
      var responseText=await response.text();
      var result;
      try{result=JSON.parse(responseText);}catch(parseError){throw new Error('The form service returned an unexpected response. Please try again in a moment or email the Academy directly.');}
      if(!response.ok||!result.success)throw new Error((result.data&&result.data.message)||result.message||'We could not send your enquiry. Please try again.');
      form.reset();form.hidden=true;status.textContent='';successText.textContent=result.data.message;success.hidden=false;success.focus();
    }catch(error){status.textContent=error.message||'We could not send your enquiry. Please try again.';status.classList.add('is-error');}
    finally{submit.disabled=false;}
  });
}());
</script>
<section aria-labelledby="recognition-title" class="recognition-section">
<div class="recognition-heading">
<p><?php sr_page_content_text('home', 'recognition.p.1'); ?></p>
<h2 id="recognition-title"><?php sr_page_content_text('home', 'recognition.h2.1'); ?></h2>
</div>
<div aria-label="Featured media and speaking platforms" class="recognition-marquee">
<div class="recognition-track">
<div class="recognition-group">
<article class="recognition-card" style="--brand:#e52b32"><div class="recognition-logo"><img <?php sr_page_content_image_attributes('home', 'photo.yourstory-original'); ?> loading="lazy"/></div></article>
<article class="recognition-card" style="--brand:#33629a"><div class="recognition-logo"><img <?php sr_page_content_image_attributes('home', 'photo.forbes-india-original'); ?> loading="lazy"/></div></article>
<article class="recognition-card" style="--brand:#ed1c24"><div class="recognition-logo"><img <?php sr_page_content_image_attributes('home', 'photo.outlook-original'); ?> loading="lazy"/></div></article>
<article class="recognition-card" data-logo="josh-talks" style="--brand:#ef3e42"><div class="recognition-logo"><img <?php sr_page_content_image_attributes('home', 'photo.josh-talks-original'); ?> loading="lazy"/></div></article>
<article class="recognition-card" style="--brand:#e40185"><div class="recognition-logo"><img <?php sr_page_content_image_attributes('home', 'photo.femina-original'); ?> loading="lazy"/></div></article>
<article class="recognition-card" style="--brand:#151515"><div class="recognition-logo"><img <?php sr_page_content_image_attributes('home', 'photo.elle-india-original'); ?> loading="lazy"/></div></article>
</div>
<div class="recognition-group" aria-hidden="true">
<article class="recognition-card" style="--brand:#e52b32"><div class="recognition-logo"><img <?php sr_page_content_image_attributes('home', 'photo.yourstory-original', true); ?> loading="lazy"/></div></article>
<article class="recognition-card" style="--brand:#33629a"><div class="recognition-logo"><img <?php sr_page_content_image_attributes('home', 'photo.forbes-india-original', true); ?> loading="lazy"/></div></article>
<article class="recognition-card" style="--brand:#ed1c24"><div class="recognition-logo"><img <?php sr_page_content_image_attributes('home', 'photo.outlook-original', true); ?> loading="lazy"/></div></article>
<article class="recognition-card" data-logo="josh-talks" style="--brand:#ef3e42"><div class="recognition-logo"><img <?php sr_page_content_image_attributes('home', 'photo.josh-talks-original', true); ?> loading="lazy"/></div></article>
<article class="recognition-card" style="--brand:#e40185"><div class="recognition-logo"><img <?php sr_page_content_image_attributes('home', 'photo.femina-original', true); ?> loading="lazy"/></div></article>
<article class="recognition-card" style="--brand:#151515"><div class="recognition-logo"><img <?php sr_page_content_image_attributes('home', 'photo.elle-india-original', true); ?> loading="lazy"/></div></article>
</div>
</div>
</div>
</section>
<section aria-labelledby="services-title" class="services-section" id="services">
<div class="services-inner">
<div class="services-heading">
<div class="services-kicker">
<span>COACHING &amp; LEARNING ARCHITECTURE</span>
<span aria-hidden="true" class="services-slash">/</span>
<span>6 FLAGSHIP OFFERINGS</span>
</div>
<h2 id="services-title"><?php sr_page_content_text('home', 'services.h2.1'); ?></h2>
<p><?php sr_page_content_text('home', 'services.p.1'); ?></p>
</div>
<div aria-label="Flagship services carousel controls" class="services-carousel-controls">
<button aria-controls="flagship-services" aria-label="Previous service cards" class="carousel-arrow services-carousel-prev" type="button"><svg aria-hidden="true" class="icon icon-chevron" viewbox="0 0 20 20"><path d="M11.75 5.5 7.25 10l4.5 4.5"></path></svg></button>
<button aria-controls="flagship-services" aria-label="Next service cards" class="carousel-arrow services-carousel-next" type="button"><svg aria-hidden="true" class="icon icon-chevron" viewbox="0 0 20 20"><path d="M8.25 5.5 12.75 10l-4.5 4.5"></path></svg></button>
</div>
<div aria-label="Flagship services" class="services-grid" id="flagship-services" tabindex="0"><article class="service-card communication-call-card">
<div class="service-card-media">
<img <?php sr_page_content_image_attributes('home', 'services.image-56b26a931fb35180.1'); ?> loading="lazy"/>
<span class="service-card-image-label">1:1 Communication</span>
</div>
<div class="service-topline">
<span aria-hidden="true" class="service-icon-box">
<svg viewbox="0 0 24 24"><path d="M5 5.5h14a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H9l-4 3v-3.2a2 2 0 0 1-2-2V7.5a2 2 0 0 1 2-2Z"></path></svg>
</span>
<span class="service-badge service-badge-warm"><?php sr_page_content_text('home', 'services.span.1'); ?></span>
</div>
<h3><?php sr_page_content_text('home', 'services.h3.1'); ?></h3>
<p class="service-intro"><?php sr_page_content_text('home', 'services.p.2'); ?></p>
<div aria-label="Session options" class="service-toggle">
<button type="button" data-duration="30" aria-pressed="false">30 Min Call</button>
<button class="active" type="button" data-duration="60" aria-pressed="true">60 Min Deep</button>
</div>
<div class="service-price" data-price30="₹3,750" data-price60="₹7,999">₹7,999</div>
<div class="service-subtitle" data-subtitle30="" data-subtitle60=""></div>
<p class="service-description" data-duration-copy="30" hidden><?php sr_page_content_text('home', 'services.p.3'); ?></p>
<p class="service-description" data-duration-copy="60"><?php sr_page_content_text('home', 'services.p.4'); ?></p>
<div aria-hidden="true" class="service-divider"></div>
<ul class="service-features" data-duration-list="30" hidden>
<li><?php sr_page_content_text('home', 'services.li.1'); ?></li>
<li><?php sr_page_content_text('home', 'services.li.2'); ?></li>
<li><?php sr_page_content_text('home', 'services.li.3'); ?></li>
</ul>
<ul class="service-features" data-duration-list="60">
<li><?php sr_page_content_text('home', 'services.li.4'); ?></li>
<li><?php sr_page_content_text('home', 'services.li.5'); ?></li>
<li><?php sr_page_content_text('home', 'services.li.6'); ?></li>
<li><?php sr_page_content_text('home', 'services.li.7'); ?></li>
</ul>
<a class="service-cta service-cta-dark booking-trigger" href="<?php echo esc_url(sr_theme_url('services.html#consultations')); ?>" data-booking-offer="comm-call">
<span data-home-booking-label>Book 60 Mins Call</span>
              <svg aria-hidden="true" class="icon icon-arrow-right" viewbox="0 0 20 20"><path d="M3.5 10h13M11 4.5 16.5 10 11 15.5"></path></svg>
</a>
</article>
<article class="service-card styling-consultation-card styling-card home-white-card">
<div class="service-card-media">
<img <?php sr_page_content_image_attributes('home', 'services.image-5d58cea5b7e5b51a.1'); ?> loading="lazy"/>
<span class="service-card-image-label">Personal Styling</span>
</div>
<div class="service-topline">
<span aria-hidden="true" class="service-icon-box">
<svg viewbox="0 0 24 24"><path d="m12 3 1.1 3.4L16.5 8l-3.4 1.4L12 13l-1.1-3.6L7.5 8l3.4-1.6L12 3Z"></path><path d="m18.5 12 .8 2.2 2.2.8-2.2.8-.8 2.2-.8-2.2-2.2-.8 2.2-.8.8-2.2Z"></path><path d="m6 13 1 2.8 2.8 1L7 18l-1 2.8L5 18l-2.8-1L5 15.8 6 13Z"></path></svg>
</span>
<span class="service-badge service-badge-warm"><?php sr_page_content_text('home', 'services.span.2'); ?></span>
</div>
<h3><?php sr_page_content_text('home', 'services.h3.2'); ?></h3>
<p class="service-intro"><?php sr_page_content_text('home', 'services.p.5'); ?></p>
<div aria-label="Session options" class="service-toggle">
<button type="button" data-duration="30" aria-pressed="false">30 Min</button>
<button class="active" type="button" data-duration="60" aria-pressed="true">60 Min</button>
</div>
<div class="service-price" data-price30="₹3,750" data-price60="₹7,999">₹7,999</div>

<p class="service-description" data-duration-copy="30" hidden><?php sr_page_content_text('home', 'services.p.6'); ?></p>
<p class="service-description" data-duration-copy="60"><?php sr_page_content_text('home', 'services.p.7'); ?></p>
<div aria-hidden="true" class="service-divider"></div>
<ul class="service-features" data-duration-list="30" hidden>
<li><?php sr_page_content_text('home', 'services.li.8'); ?></li>
<li><?php sr_page_content_text('home', 'services.li.9'); ?></li>
<li><?php sr_page_content_text('home', 'services.li.10'); ?></li>
</ul>
<ul class="service-features" data-duration-list="60">
<li><?php sr_page_content_text('home', 'services.li.11'); ?></li>
<li><?php sr_page_content_text('home', 'services.li.12'); ?></li>
<li><?php sr_page_content_text('home', 'services.li.13'); ?></li>
<li><?php sr_page_content_text('home', 'services.li.14'); ?></li>
</ul>
<a class="service-cta service-cta-dark booking-trigger" href="<?php echo esc_url(sr_theme_url('services.html#consultations')); ?>" data-booking-offer="style-call">
<span data-home-booking-label>Book 60 Mins Call</span>
              <svg aria-hidden="true" class="icon icon-arrow-right" viewbox="0 0 20 20"><path d="M3.5 10h13M11 4.5 16.5 10 11 15.5"></path></svg>
</a>
</article>
<article class="service-card styling-card home-consultation-card home-light-green-card">
<div class="service-card-media">
<img <?php sr_page_content_image_attributes('home', 'services.image-communication-workshop.1'); ?> loading="lazy" width="1300" height="515" />
<span class="service-card-image-label">Personal Styling</span>
</div>
<div class="service-topline"><span aria-hidden="true" class="service-icon-box"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="8.5"></circle><circle cx="9" cy="9" r="1.2"></circle><circle cx="15" cy="9" r="1.2"></circle><circle cx="9" cy="15" r="1.2"></circle><circle cx="15" cy="15" r="1.2"></circle></svg></span><span class="service-badge service-badge-match"><?php sr_page_content_text('home', 'services.span.3'); ?></span></div>
<h3><?php sr_page_content_text('home', 'services.h3.3'); ?></h3>
<p class="service-intro"><?php sr_page_content_text('home', 'services.p.8'); ?></p>
<div aria-label="Available session duration" class="service-toggle" style="grid-template-columns:minmax(0,1fr)"><button class="active" type="button" data-duration="90" aria-pressed="true">90 Min</button></div>
<div class="service-price">₹13,999</div><div aria-hidden="true" class="service-divider"></div>
<ul class="service-features"><li><?php sr_page_content_text('home', 'services.li.15'); ?></li><li><?php sr_page_content_text('home', 'services.li.16'); ?></li><li><?php sr_page_content_text('home', 'services.li.17'); ?></li><li><?php sr_page_content_text('home', 'services.li.18'); ?></li></ul>
<a class="service-cta service-cta-dark booking-trigger" href="<?php echo esc_url(sr_theme_url('services.html#consultations')); ?>" data-booking-offer="color-call"><span data-home-booking-label>Book 90 Mins Call</span><svg aria-hidden="true" class="icon icon-arrow-right" viewBox="0 0 20 20"><path d="M3.5 10h13M11 4.5 16.5 10 11 15.5"></path></svg></a>
</article>
<article class="service-card styling-card home-consultation-card home-light-green-card">
<div class="service-card-media">
<img <?php sr_page_content_image_attributes('home', 'services.image-styling-consultation.1'); ?> loading="lazy" width="1300" height="688" />
<span class="service-card-image-label">Personal Styling</span>
</div>
<div class="service-topline"><span aria-hidden="true" class="service-icon-box"><svg viewBox="0 0 24 24"><path d="m12 3 1.1 3.4L16.5 8l-3.4 1.4L12 13l-1.1-3.6L7.5 8l3.4-1.6L12 3Z"></path><path d="m18.5 12 .8 2.2 2.2.8-2.2.8-.8 2.2-.8-2.2-2.2-.8 2.2-.8.8-2.2Z"></path><path d="m6 13 1 2.8 2.8 1L7 18l-1 2.8L5 18l-2.8-1L5 15.8 6 13Z"></path></svg></span><span class="service-badge service-badge-match"><?php sr_page_content_text('home', 'services.span.4'); ?></span></div>
<h3><?php sr_page_content_text('home', 'services.h3.4'); ?></h3>
<p class="service-intro"><?php sr_page_content_text('home', 'services.p.9'); ?></p>
<div aria-label="Session options" class="service-toggle">
<button type="button" data-duration="30" aria-pressed="false">30 Min</button>
<button class="active" type="button" data-duration="60" aria-pressed="true">60 Min</button>
</div>
<div class="service-price" data-price30="₹3,750" data-price60="₹7,999">₹7,999</div><div aria-hidden="true" class="service-divider"></div>
<ul class="service-features"><li><?php sr_page_content_text('home', 'services.li.19'); ?></li><li><?php sr_page_content_text('home', 'services.li.20'); ?></li><li><?php sr_page_content_text('home', 'services.li.21'); ?></li><li><?php sr_page_content_text('home', 'services.li.22'); ?></li></ul>
<a class="service-cta service-cta-dark booking-trigger" href="<?php echo esc_url(sr_theme_url('services.html#consultations')); ?>" data-booking-offer="occasion-call"><span data-home-booking-label>Book 60 Mins Call</span><svg aria-hidden="true" class="icon icon-arrow-right" viewBox="0 0 20 20"><path d="M3.5 10h13M11 4.5 16.5 10 11 15.5"></path></svg></a>
</article>
<article class="service-card speakathon-course-card">
<div class="service-card-media speakathon-card-media">
<img <?php sr_page_content_image_attributes('home', 'services.image-speakathon-cover.1'); ?> loading="lazy" width="1400" height="788" />
<span class="service-card-image-label">Communication Course</span>
</div>
<span class="speakathon-card-overline">COMMUNICATION COURSE · RECORDED</span>
<h3><?php sr_page_content_text('home', 'services.h3.5'); ?></h3>
<p class="service-intro"><?php sr_page_content_text('home', 'services.p.10'); ?></p>
<div class="speakathon-card-highlights"><span>Bonus Study Materials</span><span>Certification</span><span>One Free 1:1 Call</span></div>
<div class="service-price">₹5,999</div>
<div class="service-old-price">Sample course price · To be confirmed</div>
<div aria-hidden="true" class="service-divider"></div>
<ul class="service-features">
<li><?php sr_page_content_text('home', 'services.li.23'); ?></li>
<li><?php sr_page_content_text('home', 'services.li.24'); ?></li>
<li><?php sr_page_content_text('home', 'services.li.25'); ?></li>
<li><?php sr_page_content_text('home', 'services.li.26'); ?></li>
<li><span aria-hidden="true" class="service-check">✓</span><span>30-min Free 1:1 Call (worth ₹3,750)</span></li>
</ul>
<a class="service-cta service-cta-brown" href="<?php echo esc_url(sr_theme_url('lms-course.html?course=speakathon')); ?>">
<svg aria-hidden="true" class="service-cta-cap" viewbox="0 0 24 24"><path d="m3 9 9-4 9 4-9 4-9-4Z"></path><path d="M6.5 12v3.2c0 1.3 2.5 2.8 5.5 2.8s5.5-1.5 5.5-2.8V12"></path></svg>
              Explore the Course
            </a>
</article>
<article class="service-card styling-card signature-blueprint-card">
<div class="service-card-media">
<img <?php sr_page_content_image_attributes('home', 'services.image-2f5ed7f7555c4d1b.1'); ?> loading="lazy"/>
<span class="service-card-image-label">Image Styling Course</span>
</div>
<div class="service-topline">
<span aria-hidden="true" class="service-icon-box">
<svg viewbox="0 0 24 24"><path d="M12 4a8 8 0 1 0 0 16h1.2a1.8 1.8 0 0 0 0-3.6h-.7a1.4 1.4 0 0 1 0-2.8h2A5.5 5.5 0 0 0 20 8.1C20 5.8 16.4 4 12 4Z"></path><circle cx="7.5" cy="10" r=".8"></circle><circle cx="10" cy="7.5" r=".8"></circle><circle cx="14" cy="7.3" r=".8"></circle><circle cx="16.5" cy="10.2" r=".8"></circle></svg>
</span>
<span class="service-badge service-badge-match"><?php sr_page_content_text('home', 'services.span.5'); ?></span>
</div>
<h3><?php sr_page_content_text('home', 'services.h3.6'); ?></h3>
<p class="service-intro"><?php sr_page_content_text('home', 'services.p.11'); ?></p>
<div class="service-stats">
<span><svg aria-hidden="true" viewbox="0 0 24 24"><circle cx="12" cy="12" r="8"></circle><path d="M12 8v4l2.7 1.7"></path></svg><span>7<br/>Modules</span></span>
<span><svg aria-hidden="true" viewbox="0 0 24 24"><path d="M4 5.5c2.8 0 5.1.4 8 2.3 2.9-1.9 5.2-2.3 8-2.3v12c-2.8 0-5.1.4-8 2.3-2.9-1.9-5.2-2.3-8-2.3v-12Z"></path><path d="M12 7.8v12"></path></svg><span>25<br/>Lessons</span></span>
<span><svg aria-hidden="true" class="service-shield" viewbox="0 0 24 24"><path d="M12 3.5 19 6v5.3c0 4.5-2.8 7.4-7 9.2-4.2-1.8-7-4.7-7-9.2V6l7-2.5Z"></path><path d="m9 12 2 2 4-4"></path></svg><span>Certificate</span></span>
</div>
<div class="service-price">₹9,999</div>
<p class="service-description"><?php sr_page_content_text('home', 'services.p.12'); ?></p>
<div aria-hidden="true" class="service-divider"></div>
<ul class="service-features">
<li><?php sr_page_content_text('home', 'services.li.27'); ?></li>
<li><?php sr_page_content_text('home', 'services.li.28'); ?></li>
<li><?php sr_page_content_text('home', 'services.li.29'); ?></li>
<li><?php sr_page_content_text('home', 'services.li.30'); ?></li>
<li><?php sr_page_content_text('home', 'services.li.31'); ?></li>
</ul>
<a class="service-cta service-cta-brown" href="<?php echo esc_url(sr_theme_url('lms-course.html?course=power-dressing')); ?>">
<svg aria-hidden="true" class="service-cta-cap" viewbox="0 0 24 24"><path d="m3 9 9-4 9 4-9 4-9-4Z"></path><path d="M6.5 12v3.2c0 1.3 2.5 2.8 5.5 2.8s5.5-1.5 5.5-2.8V12"></path></svg>
              Explore the Course
            </a>
</article>

</div>
<div aria-label="Choose service card group" class="services-carousel-dots" role="group"></div>
<div class="home-package-prompt">
<h2><?php sr_page_content_text('home', 'services.h2.2'); ?></h2>
<a class="service-cta service-cta-dark" href="<?php echo esc_url(sr_theme_url('services.html#packages')); ?>">Explore here<svg aria-hidden="true" class="icon icon-arrow-right" viewBox="0 0 20 20"><path d="M3.5 10h13M11 4.5 16.5 10 11 15.5"></path></svg></a>
</div>
</div>
</section>
<section aria-labelledby="contact-title" class="contact-section" id="contact">
<div class="contact-inner">
<div class="contact-heading">
<div class="contact-kicker">CORPORATE &amp; SPEAKING INQUIRIES</div>
<h2 id="contact-title"><?php sr_page_content_text('home', 'contact.h2.1'); ?></h2>
<p><?php sr_page_content_text('home', 'contact.p.1'); ?></p>
</div>
<?php echo '<div id="inquiry-form">' . sr_theme_cf7_form('Academy website inquiry', 'inquiry-card') . '</div>'; ?>
</div>
</section>
</main>

  <div class="booking-modal" id="booking-modal" hidden aria-hidden="true">
    <button class="booking-modal-backdrop" type="button" aria-label="Close booking dialog"></button>
    <section class="booking-dialog" role="dialog" aria-modal="true" aria-labelledby="booking-title">
      <header class="booking-dialog-header">
        <div>
          <p class="booking-step-label">CONSULTATION REQUEST <span aria-hidden="true">·</span> <span id="booking-step-count">STEP 1 OF 3</span></p>
          <h2 id="booking-title">Reserve Your <em>Transformation</em></h2>
        </div>
        <button class="booking-close" type="button" aria-label="Close booking dialog">
          <svg viewBox="0 0 20 20" aria-hidden="true"><path d="m5 5 10 10M15 5 5 15"/></svg>
        </button>
      </header>

      <div class="booking-step booking-step-one" data-booking-step="1">
        <label class="booking-field booking-offering-field">
          <span>SELECT OFFERING:</span>
          <select id="booking-offering">
            <optgroup label="Discovery Call (Complimentary)">
              <option value="discovery">15-Min Discovery Call (Free · Direct with Shalini)</option>
            </optgroup>
            <optgroup label="1:1 Consultations (1 Session)">
              <option value="comm-call" selected>1:1 Communication &amp; Confidence</option>
              <option value="style-call">1:1 Image Styling &amp; Confidence</option>
              <option value="color-call">Personalised Colour Analysis Consultation</option>
              <option value="occasion-call">Personalised Occasion Styling</option>
            </optgroup>
            <optgroup label="Flagship 7-Session Packages">
              <option value="comm-package">Communication Skills &amp; Confidence Makeover (7 Sessions)</option>
              <option value="style-package">Image &amp; Styling Makeover (7 Sessions)</option>
            </optgroup>
            <optgroup label="Additional Coaching Programs"><option value="communication-training">Professional Communication Training (5 Sessions)</option><option value="complete-makeover">Complete Image Transformation (5 Sessions)</option></optgroup>
            <optgroup label="Additional Coaching Programs"><option value="communication-training">Professional Communication Training (5 Sessions)</option><option value="complete-makeover">Complete Image Transformation (5 Sessions)</option></optgroup>
            <optgroup label="Self-Learning Courses">
              <option value="speakathon">21-Day Speakathon Challenge</option>
              <option value="styling-course">Power Dressing / Styling</option>
              <option value="dining-etiquette">Dining Etiquette</option>
              <option value="power-bundle">The Power Bundle</option>
            </optgroup>
          </select>
        </label>

        <div class="booking-duration-wrap" id="booking-duration-wrap">
          <p class="booking-control-label">SESSION DURATION:</p>
          <div class="booking-duration-options" role="group" aria-label="Choose session duration">
            <button class="booking-duration-option" type="button" data-booking-duration="30">
              <span class="booking-duration-top"><strong>30 Minutes</strong><span>₹3,750</span></span>
            </button>
            <button class="booking-duration-option active" type="button" data-booking-duration="60">
              <span class="booking-duration-top"><strong>60 Minutes</strong><span>₹7,999</span></span>
              <small>Comprehensive Deep Dive</small>
            </button>
            <button class="booking-duration-option" type="button" data-booking-duration="90">
              <span class="booking-duration-top"><strong>90 Minutes</strong><span>₹13,999</span></span>
              <small>Personalised colour analysis</small>
            </button>
          </div>
        </div>

        <div class="booking-schedule-box" id="booking-schedule-box">
          <p class="booking-schedule-title">
            <svg viewBox="0 0 20 20" aria-hidden="true"><rect x="3.5" y="5" width="13" height="11" rx="1.6"/><path d="M6.5 3.5v3M13.5 3.5v3M3.5 8h13"/></svg>
            <span id="booking-date-label">SELECT PREFERRED DATE &amp; TIME:</span>
          </p>
          <div class="booking-schedule-grid">
            <label class="booking-field">
              <span>Date:</span>
              <input id="booking-date" type="date" />
            </label>
            <label class="booking-field">
              <span>Time Slot:</span>
              <select id="booking-time">
                <option>10:00 AM - 11:00 AM IST</option>
                <option>11:30 AM - 12:30 PM IST</option>
                <option selected>02:00 PM - 03:00 PM IST</option>
                <option>04:30 PM - 05:30 PM IST</option>
                <option>07:00 PM - 08:00 PM IST (Evening / Global)</option>
              </select>
            </label>
          </div>
          <p class="booking-schedule-note" id="booking-schedule-note">Live availability is checked with Google Calendar. Paid 1:1 sessions are confirmed after payment; discovery and package requests are confirmed separately.</p>
        </div>

        <div class="booking-step-footer">
          <div class="booking-investment">
            <span>Total Investment</span>
            <strong id="booking-total">₹7,999</strong>
          </div>
          <button class="booking-primary-action" id="booking-continue" type="button">
            <span>Continue to Details</span>
            <svg viewBox="0 0 20 20" aria-hidden="true"><path d="M3.5 10h13M11 4.5 16.5 10 11 15.5"/></svg>
          </button>
        </div>
      </div>

      <div class="booking-step booking-step-two" data-booking-step="2" hidden><?php echo sr_theme_cf7_form('Consultation and service request', 'booking-cf7-form'); if (function_exists('sr_lms_whatsapp_opt_in')) echo sr_lms_whatsapp_opt_in(); ?></div>

      <div class="booking-step booking-step-three" data-booking-step="3" hidden>
        <div class="booking-confirmation-icon">
          <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m7.8 12.1 2.8 2.8 5.7-5.8"/></svg>
        </div>
        <p class="booking-confirmation-kicker">BOOKING REQUEST PENDING</p>
        <h3>Thank you, <span id="booking-confirmation-name">there</span>.</h3>
        <p>We have received your preferred date and time. Our team will confirm the availability and any payment arrangements.</p>
        <div class="booking-confirmation-summary" id="booking-confirmation-summary"></div>
        <a class="booking-primary-action booking-send-request" id="booking-send-request" href="mailto:shalinirathodofficial@gmail.com">Open Email App to Send <svg class="cta-arrow-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 12h16m-7-7 7 7-7 7"/></svg></a><button type="button" class="booking-done" id="booking-copy-request">Copy Request</button>
        <button class="booking-done" type="button" id="booking-done">Close</button>
      </div>
    </section>
  </div>

