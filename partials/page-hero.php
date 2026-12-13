<?php /* expects: $title, $lead, $bg (image file in assets/img) */ ?>
<section class="phero">
  <div class="phero__bg" data-parallax="0.18"><img src="assets/img/<?= e($bg) ?>.jpg" alt="" fetchpriority="high"></div>
  <div class="phero__shade"></div>
  <div class="wrap phero__in">
    <nav class="crumbs" aria-label="Breadcrumb" data-hero="up"><a href="index.php">Home</a><i>/</i><span><?= e($title) ?></span></nav>
    <h1 class="phero__title"><span class="line"><span data-hero="line"><?= e($title) ?></span></span></h1>
    <p class="phero__lead" data-hero="up"><?= e($lead) ?></p>
  </div>
</section>
