<?php
/**
 * <!doctype> … <body>. Reads $page:
 *   title        string   page title (site name is appended)
 *   description  string   meta description
 *   id           string   menu item to highlight (see NAV in config.php)
 *   css          string[] extra stylesheets from assets/css/
 *   image        string   share image (assets/img/ file)
 *   jsonld       array[]  extra schema.org nodes (breadcrumbs are added automatically)
 */

$page += ['title' => '', 'description' => '', 'id' => '', 'css' => [], 'js' => [], 'image' => null, 'jsonld' => [], 'breadcrumbs' => []];

// Every trail starts at Home (used by breadcrumbs.php and the JSON-LD below)
if ($page['breadcrumbs']) {
    array_unshift($page['breadcrumbs'], ['label' => t('nav.home'), 'url' => url()]);
}

$fullTitle = $page['title'] ? $page['title'] . ' | ' . SITE_NAME : SITE_NAME;
$canonical = SITE_URL . url($route);

// Structured data: page-provided nodes + BreadcrumbList
$graph = $page['jsonld'];
if (!empty($page['breadcrumbs'])) {
    $crumbItems = [];
    foreach ($page['breadcrumbs'] as $i => $crumb) {
        $item = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => strip_tags($crumb['label'])];
        if (!empty($crumb['url'])) {
            $item['item'] = SITE_URL . $crumb['url'];
        }
        $crumbItems[] = $item;
    }
    $graph[] = ['@type' => 'BreadcrumbList', 'itemListElement' => $crumbItems];
}
?>
<!doctype html>
<html lang="<?= h($lang) ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= h($fullTitle) ?></title>
<?php if ($page['description']): ?>
  <meta name="description" content="<?= h($page['description']) ?>">
<?php endif; ?>
  <meta name="theme-color" content="#12352a">
  <script>document.documentElement.classList.add("js")</script>

  <link rel="canonical" href="<?= h($canonical) ?>">
<?php if (count(LANGUAGES) > 1) foreach (LANGUAGES as $code): ?>
  <link rel="alternate" hreflang="<?= $code ?>" href="<?= h(SITE_URL . lang_url($code)) ?>">
<?php endforeach; ?>

  <meta property="og:type" content="website">
  <meta property="og:site_name" content="<?= h(SITE_NAME) ?>">
  <meta property="og:title" content="<?= h($fullTitle) ?>">
  <meta property="og:url" content="<?= h($canonical) ?>">
<?php if ($page['image']): ?>
  <meta property="og:image" content="<?= h(SITE_URL . BASE_URL . 'assets/img/' . $page['image']) ?>">
<?php endif; ?>

  <link rel="icon" type="image/png" href="<?= asset('img/logo.png') ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700&display=swap">

  <link rel="stylesheet" href="<?= asset('css/tokens.css') ?>">
  <link rel="stylesheet" href="<?= asset('css/base.css') ?>">
  <link rel="stylesheet" href="<?= asset('css/layout.css') ?>">
  <link rel="stylesheet" href="<?= asset('css/components.css') ?>">
<?php foreach ($page['css'] as $css): ?>
  <link rel="stylesheet" href="<?= asset('css/' . $css) ?>">
<?php endforeach; ?>

<?php if ($graph): ?>
  <script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
<?php endif; ?>
</head>
<body data-page="<?= h($page['id']) ?>">
