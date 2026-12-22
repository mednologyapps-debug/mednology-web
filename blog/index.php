<?php
declare(strict_types=1);

require __DIR__ . '/publicaciones.php';

$articles = publishedArticles();
$slug = $_GET['articulo'] ?? null;
$article = is_string($slug) ? ($articles[$slug] ?? null) : null;
$notFound = $slug !== null && $article === null;
$title = 'Blog de tecnología para empresas | Mednology Apps';
$description = 'Guías de Mednology Apps sobre agentes de IA, aplicaciones móviles, páginas web a medida, automatización de WhatsApp y ciberseguridad.';
$canonical = SITE_URL . '/blog/';

if ($article) {
    $title = $article['titulo'] . ' | Mednology Apps';
    $description = $article['resumen'];
    $image = articleImage($article);
    $canonical = SITE_URL . articlePath($slug);
    $servicePath = '/servicios/' . $article['servicio'] . '/';
    $serviceLabel = BLOG_SERVICES[$article['servicio']];
} elseif ($notFound) {
    http_response_code(404);
    $title = 'Artículo no encontrado | Mednology Apps';
    $description = 'Explora las guías del blog de Mednology Apps.';
}

require __DIR__ . '/layout-top.php';
?>
<main class="blog-main">
<?php if ($article): ?>
  <?php
  $schema = [
      '@context' => 'https://schema.org',
      '@type' => 'BlogPosting',
      'headline' => $article['titulo'],
      'description' => $description,
      'image' => SITE_URL . $image,
      'datePublished' => $article['fecha'],
      'mainEntityOfPage' => $canonical,
      'author' => ['@type' => 'Organization', 'name' => 'Mednology Apps', 'url' => SITE_URL . '/'],
  ];
  ?>
  <script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
  <article class="blog-article">
    <a class="back" href="/blog/">Volver al blog</a>
    <time class="blog-meta" datetime="<?= esc($article['fecha']) ?>"><?= esc(displayDate($article['fecha'])) ?></time>
    <h1><?= esc($article['titulo']) ?></h1>
    <p class="blog-lead"><?= esc($description) ?></p>
    <?php foreach ($article['secciones'] as $section): ?>
      <section>
        <h2><?= esc($section['titulo']) ?></h2>
        <?php foreach ($section['parrafos'] as $paragraph): ?>
          <p><?= esc($paragraph) ?></p>
        <?php endforeach ?>
      </section>
    <?php endforeach ?>
    <aside class="detail-cta" aria-label="Servicio relacionado">
      <p>¿Quieres aplicar esta guía en tu empresa?</p>
      <a class="btn" href="<?= esc($servicePath) ?>"><?= esc($serviceLabel) ?></a>
    </aside>
  </article>
<?php elseif ($notFound): ?>
  <h1>Artículo no encontrado</h1>
  <p class="blog-lead"><a href="/blog/">Ver todos los artículos</a></p>
<?php else: ?>
  <h1>Blog de Mednology<em>.</em></h1>
  <p class="blog-lead">Guías para elegir, desarrollar e implementar tecnología en tu empresa.</p>
  <?php if ($articles): ?>
    <div class="blog-grid">
      <?php foreach ($articles as $articleSlug => $item): ?>
        <article class="blog-card">
          <img src="<?= esc(articleImage($item)) ?>" alt="" width="512" height="512" loading="lazy" decoding="async">
          <time datetime="<?= esc($item['fecha']) ?>"><?= esc(displayDate($item['fecha'])) ?></time>
          <h2><a href="<?= esc(articlePath($articleSlug)) ?>"><?= esc($item['titulo']) ?></a></h2>
          <p><?= esc($item['resumen']) ?></p>
        </article>
      <?php endforeach ?>
    </div>
  <?php else: ?>
    <p class="blog-empty">Los primeros artículos están en preparación.</p>
  <?php endif ?>
<?php endif ?>
</main>
<?php require __DIR__ . '/layout-bottom.php'; ?>
