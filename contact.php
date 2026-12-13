<?php
require __DIR__ . '/config.php';
$page = 'contact'; $title = 'Contact Us'; $bg = 'hero-roofer';
$lead = 'Tell us about your roof. We call back within one business hour.';
include __DIR__ . '/partials/header.php';
include __DIR__ . '/partials/page-hero.php';
?>

<section class="sec cinfo">
  <div class="wrap">
    <div class="cards4">
      <a class="ci cut" href="tel:<?= e(SITE['tel']) ?>" data-reveal><i class="ic ic-phone"></i><h4>Call us</h4><p><?= e(SITE['phone']) ?></p><small>Emergency line 24/7</small></a>
      <a class="ci cut" href="mailto:<?= e(SITE['email']) ?>" data-reveal><i class="ic ic-mail"></i><h4>Email us</h4><p><?= e(SITE['email']) ?></p><small>Reply within one business day</small></a>
      <div class="ci cut" data-reveal><i class="ic ic-pin"></i><h4>Visit us</h4><p><?= e(SITE['address']) ?></p><small>By appointment</small></div>
      <div class="ci cut" data-reveal><i class="ic ic-clock"></i><h4>Opening hours</h4><p>Mon–Sat 7 AM – 7 PM</p><small>Emergency calls 24/7</small></div>
    </div>
  </div>
</section>

<section class="sec cmain" id="quote">
  <div class="wrap cmain__grid">
    <form class="cform cut js-form" action="api/contact.php" method="post" novalidate data-reveal>
      <h2 class="cform__h">Request a free quote</h2>
      <input class="hp" type="text" name="website" tabindex="-1" autocomplete="off">
      <div class="row2">
        <label><span>Full name</span><input name="name" required autocomplete="name"></label>
        <label><span>Phone</span><input name="phone" type="tel" required autocomplete="tel"></label>
      </div>
      <div class="row2">
        <label><span>Email</span><input name="email" type="email" autocomplete="email"></label>
        <label><span>Service</span>
          <select name="service"><option>Roof Replacement</option><option>Roof Repair</option><option>Metal Roofing</option><option>Tile Roofing</option><option>Inspection</option><option>Emergency Leak</option></select>
        </label>
      </div>
      <label><span>How can we help?</span><textarea name="message" rows="5"></textarea></label>
      <button class="btn btn--full" type="submit"><span>Send Request</span></button>
      <p class="form__msg" role="status"></p>
    </form>
    <div class="cmain__side">
      <div class="map cut" data-reveal="right"><iframe title="Service area map" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://www.openstreetmap.org/export/embed.html?bbox=-97.0%2C32.6%2C-96.5%2C32.95&amp;layer=mapnik"></iframe></div>
      <div class="next cut" data-reveal="right">
        <h3>What happens next?</h3>
        <ol><li><b>1</b>We call you back within one business hour.</li><li><b>2</b>We book a free inspection at a time that suits you.</li><li><b>3</b>You get a fixed written quote within 24 hours.</li></ol>
      </div>
    </div>
  </div>
</section>

<section class="sos" id="sos">
  <div class="wrap sos__in">
    <div class="sos__ring"><span></span><span></span><i class="ic ic-phone"></i></div>
    <div class="sos__txt"><b>Storm damage or an active leak?</b><span>Do not wait for the form. Call now for 24/7 emergency tarping and repair.</span></div>
    <a class="btn btn--light" href="tel:<?= e(SITE['tel']) ?>"><span><?= e(SITE['phone']) ?></span></a>
  </div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>
