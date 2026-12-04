<?php
declare(strict_types=1);

require_once __DIR__ . '/donnees.php';

function charger_articles(array $config, string $source): array
{
    $donnees = lire_json('articles.json');
    $articles = is_array($donnees['articles'] ?? null) ? $donnees['articles'] : [];
    $mots = array_values(array_filter($config['mots_cles'] ?? [], fn ($mot) => is_string($mot) && $mot !== ''));
    $motif = $mots ? '~(?:' . implode('|', array_map(fn ($mot) => preg_quote($mot, '~'), $mots)) . ')~iu' : null;
    $articles = array_values(array_filter($articles, fn ($a) => is_array($a) && url_sure($a['url'] ?? '') && ($motif === null || preg_match($motif, ($a['titre'] ?? '') . ' ' . ($a['resume'] ?? '')))));
    $avisValides = [];
    foreach ($config['avis_articles'] ?? [] as $avis) {
        if (is_array($avis) && ($avis['valide'] ?? false) === true && is_string($avis['texte'] ?? null) && url_sure($avis['url'] ?? '')) {
            $avisValides[$avis['url']] = $avis['texte'];
        }
    }
    $sources = array_values(array_unique(array_filter(array_map(fn ($a) => is_array($a) && is_string($a['source'] ?? null) ? $a['source'] : '', $articles))));
    sort($sources);
    $filtres = array_slice(array_values(array_filter($articles, fn ($a) => $source === '' || ($a['source'] ?? '') === $source)), 0, 4);
    return compact('donnees', 'sources', 'filtres', 'avisValides');
}
