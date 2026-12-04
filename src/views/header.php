<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="<?= e($description) ?>">
        <meta name="theme-color" content="#101c2c">
        <link rel="icon" type="image/png" sizes="192x192" href="/favicon.png?v=<?= e($versionIcone) ?>">
        <title><?= e($titre) ?> · <?= e($nom) ?></title>
        <link rel="stylesheet" href="/style.css?v=<?= e($versionStyle) ?>">
        <script src="/app.js" defer></script>
    </head>
    <body>
        <a class="skip-link" href="#contenu">Aller au contenu</a>
        <header class="site-header">
            <div class="container header-inner">
                <a class="brand" href="/index.php" aria-label="Abdelaziz Smatti, accueil">
                    <span class="brand-mark">as<span>.</span></span>
                    <span class="brand-name">Abdelaziz Smatti<span>PORTFOLIO / G4 LYON</span></span>
                </a>
                <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="navigation" hidden>Menu</button>
                <nav id="navigation" aria-label="Navigation principale">
                    <?php foreach (['accueil' => ['/index.php', 'À propos'], 'projets' => ['/projets.php', 'Projets'], 'blog' => ['/blog.php', 'Le Fil'], 'contact' => [$lienContact, 'Contact']] as $cle => [$url, $label]): ?>
                        <a class="<?= $cle === 'contact' ? 'nav-contact' : '' ?>" href="<?= e($url) ?>"<?= $page === $cle && $cle !== 'contact' ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
                    <?php endforeach; ?>
                </nav>
            </div>
        </header>
        <main id="contenu">
