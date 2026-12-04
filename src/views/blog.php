<section class="container page-intro blog-intro">
    <div>
        <p class="eyebrow">MA VEILLE TECHNOLOGIQUE</p>
        <h1>Le Fil<span class="accent">.</span></h1>
        <p class="page-lead">Garder un œil sur ce qui change.</p>
    </div>
    <div class="rss-emblem" aria-hidden="true">
        RSS<span>LECTURE EN COURS</span>
    </div>
    <div class="intro-meta">
        <span>IA · DÉVELOPPEMENT · JEUX VIDÉO</span>
        <?php if ($donnees['mis_a_jour'] ?? ''): ?>
            <span>Collecte du <?= e(date_fr($donnees['mis_a_jour'])) ?></span>
        <?php endif; ?>
    </div>
</section>

<section class="container page-content" aria-label="Actualités">
    <div class="filter-bar">
        <nav class="source-filters" aria-label="Filtrer les articles par source">
            <a href="/blog.php"<?= $source === '' ? ' aria-current="page"' : '' ?>>Toutes les sources</a>
            <?php foreach ($sources as $nomSource): ?>
                <a href="/blog.php?<?= e(http_build_query(['source' => $nomSource])) ?>"<?= $source === $nomSource ? ' aria-current="page"' : '' ?>><?= e($nomSource) ?></a>
            <?php endforeach; ?>
        </nav>
        <span class="results-count"><?= e(count($filtres)) ?> article<?= count($filtres) > 1 ? 's' : '' ?></span>
    </div>
    <?php if (!$filtres): ?>
        <div class="empty-state">
            <span class="empty-symbol" aria-hidden="true">≈</span>
            <h2><?= $source === '' ? 'Le Fil attend sa première collecte.' : 'Aucun article pour cette source.' ?></h2>
            <p><?= $source === '' ? 'Les actualités apparaîtront après la prochaine synchronisation des flux. Cette veille se concentre sur l’intelligence artificielle, le développement et les jeux vidéo.' : 'Reviens à toutes les sources pour découvrir les autres actualités.' ?></p>
            <?php if ($source !== ''): ?>
                <a class="button secondary" href="/blog.php">Toutes les sources</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="article-list">
            <?php foreach ($filtres as $article): ?>
                <article class="article-row">
                    <div class="article-meta">
                        <a class="source-name" href="/blog.php?<?= e(http_build_query(['source' => $article['source'] ?? ''])) ?>"><?= e($article['source'] ?? '') ?></a>
                        <span><?= e(date_fr($article['date'] ?? '')) ?></span>
                    </div>
                    <div>
                        <h2><a href="<?= e($article['url']) ?>" target="_blank" rel="noopener noreferrer"><?= e($article['titre'] ?? '') ?></a></h2>
                        <p><?= e($article['resume'] ?? '') ?></p>
                        <?php if (isset($avisValides[$article['url']])): ?>
                            <blockquote class="article-opinion">
                                <p>« <?= e($avisValides[$article['url']]) ?> »</p>
                                <cite>Mon regard · Abdelaziz</cite>
                            </blockquote>
                        <?php endif; ?>
                        <a class="text-link" href="<?= e($article['url']) ?>" target="_blank" rel="noopener noreferrer">Lire chez <?= e($article['source'] ?? 'la source') ?></a>
                    </div>
                    <span class="article-mark" aria-hidden="true">/</span>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
