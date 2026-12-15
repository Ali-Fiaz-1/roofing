<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php $root = $root ?? ''; ?>
<title><?= isset($fullTitle) ? e($fullTitle) : (isset($title) ? e($title) . ' | ' : '') . e(SITE['name']) . (isset($title) ? '' : ' | Roof Repair, Replacement &amp; Installation') ?></title>
<meta name="description" content="<?= e($metaDesc ?? (SITE['name'] . ': expert roof replacement, repair, metal and tile roofing. Free inspections, honest quotes, workmanship warranty.')) ?>">
<meta name="robots" content="noindex, nofollow">
<?= $headExtra ?? '' ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= $root ?>assets/css/style.css?v=18">
<?php foreach (($extraCss ?? []) as $c): ?><link rel="stylesheet" href="<?= $root . e($c) ?>">
<?php endforeach; ?>
</head>
<body>
<div class="loader" id="loader" aria-hidden="true">
  <div class="loader__glass">
    <svg class="loader__mark" viewBox="0 0 40 40"><path class="r1" d="M3 21 20 5l17 16"/><path class="r2" d="M8 19v16h24V19"/><path class="r3" d="M15 35V25h10v10"/></svg>
    <b class="loader__name"><?= e(SITE['short']) ?></b>
    <small class="loader__sub">ROOFING</small>
    <div class="loader__meta"><i class="loader__bar"><span id="ldBar"></span></i><em><span id="ldPct">0</span>%</em></div>
    <small class="loader__tag"><?= e(SITE['tagline']) ?></small>
  </div>
</div>
<script>
/* real loading progress: HTML parsed 35% + fonts 15% + above-the-fold images 35% + window load 15% */
(()=>{const bar=document.getElementById('ldBar'),pct=document.getElementById('ldPct'),L=document.getElementById('loader');if(!bar||!L)return;
let fonts=!document.fonts,shown=0;if(document.fonts)document.fonts.ready.then(()=>fonts=true);
(function step(){
  const imgs=[...document.images].filter(i=>i.loading!=='lazy'),ic=imgs.length?imgs.filter(i=>i.complete).length/imgs.length:1;
  const t=(document.readyState!=='loading'?35:8)+(fonts?15:0)+ic*(document.readyState==='loading'?0:35)+(document.readyState==='complete'?15:0);
  shown+=Math.max((t-shown)*.2,t>shown?.4:0);if(shown>t)shown=t;
  const v=Math.min(100,Math.round(shown));bar.style.transform='scaleX('+(v/100)+')';pct.textContent=v;
  if(v<100&&!L.classList.contains('done'))requestAnimationFrame(step);
  else if(document.readyState==='complete'){bar.style.transform='scaleX(1)';pct.textContent=100;}
})();})();
</script>

<div class="progress" id="progress"></div>

<div class="topbar">
  <div class="wrap topbar__in">
    <span class="topbar__item"><i class="ic ic-shield"></i><?= e(SITE['license']) ?></span>
    <span class="topbar__item topbar__hide"><i class="ic ic-clock"></i><?= e(SITE['hours']) ?></span>
    <a class="topbar__item topbar__phone" href="tel:<?= e(SITE['tel']) ?>"><i class="ic ic-phone"></i><?= e(SITE['phone']) ?></a>
  </div>
</div>

<header class="header" id="header">
  <div class="wrap header__in">
    <a class="brand" href="<?= home_url($root) ?>" aria-label="<?= e(SITE['name']) ?> home">
      <svg class="brand__mark" viewBox="0 0 40 40" aria-hidden="true"><path d="M2 21 20 5l18 16h-6v14H8V21z" fill="currentColor"/><path d="M14 35V24h12v11" fill="#0e1620"/></svg>
      <span class="brand__txt"><b><?= e(SITE['short']) ?></b><small>ROOFING</small></span>
    </a>
    <nav class="nav" id="nav" aria-label="Main">
      <?php foreach (NAV as [$l, $h, $k]): $href = e(root_href(nav_href($h, $page), $root)); $cur = $k !== '' && $k === $page; ?>
      <?php if ($k === 'services'): ?>
      <div class="nav__dd">
        <a href="<?= $href ?>"<?= $cur ? ' class="active" aria-current="page"' : '' ?> aria-haspopup="true"><?= e($l) ?><i class="nav__caret" aria-hidden="true"></i></a>
        <div class="nav__sub">
          <?php foreach (services() as $sv): ?><a href="<?= $root . e(service_url($sv['slug'])) ?>"><?= e($sv['name']) ?></a>
          <?php endforeach; ?><a class="nav__all" href="<?= $root ?>services.php">All services</a>
        </div>
      </div>
      <?php else: ?>
      <a href="<?= $href ?>"<?= $cur ? ' class="active" aria-current="page"' : '' ?>><?= e($l) ?></a>
      <?php endif; ?>
      <?php endforeach; ?>
    </nav>
    <div class="header__cta">
      <a class="btn btn--sm" href="<?= $page === 'contact' ? '#quote' : $root . 'contact.php' ?>"><span>Free Quote</span></a>
      <button class="burger" id="burger" aria-label="Menu" aria-expanded="false"><i></i><i></i><i></i></button>
    </div>
  </div>
</header>

<div class="mmenu" id="mmenu">
  <nav>
    <?php foreach (NAV as [$l, $h, $k]): ?>
    <a href="<?= e(root_href(nav_href($h, $page), $root)) ?>"><?= e($l) ?></a>
    <?php if ($k === 'services'): ?><div class="mmenu__sub"><?php foreach (services() as $sv): ?><a href="<?= $root . e(service_url($sv['slug'])) ?>"><?= e($sv['name']) ?></a><?php endforeach; ?></div><?php endif; ?>
    <?php endforeach; ?>
  </nav>
  <a class="btn" href="tel:<?= e(SITE['tel']) ?>"><span>Call <?= e(SITE['phone']) ?></span></a>
</div>
<main id="top">
