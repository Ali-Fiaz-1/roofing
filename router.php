<?php
// Local dev only (php -S localhost:8010 router.php): mimics the Apache rewrites in .htaccess.
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (preg_match('#^/services/([a-z0-9-]+)/?$#', $path, $m)) { $_GET['slug'] = $m[1]; require __DIR__ . '/service.php'; return true; }
if ($path === '/sitemap.xml') { require __DIR__ . '/sitemap.php'; return true; }
return false; // serve everything else as-is
