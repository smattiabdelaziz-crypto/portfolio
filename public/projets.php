<?php
$page = 'projets';
$titre = 'Mes projets';
require __DIR__ . '/../src/header.php';
$donnees = lire_json('projets.json');
$projets = is_array($donnees['projets'] ?? null) ? $donnees['projets'] : [];
$selection = is_array($config['projets_selection'] ?? null) ? $config['projets_selection'] : [];
$compte = is_string($config['github'] ?? null) ? $config['github'] : '';
$github = preg_match('/^[a-zA-Z0-9-]{1,39}$/D', $compte) ? 'https://github.com/' . $compte : '';
?>

<section class="container page-intro">
    <p class="eyebrow">DE L’APPRENTISSAGE À LA PRATIQUE</p>
    <h1>Mes projets<span class="accent">.</span></h1>
    <p class="page-lead">Des essais, des idées et du code qui prend forme.<br>Une sélection de mes réalisations, en cours et au-delà.</p>
</section>

<section class="container page-content" aria-label="Liste des projets">
    <div class="list-heading">
        <h2>À explorer</h2>
        <span><?= e(count($selection)) ?> projets</span>
    </div>
    <div class="project-grid">
        <?php foreach ($selection as $projet): ?>
            <?php
            if (!is_array($projet)) {
                continue;
            }

            $capture = is_string($projet['capture'] ?? null) ? $projet['capture'] : '';
            $image = preg_match('/^[a-z0-9][a-z0-9_-]*\.png$/D', $capture) && is_file(__DIR__ . '/img/projets/' . $capture) ? '/img/projets/' . $capture : '';
            $miniature = '/img/mini/' . $capture . '.jpg';
            $apercu = $image !== '' && is_file(__DIR__ . $miniature) ? $miniature : $image;
            $dimensions = $image !== '' ? @getimagesize(__DIR__ . $image) : false;
            $versionCapture = $image !== '' ? '?v=' . filemtime(__DIR__ . $image) : '';
            $sourcesImage = $apercu !== $image && ($dimensions[0] ?? 0) > 400 ? $apercu . $versionCapture . ' 400w, ' . $image . $versionCapture . ' ' . $dimensions[0] . 'w' : '';
            ?>
            <article class="project-card">
                <?php if ($image !== ''): ?>
                    <a class="project-art project-preview" href="<?= e($image . $versionCapture) ?>" target="_blank" rel="noopener noreferrer" aria-label="Agrandir la capture de <?= e($projet['nom'] ?? '') ?>">
                        <img src="<?= e($apercu . $versionCapture) ?>"<?= $sourcesImage !== '' ? ' srcset="' . e($sourcesImage) . '" sizes="(max-width: 760px) calc(100vw - 40px), 576px"' : '' ?> alt="Interface de <?= e($projet['nom'] ?? '') ?>" loading="lazy" decoding="async">
                    </a>
                <?php else: ?>
                    <div class="project-art" aria-hidden="true">
                        <span>&lt;/&gt;</span>
                        <span class="project-art-language"><?= e($projet['domaine'] ?? '') ?></span>
                    </div>
                <?php endif; ?>
                <div class="project-body">
                    <p class="eyebrow"><?= e($projet['categorie'] ?? '') ?></p>
                    <h2><?= e($projet['nom'] ?? '') ?></h2>
                    <p><?= e($projet['description'] ?? '') ?></p>
                    <div class="project-bottom">
                        <span class="pill"><?= e($projet['domaine'] ?? '') ?></span>
                    </div>
                    <?php if (url_sure($projet['url'] ?? '')): ?>
                        <a class="text-link" href="<?= e(url_sure($projet['url'])) ?>" target="_blank" rel="noopener noreferrer">Explorer le dépôt</a>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="container page-content" aria-labelledby="depots-github">
    <div class="list-heading">
        <h2 id="depots-github">Sur GitHub</h2>
        <a class="text-link" href="<?= e($github) ?>" target="_blank" rel="noopener noreferrer">Mon profil GitHub</a>
    </div>
    <?php if ($donnees['mis_a_jour'] ?? ''): ?>
        <p class="intro-meta">Dépôts actualisés le <?= e(date_fr($donnees['mis_a_jour'])) ?></p>
    <?php endif; ?>
    <?php if (!$projets): ?>
        <div class="empty-state">
            <span class="empty-symbol" aria-hidden="true">&lt;/&gt;</span>
            <h2>Les dépôts arrivent ici.</h2>
            <p>Mes dépôts publics n’ont pas encore été synchronisés, ou aucun dépôt public n’est disponible. En attendant, tu peux consulter mon profil GitHub.</p>
            <a class="button secondary" href="<?= e($github) ?>" target="_blank" rel="noopener noreferrer">Voir mon profil GitHub</a>
        </div>
    <?php else: ?>
        <div class="article-list">
            <?php foreach ($projets as $projet): ?>
                <?php
                if (!is_array($projet) || !url_sure($projet['url'] ?? '')) {
                    continue;
                }
                ?>
                <article class="article-row">
                    <div class="article-meta">
                        <span><?= e($projet['langage'] ?: 'Non précisé') ?></span>
                        <span><?= e(date_fr($projet['date'] ?? '')) ?></span>
                    </div>
                    <div>
                        <h3><a href="<?= e(url_sure($projet['url'])) ?>" target="_blank" rel="noopener noreferrer"><?= e($projet['nom'] ?? '') ?></a></h3>
                        <p><?= e($projet['description'] ?: 'Le code de ce projet est disponible sur GitHub.') ?></p>
                        <a class="text-link" href="<?= e(url_sure($projet['url'])) ?>" target="_blank" rel="noopener noreferrer">Explorer le dépôt</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/../src/footer.php'; ?>
