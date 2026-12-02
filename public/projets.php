<?php
$page = 'projets';
$titre = 'Mes projets';
require __DIR__ . '/../src/header.php';
$donnees = lire_json('projets.json');
$projets = is_array($donnees['projets'] ?? null) ? $donnees['projets'] : [];
$compte = is_string($config['github'] ?? null) ? $config['github'] : '';
$github = preg_match('/^[a-zA-Z0-9-]{1,39}$/D', $compte) ? 'https://github.com/' . $compte : '';
?>
<section class="container page-intro"><p class="eyebrow">DE L’APPRENTISSAGE À LA PRATIQUE</p><h1>Mes projets<span class="accent">.</span></h1><p class="page-lead">Des essais, des idées et du code qui prend forme.<br>Retrouve ici mes dépôts publics GitHub.</p><div class="intro-meta"><span>GITHUB / <?= e($compte) ?></span><?php if ($donnees['mis_a_jour'] ?? ''): ?><span>Actualisé le <?= e(date_fr($donnees['mis_a_jour'])) ?></span><?php endif; ?></div></section>
<section class="container page-content" aria-label="Liste des projets">
    <div class="list-heading"><h2>À explorer</h2><span><?= e(count($projets)) ?> dépôt<?= count($projets) > 1 ? 's' : '' ?> public<?= count($projets) > 1 ? 's' : '' ?></span></div>
    <?php if (!$projets): ?>
        <div class="empty-state"><span class="empty-symbol" aria-hidden="true">&lt;/&gt;</span><h2>Les projets arrivent ici.</h2><p>Mes dépôts publics n’ont pas encore été synchronisés, ou aucun dépôt public n’est disponible. En attendant, tu peux consulter mon profil GitHub.</p><a class="button secondary" href="<?= e($github) ?>" target="_blank" rel="noopener noreferrer">Voir mon profil GitHub</a></div>
    <?php else: ?>
        <div class="project-grid"><?php foreach ($projets as $projet): if (!is_array($projet) || !url_sure($projet['url'] ?? '')) { continue; } ?>
            <article class="project-card"><div class="project-art" aria-hidden="true"><span>&lt;/&gt;</span><span class="project-art-language"><?= e($projet['langage'] ?? 'Code & idées') ?></span></div><div class="project-body"><p class="eyebrow">DÉPÔT PUBLIC</p><h2><a href="<?= e(url_sure($projet['url'])) ?>" target="_blank" rel="noopener noreferrer"><?= e($projet['nom'] ?? '') ?></a></h2><p><?= e($projet['description'] ?: 'Pas encore de description sur ce dépôt. Le code est disponible sur GitHub.') ?></p><div class="project-bottom"><span class="pill"><?= e($projet['langage'] ?: 'Non précisé') ?></span><span>Mis à jour le <?= e(date_fr($projet['date'] ?? '')) ?></span></div><a class="text-link" href="<?= e(url_sure($projet['url'])) ?>" target="_blank" rel="noopener noreferrer">Explorer le dépôt</a></div></article>
        <?php endforeach; ?></div>
    <?php endif; ?>
</section>
<section class="container note-panel"><span class="note-symbol" aria-hidden="true">{ }</span><div><h2>Ce portfolio est aussi un projet.</h2><p>Quatre pages en PHP, des scripts Python pour préparer les données et du CSS pour donner une forme à l’ensemble. Une première mise en pratique de la séparation entre les données et leur affichage.</p></div></section>
<?php require __DIR__ . '/../src/footer.php'; ?>
