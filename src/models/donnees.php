<?php
declare(strict_types=1);

// Ne jamais utiliser un chemin fourni par le visiteur pour lire les données.
const DATA_DIR = __DIR__ . '/../../data';

function lire_json(string $nom): array
{
    $contenu = @file_get_contents(DATA_DIR . '/' . $nom);
    if ($contenu === false) {
        return [];
    }
    $donnees = json_decode($contenu, true);
    return is_array($donnees) ? $donnees : [];
}
