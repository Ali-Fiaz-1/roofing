<?php
// Site-wide settings. Change these per client; everything on the page reads from here.
const SITE = [
    'name'    => 'Apex Ridge Roofing',
    'short'   => 'Apex Ridge',
    'tagline' => 'Roofs built to outlast the storm',
    'phone'   => '(555) 014-2290',
    'tel'     => '+15550142290',
    'email'   => 'hello@apexridgeroofing.example',
    'address' => '1200 Summit Ave, Your City, ST 00000',
    'hours'   => 'Mon–Sat 7 AM – 7 PM · Emergency 24/7',
    'license' => 'Licensed · Bonded · Insured',
    'rating'  => '4.9',
    'reviews' => '312',
];

// MySQL (XAMPP defaults). The form still works without it: leads fall back to storage/leads.log.
const DB = ['host' => '127.0.0.1;port=3307', 'name' => 'roofing_site', 'user' => 'root', 'pass' => ''];

function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

// Main navigation: [label, href, page-key]. Anchors on the homepage stay in-page, elsewhere they point back to index.php.
const NAV = [
    ['Home', './', 'home'],
    ['About', 'about.php', 'about'],
    ['Services', 'services.php', 'services'],
    ['Projects', './#projects', ''],
    ['Reviews', './#reviews', ''],
    ['Contact', 'contact.php', 'contact'],
];
function nav_href(string $h, string $page): string {
    return ($page === 'home' && str_starts_with($h, './#')) ? substr($h, 2) : $h;
}

// Prefix a nav/link target with $root ('' on top-level pages, '../' on /services/<slug>). In-page anchors are left alone.
function root_href(string $h, string $root): string {
    if ($h === './') return home_url($root);
    if (str_starts_with($h, './#')) return home_url($root) . substr($h, 2);
    return ($h === '' || $h[0] === '#' || preg_match('#^(https?:|tel:|mailto:)#', $h)) ? $h : $root . $h;
}

// All services, keyed by slug. Content lives in data/services.php; add an entry there to add a page.
function services(): array {
    static $all = null;
    return $all ??= require __DIR__ . '/data/services.php';
}
// Clean URL (relative to the site root) for a service page.
function service_url(string $slug): string { return 'services/' . $slug; }

// Absolute site base URL (no trailing slash), derived from the request so it works on any host or subfolder.
function site_base(): string {
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
    $dir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
    return ($https ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . $dir;
}

// Service photo lookup: assets/img/services/<slug>/<name>.webp. Falls back to a clean placeholder if the file is missing.
// Returns [src (relative to site root), width, height, exists].
function svc_img(string $slug, string $name, int $w = 1200, int $h = 800): array {
    $rel = "assets/img/services/$slug/$name.webp";
    $abs = __DIR__ . '/' . $rel;
    if (is_file($abs) && ($d = @getimagesize($abs))) return [$rel, $d[0], $d[1], true];
    return ['assets/img/services/placeholder.svg', $w, $h, false];
}

// The site front link: a clean root URL instead of index.php ('./' from top-level pages, '../' from /services/<slug>).
function home_url(string $root = ''): string { return $root === '' ? './' : $root; }
