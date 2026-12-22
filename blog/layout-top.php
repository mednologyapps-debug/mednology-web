<?php if (!isset($title)) { http_response_code(404); exit; } ?>
<!doctype html>
<html lang="es-PE">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="theme-color" content="#04060b">
  <title><?= esc($title) ?></title>
  <meta name="description" content="<?= esc($description) ?>">
  <link rel="canonical" href="<?= esc($canonical) ?>">
  <meta property="og:title" content="<?= esc($title) ?>">
  <meta property="og:description" content="<?= esc($description) ?>">
  <meta property="og:url" content="<?= esc($canonical) ?>">
  <meta property="og:type" content="<?= $article ? 'article' : 'website' ?>">
  <?php if ($article): ?>
  <meta property="og:image" content="<?= esc(SITE_URL . $image) ?>">
  <?php endif ?>
  <?php if ($notFound): ?><meta name="robots" content="noindex"><?php endif ?>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&amp;family=Rajdhani:wght@500;600;700&amp;display=swap">
  <link rel="stylesheet" href="/site.css?v=servicios-1">
</head>
<body>
<header class="site-header"><a href="/" aria-label="Mednology Apps, inicio"><img src="/mednology-blanco.webp" width="502" height="88" alt="Mednology Apps"></a><nav class="site-nav" id="site-nav" aria-label="Navegación principal">
  <details class="services-menu">
    <summary>Servicios</summary>
    <div class="services-menu-panel">
      <a href="/servicios/agentes-ia/"><img src="/assets/servicios/agentes-ia.webp" alt="" width="512" height="512" loading="lazy" decoding="async"><span>Desarrollo de agentes IA</span></a>
      <a href="/servicios/aplicaciones-moviles/"><img src="/assets/servicios/aplicaciones-moviles.webp" alt="" width="512" height="512" loading="lazy" decoding="async"><span>Desarrollo de aplicaciones móviles</span></a>
      <a href="/servicios/desarrollo-web/"><img src="/assets/servicios/desarrollo-web.webp" alt="" width="512" height="512" loading="lazy" decoding="async"><span>Desarrollo de páginas web a medida</span></a>
      <a href="/servicios/automatizaciones-whatsapp/"><img src="/assets/servicios/automatizaciones-whatsapp.webp" alt="" width="512" height="512" loading="lazy" decoding="async"><span>Desarrollo de automatizaciones para WhatsApp</span></a>
      <a href="/servicios/ciberseguridad-pentesting/"><img src="/assets/servicios/ciberseguridad-pentesting.webp" alt="" width="512" height="512" loading="lazy" decoding="async"><span>Ciberseguridad</span></a>
    </div>
  </details>
  <a href="/#clientes">Clientes</a>
  <a href="/#portafolio">Portafolio</a>
  <a href="/blog/" aria-current="page">Blog</a>
</nav><a class="btn nav-quote" href="/#cotizar">Cotizar servicio<span class="corner top-left" aria-hidden="true"></span><span class="corner top-right" aria-hidden="true"></span><span class="corner bottom-left" aria-hidden="true"></span><span class="corner bottom-right" aria-hidden="true"></span></a><button class="menu-toggle" type="button" aria-label="Abrir menú" aria-expanded="false" aria-controls="site-nav"><span aria-hidden="true"></span></button></header>
