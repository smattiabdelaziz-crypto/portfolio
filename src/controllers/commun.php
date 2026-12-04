<?php
require_once __DIR__ . '/../functions.php';

// Le serveur PHP intégré peut renvoyer index.php pour une URL inexistante.
// Refuser explicitement ces chemins plutôt que répondre avec l'accueil.
$chemin = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
if (!in_array($chemin, ['/', '/index.php', '/projets.php', '/blog.php'], true)) {
    http_response_code(404);
    header('Content-Type: text/html; charset=UTF-8');
    header('X-Content-Type-Options: nosniff');
    require __DIR__ . '/../views/404.php';
    exit;
}

require_once __DIR__ . '/../models/configuration.php';

$config = charger_configuration();
$lienContact = lien_contact($config);
$nom = is_string($config['nom'] ?? null) ? $config['nom'] : 'Abdelaziz Smatti';
$description = 'Abdelaziz Smatti, étudiant en conception et développement d’applications à l’Institut G4 Lyon. Parcours, projets et veille tech.';
$linkedin = url_sure($config['linkedin'] ?? '');
$versionIcone = filemtime(__DIR__ . '/../../public/favicon.png');
$versionStyle = filemtime(__DIR__ . '/../../public/style.css');
header('Content-Type: text/html; charset=UTF-8');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header("Content-Security-Policy: default-src 'self'; style-src 'self'; script-src 'self'; img-src 'self'; font-src 'self'; connect-src 'self'; base-uri 'none'; form-action 'self'; frame-ancestors 'none'");
