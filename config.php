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
    ['Home', 'index.php', 'home'],
    ['About', 'about.php', 'about'],
    ['Services', 'services.php', 'services'],
    ['Projects', 'index.php#projects', ''],
    ['Reviews', 'index.php#reviews', ''],
    ['Contact', 'contact.php', 'contact'],
];
function nav_href(string $h, string $page): string {
    return ($page === 'home' && str_starts_with($h, 'index.php#')) ? substr($h, 9) : $h;
}
