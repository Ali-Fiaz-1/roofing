<?php
require __DIR__ . '/config.php';
$page = 'about'; $title = 'About Us'; $bg = 'drill';
$lead = 'A family-run roofing company built on honest advice, careful work and roofs that last.';
include __DIR__ . '/partials/header.php';
include __DIR__ . '/partials/page-hero.php';

$values = [
  ['ic-shield', 'Integrity', 'We tell you what your roof really needs, even when that means a small repair instead of a big job.'],
  ['ic-award', 'Craftsmanship', 'Every detail from flashing to ridge cap is done the right way, then checked twice.'],
  ['ic-clock', 'Reliability', 'We show up when we say we will, keep you updated and finish on schedule.'],
  ['ic-tag', 'Fair pricing', 'Fixed written quotes with no surprises. The price you sign is the price you pay.'],
];
$mile = [
  ['1999', 'Founded', 'Two roofers and one truck start serving neighbours across the city.'],
  ['2007', 'First crew expansion', 'Our own trained crews replace subcontractors on every job.'],
  ['2014', 'Metal and tile', 'We add metal and tile specialists to cover every roof type.'],
  ['2020', '5,000 roofs', 'A milestone built one honest quote at a time.'],
  ['Today', 'Still family-run', 'Same values, bigger team, better tools.'],
];
?>

<section class="sec about">
  <div class="wrap about__grid">
    <div class="about__media" data-reveal="left">
      <div class="cut about__img1"><img src="assets/img/crew-two.jpg" alt="Roofing crew on a residential roof" loading="lazy"></div>
      <div class="cut about__img2"><img src="assets/img/shingles-carry.jpg" alt="Roofer carrying shingles" loading="lazy"></div>
      <div class="badge"><b data-count="25" data-suffix="+">25+</b><span>Years of<br>experience</span></div>
    </div>
    <div class="about__copy">
      <span class="eyebrow" data-reveal><i></i>Our story</span>
      <h2 class="h2" data-reveal>Started on a single roof, grown on word of mouth</h2>
      <p data-reveal>We began with two roofers, one truck and a simple idea: treat every home like our own. Over 25 years that idea has grown into a trusted local team, but it has never changed.</p>
      <p data-reveal>Today our trained crews handle everything from emergency leaks to complete replacements. Most of our work still comes from neighbours recommending us to neighbours, and that is the review we care about most.</p>
      <ul class="ticks" data-reveal>
        <li>Licensed, bonded and fully insured</li>
        <li>Our own crews on every job</li>
        <li>Written workmanship warranty</li>
      </ul>
      <a class="btn" href="contact.php" data-magnet data-reveal><span>Meet Us On Site</span></a>
    </div>
  </div>
</section>

<section class="stats" id="stats">
  <div class="stats__bg" data-parallax="0.12"><img src="assets/img/tile-pattern.jpg" alt="" loading="lazy"></div>
  <div class="wrap stats__grid">
    <div class="stat" data-reveal><b data-count="5200" data-suffix="+">0</b><span>Roofs completed</span></div>
    <div class="stat" data-reveal><b data-count="25" data-suffix="+">0</b><span>Years in business</span></div>
    <div class="stat" data-reveal><b data-count="98" data-suffix="%">0</b><span>Customers recommend us</span></div>
    <div class="stat" data-reveal><b data-count="40" data-suffix="+">0</b><span>Trained crew members</span></div>
  </div>
</section>

<section class="sec values">
  <div class="wrap">
    <div class="sec__head sec__head--c">
      <span class="eyebrow" data-reveal><i></i>What we stand for</span>
      <h2 class="h2" data-reveal>The values behind every roof</h2>
    </div>
    <div class="vals">
      <?php foreach ($values as [$ic, $t, $d]): ?>
      <div class="val cut" data-reveal><i class="ic <?= $ic ?>"></i><h3><?= e($t) ?></h3><p><?= e($d) ?></p></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="sec timeline">
  <div class="wrap tl__grid">
    <div class="tl__intro">
      <span class="eyebrow" data-reveal><i></i>Our journey</span>
      <h2 class="h2" data-reveal>25 years of getting it right</h2>
      <div class="cut tl__img" data-reveal><img src="assets/img/metal-roof.jpg" alt="Finished metal roof" loading="lazy"></div>
    </div>
    <ol class="tl">
      <?php foreach ($mile as [$y, $t, $d]): ?>
      <li data-reveal><b><?= e($y) ?></b><div><h4><?= e($t) ?></h4><p><?= e($d) ?></p></div></li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<?php include __DIR__ . '/partials/cta.php'; include __DIR__ . '/partials/footer.php'; ?>
