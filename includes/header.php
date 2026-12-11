
<?php
require_once __DIR__ . '/config.php';

$pageTitle = $pageTitle ?? 'Home';
$activePage = $activePage ?? 'index.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="<?= htmlspecialchars($metaDescription ?? SITE_TAGLINE) ?>">

    <meta name="theme-color" content="#10213b">

    <title><?= htmlspecialchars($pageTitle) ?> | <?= SITE_NAME ?></title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="site-header">
    <div class="container nav-wrapper">

        <a class="brand" href="index.php">
            <span class="brand-mark">N</span>
            <span>Nexa<span class="brand-blue">Soft</span>
                <small>TECHNOLOGIES</small>
            </span>
        </a>

        <button class="menu-toggle"
                id="menuToggle"
                aria-label="Toggle navigation"
                aria-expanded="false">
            ☰
        </button>

        <nav class="navigation" id="navigation">
            <?php foreach ($navigation as $label => $url): ?>
                <a
                    href="<?= htmlspecialchars($url) ?>"
                    class="<?= $activePage === $url ? 'active' : '' ?>"
                >
                    <?= htmlspecialchars($label) ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <a href="contact.php" class="button button-small nav-cta">
            Let's Talk <span>↗</span>
        </a>

    </div>
</header>

<main>
