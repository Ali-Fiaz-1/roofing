<?php
// Served as /sitemap.xml (see .htaccess). Built from data/services.php, so new services appear automatically.
require __DIR__ . '/config.php';
header('Content-Type: application/xml; charset=utf-8');
$base = site_base();
$urls = [['', '1.0'], ['about.php', '0.6'], ['services.php', '0.9'], ['contact.php', '0.8']];
foreach (services() as $s) $urls[] = [service_url($s['slug']), '0.8'];
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($urls as [$path, $prio]): ?>
  <url><loc><?= htmlspecialchars($base . '/' . $path, ENT_XML1) ?></loc><priority><?= $prio ?></priority></url>
<?php endforeach; ?>
</urlset>
