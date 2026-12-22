<?php
declare(strict_types=1);

const SITE_URL = 'https://mednologyapps.com';
const BLOG_SERVICES = [
    'agentes-ia' => 'Agentes de IA',
    'aplicaciones-moviles' => 'Aplicaciones móviles',
    'desarrollo-web' => 'Páginas web a medida',
    'automatizaciones-whatsapp' => 'Automatizaciones para WhatsApp',
    'ciberseguridad-pentesting' => 'Ciberseguridad',
];

function esc(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function articlePath(string $slug): string
{
    return '/blog/?articulo=' . rawurlencode($slug);
}

function articleImage(array $article): string
{
    return '/assets/servicios/' . $article['servicio'] . '.webp';
}

function displayDate(string $date): string
{
    $months = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio',
        'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
    [$year, $month, $day] = explode('-', $date);
    return (int) $day . ' de ' . $months[(int) $month - 1] . ' de ' . $year;
}

function publishedArticles(): array
{
    $today = (new DateTimeImmutable('today', new DateTimeZone('America/Lima')))->format('Y-m-d');
    $articles = [];

    foreach (glob(__DIR__ . '/contenido/*.json') ?: [] as $file) {
        $slug = pathinfo($file, PATHINFO_FILENAME);
        if (!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', $slug)) continue;

        $article = json_decode((string) file_get_contents($file), true);
        $date = $article['fecha'] ?? null;
        $service = $article['servicio'] ?? null;
        $sections = $article['secciones'] ?? null;

        if (!is_string($article['titulo'] ?? null) || trim($article['titulo']) === ''
            || !is_string($article['resumen'] ?? null) || trim($article['resumen']) === ''
            || !is_string($service) || !isset(BLOG_SERVICES[$service])
            || !is_string($date) || !preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/D', $date)
            || $date > $today || !is_array($sections) || !$sections) continue;

        [$year, $month, $day] = array_map('intval', explode('-', $date));
        if (!checkdate($month, $day, $year)) continue;

        foreach ($sections as $section) {
            if (!is_string($section['titulo'] ?? null)
                || !is_array($section['parrafos'] ?? null) || !$section['parrafos']) continue 2;
            foreach ($section['parrafos'] as $paragraph) {
                if (!is_string($paragraph) || trim($paragraph) === '') continue 3;
            }
        }
        $articles[$slug] = $article;
    }

    uasort($articles, static function (array $first, array $second): int {
        return strcmp($second['fecha'], $first['fecha']) ?: strcmp($first['titulo'], $second['titulo']);
    });
    return $articles;
}
