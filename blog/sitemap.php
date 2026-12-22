<?php
declare(strict_types=1);

require __DIR__ . '/publicaciones.php';
header('Content-Type: application/xml; charset=UTF-8');

echo '<?xml version="1.0" encoding="UTF-8"?>', "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach (publishedArticles() as $slug => $article): ?>
  <url><loc><?= esc(SITE_URL . articlePath($slug)) ?></loc><lastmod><?= esc($article['fecha']) ?></lastmod></url>
<?php endforeach ?>
</urlset>
