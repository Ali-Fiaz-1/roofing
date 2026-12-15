<?php
/*
 * The ONE service page template. Reads ?slug= (or /services/<slug> via .htaccess), loads data/services.php
 * and renders the page. Unknown slugs return a real 404 page. Nothing service-specific lives in this file.
 */
require __DIR__ . '/config.php';

$slug = strtolower(trim((string)($_GET['slug'] ?? '')));
$all  = services();
$s    = preg_match('/^[a-z0-9-]+$/', $slug) ? ($all[$slug] ?? null) : null;

// 301 the query-string URL to the clean one (the Apache rule does this too; this covers other servers).
if ($s && str_contains($_SERVER['REQUEST_URI'] ?? '', 'service.php')) {
    header('Location: ' . site_base() . '/' . service_url($slug), true, 301);
    exit;
}

$root = '../';          // pages live at /services/<slug>, one level below the site root
$page = 'services';

/* ---------------------------------------------------------------- 404 */
if (!$s) {
    http_response_code(404);
    $title = 'Page not found'; $metaDesc = 'That service page does not exist. Browse all Apex Ridge Roofing services.';
    $extraCss = ['assets/css/services.css?v=1'];
    include __DIR__ . '/partials/header.php';
    ?>
<section class="sec nf">
  <div class="wrap sec__head sec__head--c">
    <span class="eyebrow"><i></i>Error 404</span>
    <h1 class="h2">We could not find that service</h1>
    <p>The page you wanted does not exist or has moved. Pick one of our services below, or call us and we will point you in the right direction.</p>
    <p><a class="btn" href="<?= $root ?>services.php"><span>See all services</span></a></p>
  </div>
  <div class="wrap cards4 nf__list">
    <?php foreach ($all as $r): ?>
    <a class="ci" href="<?= $root . e(service_url($r['slug'])) ?>"><i class="ic ic-<?= e($r['icon']) ?>"></i><h4><?= e($r['name']) ?></h4><p><?= e($r['tagline']) ?></p></a>
    <?php endforeach; ?>
  </div>
</section>
<?php
    include __DIR__ . '/partials/footer.php';
    exit;
}

/* ---------------------------------------------------------------- derive page data */
$base      = site_base();
$canonical = $base . '/' . service_url($s['slug']);
$hero      = svc_img($s['slug'], 'hero', 1600, 900);
$before    = svc_img($s['slug'], 'before');
$after     = svc_img($s['slug'], 'after');
$tel       = SITE['tel'];
$title     = $s['name'];
$fullTitle = $s['meta_title'];
$metaDesc  = $s['meta_desc'];
$extraCss  = ['assets/css/services.css?v=1'];
$extraJs   = ['assets/js/service.js?v=1'];
$labels    = $s['options_labels'] ?? ['Lifespan', 'Durability', 'Budget friendly'];

// reviews: ones tagged for this service first, then the rest so the carousel is never thin
$allReviews = require __DIR__ . '/data/reviews.php';
$tags = $s['review_tags'] ?? [];
$matched = array_values(array_filter($allReviews, fn($r) => array_intersect($tags, $r['tags'])));
$others  = array_values(array_filter($allReviews, fn($r) => !array_intersect($tags, $r['tags'])));
$reviews = array_merge($matched, $others);

// JSON-LD
$provider = ['@type' => 'RoofingContractor', 'name' => SITE['name'], 'url' => $base . '/', 'telephone' => SITE['tel'], 'email' => SITE['email'],
    'address' => ['@type' => 'PostalAddress', 'streetAddress' => SITE['address']], 'openingHours' => 'Mo-Sa 07:00-19:00',
    'aggregateRating' => ['@type' => 'AggregateRating', 'ratingValue' => SITE['rating'], 'reviewCount' => SITE['reviews']]];
$ld = [
  ['@context' => 'https://schema.org', '@type' => 'Service', 'name' => $s['name'], 'serviceType' => $s['name'], 'description' => $s['meta_desc'], 'url' => $canonical, 'provider' => $provider,
   'image' => $hero[3] ? $base . '/' . $hero[0] : null],
  ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_map(fn($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]], $s['faqs'])],
  ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => [
    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $base . '/'],
    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Services', 'item' => $base . '/services.php'],
    ['@type' => 'ListItem', 'position' => 3, 'name' => $s['name'], 'item' => $canonical]]],
];
$ldJson = '';
foreach ($ld as $block) {
    $block = array_filter($block, fn($v) => $v !== null);
    $ldJson .= '<script type="application/ld+json">' . json_encode($block, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . "</script>\n";
}
$headExtra = '<link rel="canonical" href="' . e($canonical) . '">' . "\n"
  . '<meta property="og:type" content="website"><meta property="og:site_name" content="' . e(SITE['name']) . '">' . "\n"
  . '<meta property="og:title" content="' . e($fullTitle) . '"><meta property="og:description" content="' . e($metaDesc) . '">' . "\n"
  . '<meta property="og:url" content="' . e($canonical) . '">' . ($hero[3] ? "\n" . '<meta property="og:image" content="' . e($base . '/' . $hero[0]) . '">' : '') . "\n"
  . '<meta name="twitter:card" content="summary_large_image">' . "\n"
  . ($hero[3] ? '<link rel="preload" as="image" href="' . e($root . $hero[0]) . '" fetchpriority="high">' . "\n" : '')
  . $ldJson;

$est = $s['estimator'];
$nav = [['overview', 'Overview'], ['included', 'What\'s Included'], ['options', 'Options'], ['process', 'Process'], ['gallery', 'Gallery'], ['faq', 'FAQ'], ['quote', 'Quote']];
$times = ['Morning (7–11 AM)', 'Midday (11 AM–3 PM)', 'Afternoon (3–7 PM)', 'As soon as possible'];

include __DIR__ . '/partials/header.php';

/* A quote form, used in the hero and in the final CTA. $fid keeps ids unique. */
function quote_form(string $fid, array $s, array $times, string $root, string $submit = 'Get Free Quote'): void { ?>
  <form class="cform cut glass js-form sform" action="<?= $root ?>api/contact.php" method="post" novalidate data-svc-form>
    <input class="hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
    <input type="hidden" name="service" value="<?= e($s['name']) ?>">
    <input type="hidden" name="estimate" value="" data-est-field>
    <div class="row2">
      <label for="<?= $fid ?>-n"><span>Full name</span><input id="<?= $fid ?>-n" name="name" required autocomplete="name"></label>
      <label for="<?= $fid ?>-p"><span>Phone</span><input id="<?= $fid ?>-p" name="phone" type="tel" required autocomplete="tel" inputmode="tel"></label>
    </div>
    <div class="row2">
      <label for="<?= $fid ?>-z"><span>ZIP code</span><input id="<?= $fid ?>-z" name="zip" inputmode="numeric" maxlength="5" pattern="[0-9]{5}" autocomplete="postal-code" placeholder="e.g. 75001"></label>
      <label for="<?= $fid ?>-t"><span>Preferred time</span>
        <select id="<?= $fid ?>-t" name="time"><?php foreach ($times as $t): ?><option><?= e($t) ?></option><?php endforeach; ?></select>
      </label>
    </div>
    <p class="sform__est" data-est-note hidden></p>
    <button class="btn btn--full" type="submit" data-track="quote_submit" data-track-label="<?= e($s['slug']) ?>-<?= $fid ?>"><span><?= e($submit) ?></span></button>
    <p class="form__msg" role="status"></p>
  </form>
<?php }
?>

<!-- 2 · HERO (1 · breadcrumb sits inside it) -->
<section class="phero shero">
  <div class="phero__bg" data-parallax="0.12"><img src="<?= e($root . $hero[0]) ?>" width="<?= $hero[1] ?>" height="<?= $hero[2] ?>" alt="<?= e($s['hero']['alt']) ?>" fetchpriority="high"></div>
  <div class="phero__shade"></div>
  <div class="wrap shero__grid">
    <div class="phero__in shero__copy">
      <nav class="crumbs" aria-label="Breadcrumb" data-hero="up">
        <ol class="crumbs__list">
          <li><a href="<?= home_url($root) ?>">Home</a></li><li aria-hidden="true"><i>›</i></li>
          <li><a href="<?= $root ?>services.php">Services</a></li><li aria-hidden="true"><i>›</i></li>
          <li><span aria-current="page"><?= e($s['name']) ?></span></li>
        </ol>
      </nav>
      <h1 class="phero__title shero__title"><span class="line"><span data-hero="line"><?= e($s['hero']['headline']) ?></span></span></h1>
      <p class="phero__lead" data-hero="up"><?= e($s['hero']['sub']) ?></p>
      <div class="shero__badge" data-hero="up">
        <span class="stars" aria-hidden="true">★★★★★</span>
        <span><b><?= e(SITE['rating']) ?></b> from <?= e(SITE['reviews']) ?> Google reviews · <?= e(SITE['license']) ?></span>
      </div>
      <div class="shero__btns" data-hero="up">
        <a class="btn" href="#quote" data-track="quote_click" data-track-label="<?= e($s['slug']) ?>-hero"><span>Get Free Quote</span></a>
        <a class="btn btn--ghost" href="tel:<?= e($tel) ?>" data-track="call_click" data-track-label="<?= e($s['slug']) ?>-hero"><span><i class="ic ic-phone"></i>Call Now</span></a>
      </div>
    </div>
    <div class="shero__form" data-hero="card" id="heroquote">
      <h2 class="shero__fh">Free <?= e($s['name']) ?> quote</h2>
      <?php quote_form('hq', $s, $times, $root); ?>
    </div>
  </div>
</section>

<?php if (!empty($s['emergency'])): ?>
<!-- Storm-emergency strip -->
<div class="estrip" role="region" aria-label="Emergency roofing help">
  <div class="wrap estrip__in">
    <span class="estrip__dot" aria-hidden="true"></span>
    <b>24/7 Emergency</b><span class="estrip__t">Water coming in? We tarp storm damage day and night.</span>
    <a class="btn btn--light btn--sm" href="tel:<?= e($tel) ?>" data-track="call_click" data-track-label="<?= e($s['slug']) ?>-emergency-strip"><span><i class="ic ic-phone"></i>Call Now · <?= e(SITE['phone']) ?></span></a>
  </div>
</div>
<?php endif; ?>

<!-- 3 · STICKY IN-PAGE NAV -->
<nav class="snav" id="snav" aria-label="On this page">
  <div class="wrap snav__in">
    <ul>
      <?php foreach ($nav as [$id, $label]): ?><li><a href="#<?= $id ?>" data-spy="<?= $id ?>"><?= e($label) ?></a></li><?php endforeach; ?>
    </ul>
    <button class="snav__print" type="button" data-print data-track="print_summary" data-track-label="<?= e($s['slug']) ?>"><i class="ic ic-print"></i><span>Save summary</span></button>
  </div>
</nav>

<!-- 4 · OVERVIEW -->
<section class="sec sov" id="overview" data-section>
  <div class="wrap sov__grid">
    <div class="sov__copy">
      <span class="eyebrow" data-reveal><i></i>Overview</span>
      <h2 class="h2" data-reveal><?= e($s['name']) ?>, explained simply</h2>
      <p data-reveal><?= e($s['intro']) ?></p>
      <h3 class="sub" data-reveal>Best for</h3>
      <ul class="ticks ticks--2" data-reveal><?php foreach ($s['best_for'] as $b): ?><li><?= e($b) ?></li><?php endforeach; ?></ul>
    </div>
    <div class="sstats">
      <?php foreach ($s['stats'] as [$v, $l]): ?>
      <div class="sstat cut" data-reveal><b><?= e($v) ?></b><span><?= e($l) ?></span></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 5 · WHAT'S INCLUDED -->
<section class="sec sinc" id="included" data-section>
  <div class="wrap">
    <div class="sec__head">
      <span class="eyebrow" data-reveal><i></i>What's included</span>
      <h2 class="h2" data-reveal>Everything that comes with your <?= e(strtolower($s['name'])) ?></h2>
    </div>
    <ul class="icl">
      <?php foreach ($s['included'] as $it): ?>
      <li class="icl__i cut" data-reveal><i class="ic ic-check"></i><span><?= e($it) ?></span></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<!-- 6 · OPTIONS (tabs) -->
<section class="sec materials sopt" id="options" data-section>
  <div class="wrap">
    <div class="sec__head">
      <span class="eyebrow" data-reveal><i></i>Options &amp; pricing</span>
      <h2 class="h2" data-reveal><?= e($s['options_title']) ?></h2>
    </div>
    <div class="mat" data-reveal data-tabs>
      <div class="mat__tabs" role="tablist" aria-label="<?= e($s['options_title']) ?>">
        <?php foreach ($s['options'] as $i => $o): ?>
        <button type="button" role="tab" id="tab-<?= $i ?>" aria-controls="panel-<?= $i ?>" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>" tabindex="<?= $i === 0 ? '0' : '-1' ?>" class="<?= $i === 0 ? 'on' : '' ?>"><?= e($o['name']) ?></button>
        <?php endforeach; ?>
      </div>
      <div class="mat__body sopt__body">
        <div class="sopt__panels">
          <?php foreach ($s['options'] as $i => $o): ?>
          <div class="mat__info sopt__panel" role="tabpanel" id="panel-<?= $i ?>" aria-labelledby="tab-<?= $i ?>" tabindex="0"<?= $i === 0 ? '' : ' hidden' ?>>
            <h3><?= e($o['name']) ?></h3>
            <p><?= e($o['text']) ?></p>
            <div class="bars">
              <?php foreach (['life', 'dur', 'budget'] as $bi => $k): ?>
              <div><span><?= e($labels[$bi]) ?></span><i><b style="--v:<?= (int)$o[$k][1] ?>%"></b></i><em><?= e($o[$k][0]) ?></em></div>
              <?php endforeach; ?>
            </div>
            <a class="btn" href="#estimator" data-track="estimate_click" data-track-label="<?= e($s['slug']) ?>-<?= e($o['name']) ?>"><span>Estimate This</span></a>
          </div>
          <?php endforeach; ?>
        </div>
        <aside class="sprice cut">
          <small>Typical price</small>
          <b><?= e($s['price']['range']) ?></b>
          <small>Typical timeline</small>
          <p><?= e($s['price']['timeline']) ?></p>
          <em><?= e($s['price']['note']) ?></em>
        </aside>
      </div>
    </div>
  </div>
</section>

<!-- 7 · BEFORE / AFTER -->
<section class="sec sba" id="beforeafter">
  <div class="wrap">
    <div class="sec__head sec__head--c">
      <span class="eyebrow" data-reveal><i></i>Before &amp; after</span>
      <h2 class="h2" data-reveal>See the difference</h2>
      <p data-reveal>Drag the handle, or use the left and right arrow keys, to compare.</p>
    </div>
    <figure class="ba cut" data-reveal data-ba style="--pos:50%">
      <img class="ba__img" src="<?= e($root . $after[0]) ?>" width="<?= $after[1] ?>" height="<?= $after[2] ?>" alt="<?= e($s['before_after']['after_alt']) ?>" loading="lazy">
      <div class="ba__top"><img class="ba__img" src="<?= e($root . $before[0]) ?>" width="<?= $before[1] ?>" height="<?= $before[2] ?>" alt="<?= e($s['before_after']['before_alt']) ?>" loading="lazy"></div>
      <span class="ba__tag ba__tag--l" aria-hidden="true">Before</span><span class="ba__tag ba__tag--r" aria-hidden="true">After</span>
      <div class="ba__handle" role="slider" tabindex="0" aria-label="Before and after comparison" aria-valuemin="0" aria-valuemax="100" aria-valuenow="50" aria-valuetext="50% before"><i></i></div>
      <figcaption><?= e($s['before_after']['caption']) ?></figcaption>
    </figure>
  </div>
</section>

<?php if (!empty($s['quiz'])): $q = $s['quiz']; ?>
<!-- "Is it time?" quiz -->
<section class="sec squiz" id="quiz">
  <div class="wrap squiz__grid">
    <div>
      <span class="eyebrow" data-reveal><i></i>Quick check</span>
      <h2 class="h2" data-reveal><?= e($q['title']) ?></h2>
      <p data-reveal><?= e($q['text']) ?></p>
    </div>
    <div class="quiz cut" data-reveal data-quiz data-config="<?= e(json_encode(['items' => $q['items'], 'results' => $q['results']], JSON_UNESCAPED_UNICODE)) ?>">
      <fieldset>
        <legend class="sr">Tick everything that applies</legend>
        <?php foreach ($q['items'] as $i => $it): ?>
        <label class="quiz__i"><input type="checkbox" value="<?= $i ?>"><span><?= e($it[0]) ?></span></label>
        <?php endforeach; ?>
      </fieldset>
      <button class="btn" type="button" data-quiz-go><span>See my result</span></button>
      <div class="quiz__out" data-quiz-out role="status" aria-live="polite" hidden>
        <b data-quiz-h></b><p data-quiz-p></p>
        <a class="btn" href="#quote" data-quiz-cta data-track="quote_click" data-track-label="<?= e($s['slug']) ?>-quiz"><span></span></a>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- 8 · ESTIMATOR -->
<section class="sec est sest" id="estimator">
  <div class="wrap est__grid">
    <div>
      <span class="eyebrow" data-reveal><i></i>Instant ballpark</span>
      <h2 class="h2" data-reveal><?= e($est['title']) ?></h2>
      <p data-reveal><?= e($est['text']) ?></p>
    </div>
    <div class="est__card cut glass" data-reveal data-est data-config="<?= e(json_encode($est, JSON_UNESCAPED_UNICODE)) ?>">
      <?php if ($est['mode'] === 'sqft'): $z = $est['size']; ?>
      <label class="est__row" for="esz"><span><?= e($z['label']) ?> <b data-sz-out><?= number_format($z['value']) ?></b> <?= e($z['unit']) ?></span>
        <input id="esz" type="range" min="<?= $z['min'] ?>" max="<?= $z['max'] ?>" step="<?= $z['step'] ?>" value="<?= $z['value'] ?>"></label>
      <?php endif; ?>
      <div class="est__row"><span id="eo-l"><?= e($est['options_label']) ?></span>
        <div class="seg" role="radiogroup" aria-labelledby="eo-l" data-opts>
          <?php foreach ($est['options'] as $i => $o): ?><button type="button" role="radio" aria-checked="<?= $i === 0 ? 'true' : 'false' ?>" class="<?= $i === 0 ? 'on' : '' ?>" data-i="<?= $i ?>"><?= e($o[0]) ?></button><?php endforeach; ?>
        </div>
      </div>
      <div class="est__row"><span id="em-l"><?= e($est['mods_label']) ?></span>
        <div class="seg" role="radiogroup" aria-labelledby="em-l" data-mods>
          <?php foreach ($est['mods'] as $i => $m): ?><button type="button" role="radio" aria-checked="<?= $i === 0 ? 'true' : 'false' ?>" class="<?= $i === 0 ? 'on' : '' ?>" data-i="<?= $i ?>"><?= e($m[0]) ?></button><?php endforeach; ?>
        </div>
      </div>
      <div class="est__out"><small>Ballpark estimate (typical)</small><b data-out aria-live="polite">$0</b><em><?= e($est['note']) ?> This is a rough guide only. Your final price is confirmed in a free written quote.</em></div>
      <a class="btn btn--full" href="#quote" data-est-go data-track="estimate_to_quote" data-track-label="<?= e($s['slug']) ?>"><span>Lock In This Ballpark</span></a>
    </div>
  </div>
</section>

<!-- 9 · PROCESS -->
<section class="sec process sproc" id="process" data-section>
  <div class="wrap">
    <div class="sec__head sec__head--c">
      <span class="eyebrow" data-reveal><i></i>Our process</span>
      <h2 class="h2" data-reveal><?= e($s['process_title']) ?></h2>
    </div>
    <ol class="stl" data-stl>
      <?php foreach ($s['process'] as $i => [$t, $d]): ?>
      <li class="stl__i">
        <b><?= $i + 1 ?></b>
        <div class="stl__c"><h3><?= e($t) ?></h3><p><?= e($d) ?></p></div>
      </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<!-- 10 · GALLERY + LIGHTBOX -->
<section class="sec projects sgal" id="gallery" data-section>
  <div class="wrap">
    <div class="sec__head">
      <span class="eyebrow" data-reveal><i></i>Project gallery</span>
      <h2 class="h2" data-reveal>Recent <?= e(strtolower($s['name'])) ?> work</h2>
    </div>
    <div class="sg" data-gallery>
      <?php foreach ($s['gallery'] as $i => [$cap, $alt]): $g = svc_img($s['slug'], 'g' . ($i + 1)); ?>
      <figure class="sg__f cut" data-reveal>
        <button type="button" class="sg__b" data-full="<?= e($root . $g[0]) ?>" data-cap="<?= e($cap) ?>" aria-label="Open photo: <?= e($cap) ?>">
          <img src="<?= e($root . $g[0]) ?>" width="<?= $g[1] ?>" height="<?= $g[2] ?>" alt="<?= e($alt) ?>" loading="lazy">
        </button>
        <figcaption><?= e($cap) ?></figcaption>
      </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 11 · REVIEWS -->
<section class="sec reviews" id="reviews">
  <div class="wrap">
    <div class="sec__head">
      <span class="eyebrow" data-reveal><i></i>Google reviews</span>
      <h2 class="h2" data-reveal>What neighbours say</h2>
    </div>
    <div class="reviews__grid">
      <div class="gmb cut" data-reveal>
        <b class="gmb__score"><?= e(SITE['rating']) ?></b>
        <div class="stars" aria-hidden="true">★★★★★</div>
        <p>Based on <b><?= e(SITE['reviews']) ?></b> Google reviews</p>
        <a class="btn btn--sm" href="tel:<?= e($tel) ?>" data-track="call_click" data-track-label="<?= e($s['slug']) ?>-reviews"><span>Call us</span></a>
      </div>
      <div class="rv-wrap" data-reveal>
        <!-- SAMPLE reviews (data/reviews.php): replace with the client's real Google reviews before launch -->
        <div class="rv-track" id="rvTrack">
          <?php foreach ($reviews as $r): ?>
          <article class="rv cut glass"><div class="stars" aria-hidden="true">★★★★★</div><p>“<?= e($r['text']) ?>”</p>
            <footer><i><?= e($r['init']) ?></i><div><b><?= e($r['name']) ?></b><small><?= e($r['job']) ?></small></div></footer></article>
          <?php endforeach; ?>
        </div>
        <div class="rv-nav"><button id="rvPrev" aria-label="Previous review">←</button><button id="rvNext" aria-label="Next review">→</button></div>
      </div>
    </div>
  </div>
</section>

<!-- 12 · WARRANTY -->
<section class="sec svc-why swar">
  <div class="wrap">
    <div class="sec__head sec__head--c"><span class="eyebrow" data-reveal><i></i>Every job includes</span><h2 class="h2" data-reveal>The same care on every roof</h2></div>
    <div class="incl">
      <div class="incl__i cut" data-reveal><i class="ic ic-shield"></i><h3>Licensed &amp; insured</h3><p>Licensed, bonded and insured for full protection of your home.</p></div>
      <div class="incl__i cut" data-reveal><i class="ic ic-tag"></i><h3>Fixed written quote</h3><p>Free inspection and one clear price. No hidden extras.</p></div>
      <div class="incl__i cut" data-reveal><i class="ic ic-award"></i><h3>Workmanship warranty</h3><p><?= e($s['warranty']) ?></p></div>
      <div class="incl__i cut" data-reveal><i class="ic ic-clock"></i><h3>24/7 emergency line</h3><p>Call <?= e(SITE['phone']) ?> any time. Office hours: <?= e(explode(' · ', SITE['hours'])[0]) ?>.</p></div>
    </div>
  </div>
</section>

<!-- 13 · FAQ -->
<section class="sec faq" id="faq" data-section>
  <div class="wrap faq__grid">
    <div class="faq__intro">
      <span class="eyebrow" data-reveal><i></i>FAQ</span>
      <h2 class="h2" data-reveal><?= e($s['name']) ?> questions</h2>
      <p data-reveal>Cannot find your answer? Call us and talk to a real roofer.</p>
      <a class="btn" href="tel:<?= e($tel) ?>" data-reveal data-track="call_click" data-track-label="<?= e($s['slug']) ?>-faq"><span>Call <?= e(SITE['phone']) ?></span></a>
    </div>
    <div class="acc">
      <?php foreach ($s['faqs'] as $i => [$q2, $a]): ?>
      <div class="acc__item<?= $i === 0 ? ' open' : '' ?>" data-reveal>
        <h3 class="acc__h"><button class="acc__q" type="button" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>" aria-controls="fa-<?= $i ?>"><?= e($q2) ?><i></i></button></h3>
        <div class="acc__a" id="fa-<?= $i ?>"><p><?= e($a) ?></p></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 14 · ALSO CONSIDER -->
<section class="sec srel">
  <div class="wrap">
    <div class="sec__head sec__head--c"><span class="eyebrow" data-reveal><i></i>Also consider</span><h2 class="h2" data-reveal>Related services</h2></div>
    <div class="cards3">
      <?php foreach ($s['related'] as $rs): if (!isset($all[$rs])) continue; $r = $all[$rs]; ?>
      <a class="ci" href="<?= $root . e(service_url($r['slug'])) ?>" data-reveal data-track="related_click" data-track-label="<?= e($r['slug']) ?>">
        <i class="ic ic-<?= e($r['icon']) ?>"></i><h3><?= e($r['name']) ?></h3><p><?= e($r['tagline']) ?></p><span class="ci__more">Learn more <i class="ic ic-arrow"></i></span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 15 · FINAL CTA + QUOTE -->
<section class="fcta sfcta" id="quote" data-section>
  <div class="fcta__bg" data-parallax="0.15"><img src="<?= $root ?>assets/img/tile-pattern.jpg" alt="" width="1200" height="800" loading="lazy"></div>
  <div class="wrap sfcta__grid">
    <div class="sfcta__copy">
      <h2 class="h2"><?= e($s['cta']['headline']) ?></h2>
      <p><?= e($s['cta']['text']) ?></p>
      <div class="fcta__btns">
        <a class="btn btn--light" href="tel:<?= e($tel) ?>" data-magnet data-track="call_click" data-track-label="<?= e($s['slug']) ?>-cta"><span><i class="ic ic-phone"></i><?= e(SITE['phone']) ?></span></a>
        <a class="btn btn--ghost" href="<?= $root ?>contact.php" data-magnet data-track="quote_click" data-track-label="<?= e($s['slug']) ?>-cta-contact"><span><?= e($s['cta']['button']) ?></span></a>
      </div>
    </div>
    <div class="sfcta__form"><?php quote_form('fq', $s, $times, $root, 'Request My Free Quote'); ?></div>
  </div>
</section>

<?php /* print-only summary header, hidden on screen */ ?>
<div class="print-only" aria-hidden="true"><strong><?= e(SITE['name']) ?></strong> · <?= e(SITE['phone']) ?> · <?= e(SITE['email']) ?> · <?= e($canonical) ?></div>

<?php include __DIR__ . '/partials/footer.php'; ?>
