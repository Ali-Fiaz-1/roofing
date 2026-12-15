<?php
require __DIR__ . '/config.php';
$page = 'services'; $title = 'Our Services'; $bg = 'tile-crew';
$lead = 'Every roofing service you need, from a small leak to a complete new roof system.';
$extraCss = ['assets/css/services.css?v=1'];
include __DIR__ . '/partials/header.php';
include __DIR__ . '/partials/page-hero.php';

$slugOf = ['Roof Replacement' => 'roof-replacement', 'Roof Repair' => 'roof-repair', 'Metal Roofing' => 'metal-roofing', 'Tile Roofing' => 'tile-roofing', 'Shingle Roofing' => 'shingle-roofing', 'Inspections' => 'inspections'];
$svc = [
  ['Roof Replacement', 'tearoff', 'A complete tear-off and new roof system, built to your home and budget.', ['Full tear-off and deck inspection', 'Premium underlayment and ventilation', 'Choice of shingle, metal or tile', 'Daily clean-up and magnet sweep']],
  ['Roof Repair', 'crew-two', 'Leaks, storm damage and missing shingles fixed fast, often the same day.', ['Leak detection and sealing', 'Flashing and vent repair', 'Shingle and tile replacement', 'Emergency tarping 24/7']],
  ['Metal Roofing', 'metal-fasten', 'Standing-seam and panel systems that last 50 years and shrug off hail.', ['Standing-seam and exposed fastener', 'Energy-efficient cool finishes', 'Quiet, fire-resistant, low maintenance', 'Long manufacturer warranties']],
  ['Tile Roofing', 'tile-crew', 'Clay and concrete tile installed, re-laid and repaired by specialists.', ['New tile installation', 'Re-lay and underlayment renewal', 'Broken tile and ridge repair', 'Stunning curb appeal']],
  ['Shingle Roofing', 'shingles-carry', 'Architectural shingles in every colour, with a full workmanship warranty.', ['Wide range of colours and styles', 'Impact-resistant options', 'Fast one to three day installs', 'Best value for most homes']],
  ['Inspections', 'aerial-home', 'Photo-documented inspections for buyers, sellers and insurance claims.', ['Free, no-pressure roof check', 'Drone and close-up photo report', 'Storm damage assessments', 'Clear written findings']],
];
?>

<section class="sec svc-intro">
  <div class="wrap sec__head sec__head--c">
    <span class="eyebrow" data-reveal><i></i>What we do</span>
    <h2 class="h2" data-reveal>Roofing done right, whatever your roof needs</h2>
    <p data-reveal>Pick a service below or call us for a free inspection. We will explain the options and give you one clear, fixed price.</p>
  </div>
</section>

<?php foreach ($svc as $i => [$t, $img, $d, $list]): ?>
<section class="svc <?= $i % 2 ? 'svc--flip' : '' ?>" id="<?= strtolower(str_replace(' ', '-', $t)) ?>">
  <div class="wrap svc__grid">
    <div class="svc__media cut" data-reveal="<?= $i % 2 ? 'right' : 'left' ?>"><?php if (isset($slugOf[$t])): ?><a class="svc__imglink" href="<?= e(service_url($slugOf[$t])) ?>" aria-label="<?= e($t) ?> details"></a><?php endif; ?><img src="assets/img/<?= $img ?>.jpg" alt="<?= e($t) ?>" loading="lazy"><span class="svc__n"><?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></span></div>
    <div class="svc__copy">
      <span class="eyebrow" data-reveal><i></i>Service <?= $i + 1 ?></span>
      <h2 class="h2" data-reveal><?= e($t) ?></h2>
      <p data-reveal><?= e($d) ?></p>
      <ul class="ticks" data-reveal><?php foreach ($list as $li): ?><li><?= e($li) ?></li><?php endforeach; ?></ul>
      <div class="svc__btns" data-reveal>
        <a class="btn" href="contact.php" data-magnet><span>Get a <?= e($t) ?> Quote</span></a>
        <?php if (isset($slugOf[$t])): ?><a class="svc__more" href="<?= e(service_url($slugOf[$t])) ?>">View <?= e($t) ?> details <i class="ic ic-arrow"></i></a><?php endif; ?>
      </div>
    </div>
  </div>
</section>
<?php endforeach; ?>

<?php $more = array_filter(services(), fn($r) => !in_array($r['slug'], $slugOf, true)); if ($more): ?>
<section class="sec svc-more">
  <div class="wrap">
    <div class="sec__head sec__head--c"><span class="eyebrow" data-reveal><i></i>More ways we help</span><h2 class="h2" data-reveal>Specialist help when you need it most</h2></div>
    <div class="cards3">
      <?php foreach ($more as $r): ?>
      <a class="ci" href="<?= e(service_url($r['slug'])) ?>" data-reveal><i class="ic ic-<?= e($r['icon']) ?>"></i><h3><?= e($r['name']) ?></h3><p><?= e($r['tagline']) ?></p><span class="ci__more">Learn more <i class="ic ic-arrow"></i></span></a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="sec svc-why">
  <div class="wrap">
    <div class="sec__head sec__head--c"><span class="eyebrow" data-reveal><i></i>Every job includes</span><h2 class="h2" data-reveal>The same care on every roof</h2></div>
    <div class="incl">
      <div class="incl__i cut" data-reveal><i class="ic ic-shield"></i><h4>Licensed &amp; insured</h4><p>Full protection for your home.</p></div>
      <div class="incl__i cut" data-reveal><i class="ic ic-tag"></i><h4>Fixed written quote</h4><p>No hidden extras, ever.</p></div>
      <div class="incl__i cut" data-reveal><i class="ic ic-award"></i><h4>Workmanship warranty</h4><p>Backed in writing.</p></div>
      <div class="incl__i cut" data-reveal><i class="ic ic-clock"></i><h4>Tidy, on-time crews</h4><p>Clean site, every day.</p></div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/partials/cta.php'; include __DIR__ . '/partials/footer.php'; ?>
