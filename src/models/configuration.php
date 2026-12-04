<?php
declare(strict_types=1);

require_once __DIR__ . '/donnees.php';

function charger_configuration(): array
{
    return lire_json('config.json');
}

function lien_contact(array $config): string
{
    $email = filter_var($config['email'] ?? '', FILTER_VALIDATE_EMAIL);
    return $email ? 'mailto:' . $email : (url_sure($config['linkedin'] ?? '') ?: '/index.php');
}
