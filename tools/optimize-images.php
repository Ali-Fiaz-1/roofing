<?php
/*
 * Turns raw photos into the optimized WebP files the service pages expect.
 *
 * 1. Drop originals in tools/incoming/<slug>/<slot>.jpg   (slot = hero, before, after, g1, g2, g3, g4 ...)
 *      e.g. tools/incoming/roof-repair/hero.jpg
 * 2. Run:   php tools/optimize-images.php
 * 3. Output: assets/img/services/<slug>/<slot>.webp  (hero max 1600px wide, others max 1200px, aims for < 200 KB)
 * 4. Add a line for each photo to assets/img/services/credits.txt (photographer + source URL).
 */
chdir(dirname(__DIR__));
$in = 'tools/incoming'; $out = 'assets/img/services';
if (!function_exists('imagewebp')) exit("PHP GD with WebP support is required.\n");
$n = 0;
foreach (glob("$in/*/*.{jpg,jpeg,png,webp}", GLOB_BRACE) as $f) {
    $slug = basename(dirname($f)); $slot = pathinfo($f, PATHINFO_FILENAME);
    $max = $slot === 'hero' ? 1600 : 1200;
    $im = match (strtolower(pathinfo($f, PATHINFO_EXTENSION))) { 'png' => imagecreatefrompng($f), 'webp' => imagecreatefromwebp($f), default => imagecreatefromjpeg($f) };
    if (!$im) { echo "skip $f\n"; continue; }
    if (imagesx($im) > $max) $im = imagescale($im, $max, -1, IMG_BICUBIC);
    @mkdir("$out/$slug", 0755, true);
    $dest = "$out/$slug/$slot.webp";
    foreach ([82, 76, 70, 64, 58] as $q) { imagewebp($im, $dest, $q); clearstatcache(); if (filesize($dest) < 200 * 1024) break; }
    printf("%-48s %4dx%-4d %4d KB (q%d)\n", $dest, imagesx($im), imagesy($im), filesize($dest) / 1024, $q);
    $n++;
}
echo $n ? "Done: $n image(s).\n" : "Nothing in $in/<slug>/<slot>.jpg yet.\n";
