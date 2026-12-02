<?php
declare(strict_types=1);
require __DIR__ . '/../src/functions.php';

function verifier(bool $condition, string $test): void
{
    if (!$condition) {
        throw new RuntimeException('Échec : ' . $test);
    }
    echo 'OK : ' . $test . PHP_EOL;
}

$valide = ['nom' => 'Personne test', 'email' => 'test@example.com', 'message' => 'Message fictif suffisamment long.'];
verifier(valider_contact($valide) === [], 'message valide');
verifier(count(valider_contact([])) === 3, 'champs manquants refusés');
verifier(isset(valider_contact([...$valide, 'nom' => ['x']])['nom']), 'tableau refusé');
verifier(isset(valider_contact([...$valide, 'email' => "test@example.com\nBcc: autre@example.com"])['email']), 'injection e-mail refusée');
verifier(isset(valider_contact([...$valide, 'message' => str_repeat('é', 3001)])['message']), 'limite Unicode');
verifier(isset(valider_contact([...$valide, 'website' => 'robot'])['formulaire']), 'pot de miel');
verifier(e('<script>"&') === '&lt;script&gt;&quot;&amp;', 'échappement HTML');
verifier(url_sure('javascript:alert(1)') === '', 'URL JavaScript refusée');
verifier(url_sure('https://user:pass@example.com') === '', 'URL avec identifiants refusée');
verifier(cellule_csv("\t=1+1") === "'\t=1+1", 'formule CSV neutralisée');

$chemin = tempnam(sys_get_temp_dir(), 'portfolio-contact-test-');
try {
    verifier(!enregistrer_contact([], $chemin), 'message invalide non écrit');
    for ($i = 0; $i < 3; $i++) {
        verifier(enregistrer_contact([...$valide, 'nom' => '=Test ' . $i], $chemin), 'écriture fictive ' . $i);
    }
    $fichier = fopen($chemin, 'r');
    $lignes = [];
    while (($ligne = fgetcsv($fichier, 0, ',', '"', '')) !== false) {
        $lignes[] = $ligne;
    }
    fclose($fichier);
    verifier(count($lignes) === 4, 'une entête et trois messages');
    verifier($lignes[1][1] === "'=Test 0", 'formule stockée sans danger');
    for ($i = 3; $i < 10; $i++) {
        verifier(enregistrer_contact($valide, $chemin), 'quota global, message ' . ($i + 1));
    }
    verifier(!enregistrer_contact($valide, $chemin), 'onzième message de la minute refusé');
    file_put_contents($chemin, str_repeat('x', 1024 * 1024));
    verifier(!enregistrer_contact($valide, $chemin), 'plafond de stockage refusé');
    verifier(filesize($chemin) === 1024 * 1024, 'fichier au plafond non agrandi');
    file_put_contents($chemin, str_repeat('x', 1024 * 1024 - 10));
    verifier(!enregistrer_contact($valide, $chemin), 'message qui dépasserait le plafond refusé');
} finally {
    unlink($chemin);
}
