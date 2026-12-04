<?php
require_once __DIR__ . '/functions.php';

// Le serveur PHP intégré peut renvoyer index.php pour une URL inexistante.
// Refuser explicitement ces chemins plutôt que répondre avec l'accueil.
$chemin = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
if (!in_array($chemin, ['/', '/index.php', '/projets.php', '/blog.php'], true)) {
    http_response_code(404);
    header('Content-Type: text/html; charset=UTF-8');
    header('X-Content-Type-Options: nosniff');
    echo '<!doctype html><html lang="fr"><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Page introuvable</title><link rel="stylesheet" href="/style.css"><main class="container section"><h1>Page introuvable.</h1><p>Cette adresse ne correspond à aucune page du portfolio.</p><a class="button primary" href="/index.php">Retour à l’accueil</a></main></html>';
    exit;
}

$config = lire_json('config.json');
$emailContact = filter_var($config['email'] ?? '', FILTER_VALIDATE_EMAIL);
$lienContact = $emailContact ? 'mailto:' . $emailContact : (url_sure($config['linkedin'] ?? '') ?: '/index.php');
$nom = is_string($config['nom'] ?? null) ? $config['nom'] : 'Abdelaziz Smatti';
$page = $page ?? 'accueil';
$titre = $titre ?? 'Portfolio';
$description = $description ?? 'Abdelaziz Smatti, étudiant en conception et développement d’applications à l’Institut G4 Lyon. Parcours, projets et veille tech.';
header('Content-Type: text/html; charset=UTF-8');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header("Content-Security-Policy: default-src 'self'; style-src 'self'; script-src 'self'; img-src 'self'; font-src 'self'; connect-src 'self'; base-uri 'none'; form-action 'self'; frame-ancestors 'none'");
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="<?= e($description) ?>">
        <meta name="theme-color" content="#101c2c">
        <link rel="icon" type="image/png" sizes="192x192" href="/favicon.png?v=<?= e(filemtime(__DIR__ . '/../public/favicon.png')) ?>">
        <title><?= e($titre) ?> · <?= e($nom) ?></title>
        <link rel="stylesheet" href="/style.css?v=<?= e(filemtime(__DIR__ . '/../public/style.css')) ?>">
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
