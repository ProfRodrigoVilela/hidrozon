<?php
require __DIR__ . '/inc/config.php';
header('Content-Type: application/xml; charset=UTF-8');
$urls = array_merge(['/', '/produtos-e-servicos', '/quem-somos', '/guia-prateleiras-maturacao-queijo', '/contato'], array_map('url_produto', array_keys($produtos)));
echo '<?xml version="1.0" encoding="UTF-8"?>', "\n", '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', "\n";
foreach ($urls as $u) echo '  <url><loc>', SITE_URL, $u, "</loc></url>\n";
echo '</urlset>', "\n";
