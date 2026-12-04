<?php
declare(strict_types=1);

require_once __DIR__ . '/donnees.php';

function preparer_capture(array $projet): array
{
    $capture = is_string($projet['capture'] ?? null) ? $projet['capture'] : '';
    $image = preg_match('/^[a-z0-9][a-z0-9_-]*\.png$/D', $capture) && is_file(__DIR__ . '/../../public/img/projets/' . $capture) ? '/img/projets/' . $capture : '';
    $miniature = '/img/mini/' . $capture . '.jpg';
    $apercu = $image !== '' && is_file(__DIR__ . '/../../public' . $miniature) ? $miniature : $image;
    $dimensions = $image !== '' ? @getimagesize(__DIR__ . '/../../public' . $image) : false;
    $versionCapture = $image !== '' ? '?v=' . filemtime(__DIR__ . '/../../public' . $image) : '';
    $sourcesImage = $apercu !== $image && ($dimensions[0] ?? 0) > 400 ? $apercu . $versionCapture . ' 400w, ' . $image . $versionCapture . ' ' . $dimensions[0] . 'w' : '';
    return compact('image', 'apercu', 'versionCapture', 'sourcesImage');
}

function charger_projets(array $config): array
{
    $donnees = lire_json('projets.json');
    $projets = is_array($donnees['projets'] ?? null) ? $donnees['projets'] : [];
    $selection = is_array($config['projets_selection'] ?? null) ? $config['projets_selection'] : [];
    $compte = is_string($config['github'] ?? null) ? $config['github'] : '';
    $github = preg_match('/^[a-zA-Z0-9-]{1,39}$/D', $compte) ? 'https://github.com/' . $compte : '';
    $selection = array_values(array_filter($selection, 'is_array'));
    foreach ($selection as &$projet) {
        $projet['url'] = url_sure($projet['url'] ?? '');
        $projet['visuel'] = preparer_capture($projet);
    }
    unset($projet);
    $projets = array_values(array_filter($projets, fn ($projet) => is_array($projet) && url_sure($projet['url'] ?? '')));
    return compact('donnees', 'projets', 'selection', 'github');
}
