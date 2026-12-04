<?php
$page = 'accueil';
$titre = 'Étudiant & développeur en devenir';
require __DIR__ . '/../src/header.php';
?>

<section class="hero container">
    <div class="hero-copy">
        <p class="eyebrow"><span class="short-line"></span> ÉTUDIANT EN DÉVELOPPEMENT · LYON</p>
        <h1>Abdelaziz<br>Smatti<span class="accent">.</span></h1>
        <p class="hero-role">Du code. Des idées.<br>Et l’envie de construire ensemble.</p>
        <p class="hero-description">En première année à l’Institut G4 Lyon, j’apprends à concevoir des applications. Curieux du numérique, j’aime aussi faire avancer les projets sur le terrain, en équipe.</p>
        <div class="actions">
            <a class="button primary" href="/projets.php">Découvrir mes projets</a>
            <a class="text-link" href="<?= e($lienContact) ?>">Discutons de votre projet</a>
        </div>
        <div class="hero-meta">
            <span>Institut G4 Lyon</span>
            <span>Conception & développement</span>
        </div>
    </div>
    <div class="hero-visual" aria-label="Illustration de mon parcours : code, apprentissage et collectif">
        <div class="visual-grid"></div>
        <div class="code-window">
            <div class="window-top">
                <span class="window-dots"><i></i><i></i><i></i></span>
                <span>bonjour.py</span>
                <span>PY</span>
            </div>
            <div class="code-content"><span class="code-comment"># Un peu de moi, en quelques lignes</span><br><span class="code-purple">class</span> <span class="code-yellow">Abdelaziz</span>:<br><br>&nbsp;&nbsp;formation = <span class="code-green">"G4 Lyon"</span><br>&nbsp;&nbsp;langages = [<span class="code-green">"Python"</span>, <span class="code-green">"PHP"</span>,<br>&nbsp;&nbsp;&nbsp;&nbsp;<span class="code-green">"JavaScript"</span>, <span class="code-green">"HTML"</span>, <span class="code-green">"CSS"</span>]<br>&nbsp;&nbsp;moteurs = [<br>&nbsp;&nbsp;&nbsp;&nbsp;<span class="code-green">"curiosité"</span>,<br>&nbsp;&nbsp;&nbsp;&nbsp;<span class="code-green">"esprit d’équipe"</span>,<br>&nbsp;&nbsp;&nbsp;&nbsp;<span class="code-green">"envie d’apprendre"</span><br>&nbsp;&nbsp;]<br><br><span class="code-comment"># La suite s’écrit ici.</span><span class="cursor"></span></div>
            <div class="window-bottom">
                <span>Python</span>
                <span>UTF-8</span>
            </div>
        </div>
        <div class="floating-tag">
            <span class="tag-symbol">&lt;/&gt;</span>
            <span>Le prochain chapitre<span>De l’idée au projet.</span></span>
        </div>
        <span class="visual-coordinate">LYON, FRANCE / 45.76° N</span>
    </div>
</section>
<div class="skills-strip">
    <div class="container">
        <span class="strip-title">MA BOÎTE À OUTILS</span>
        <span class="tool-development">Développement<small>Python · PHP · JavaScript<br>HTML · CSS</small></span>
        <span>Canva</span>
        <span>Outils IA</span>
        <span>Pack Office</span>
    </div>
</div>
<section class="section container about-section" aria-labelledby="apropos">
    <div class="about-profile">
        <img class="portrait" src="/img/portrait.png" alt="Portrait d’Abdelaziz Smatti" width="1024" height="1536" loading="lazy" decoding="async">
        <div>
            <p class="eyebrow">À PROPOS</p>
            <h2 id="apropos">Curieux de nature.<br>Collectif par conviction<span class="accent">.</span></h2>
        </div>
    </div>
    <div class="about-copy">
        <p>Le développement m’intéresse pour ce qu’il permet de créer : des outils concrets, utiles et accessibles. Après un bac général avec les spécialités mathématiques et NSI, j’ai rejoint l’Institut G4 pour en faire mon métier.</p>
        <p>En dehors des cours, je m’investis dans la vie associative et le taekwondo. Organiser, écouter, accompagner une équipe : des réflexes que j’emmène aussi dans mes projets numériques.</p>
        <a class="text-link" href="<?= e(url_sure($config['linkedin'] ?? '')) ?>" target="_blank" rel="noopener noreferrer">Retrouvez-moi sur LinkedIn</a>
    </div>
</section>

<section class="section container" aria-labelledby="parcours">
    <div class="section-heading">
        <div>
            <p class="eyebrow">MON PARCOURS</p>
            <h2 id="parcours">Apprendre, puis mettre en pratique<span class="accent">.</span></h2>
        </div>
        <span class="section-aside">Le numérique rencontre le terrain.</span>
    </div>
    <div class="timeline">
        <article class="timeline-row">
            <span class="timeline-date">DEPUIS SEPT. 2026</span>
            <div>
                <span class="pill">FORMATION</span>
                <h3>Concepteur développeur d’applications</h3>
                <p class="place">Institut G4 · Lyon</p>
                <p>Première année de Bachelor : développer mes bases et apprendre à construire des applications.</p>
            </div>
        </article>
        <article class="timeline-row">
            <span class="timeline-date">DEPUIS SEPT. 2026</span>
            <div>
                <span class="pill">EXPÉRIENCE</span>
                <h3>Assistant e-commerce et outils numériques</h3>
                <p class="place">La Touche Raffinée</p>
                <p>Une expérience au croisement du commerce en ligne et du numérique.</p>
            </div>
        </article>
        <article class="timeline-row">
            <span class="timeline-date">JUILLET 2026</span>
            <div>
                <span class="pill">FORMATION</span>
                <h3>Baccalauréat général</h3>
                <p class="place">Lycée Philibert Delorme</p>
                <p>Spécialités mathématiques et numérique et sciences de l’informatique. Section européenne espagnol.</p>
            </div>
        </article>
        <article class="timeline-row">
            <span class="timeline-date">AOÛT 2024 — JUIN 2026</span>
            <div>
                <span class="pill">EXPÉRIENCE</span>
                <h3>Au service de la vie locale</h3>
                <p class="place">Mairie de L’Isle-d’Abeau</p>
                <p>Animation jeunesse, propreté et mise en place d’infrastructures pour les événements.</p>
            </div>
        </article>
    </div>
    <details class="parcours-more">
        <summary><span class="parcours-toggle" aria-hidden="true"></span> Autres expériences et formations</summary>
        <div class="timeline">
            <article class="timeline-row">
                <span class="timeline-date">JUIN 2024</span>
                <div>
                    <span class="pill">EXPÉRIENCE</span>
                    <h3>Stage en animation jeunesse</h3>
                    <p class="place">Mairie de L’Isle-d’Abeau</p>
                    <p>Une première immersion dans l’animation et le travail en équipe auprès des jeunes.</p>
                </div>
            </article>
            <article class="timeline-row">
                <span class="timeline-date">JUIN 2024</span>
                <div>
                    <span class="pill">FORMATION</span>
                    <h3>Certification en espagnol · A2</h3>
                    <p class="place">Lycée Philibert Delorme</p>
                </div>
            </article>
            <article class="timeline-row">
                <span class="timeline-date">JUILLET 2023</span>
                <div>
                    <span class="pill">FORMATION</span>
                    <h3>Diplôme national du brevet</h3>
                    <p class="place">Collège Robert Doisneau</p>
                    <p>Mention très bien.</p>
                </div>
            </article>
            <article class="timeline-row">
                <span class="timeline-date">DÉCEMBRE 2022</span>
                <div>
                    <span class="pill">EXPÉRIENCE</span>
                    <h3>Stage d’observation en bureau d’études</h3>
                    <p class="place">Arcadis · Villeurbanne</p>
                    <p>Découverte du fonctionnement d’un bureau d’études techniques.</p>
                </div>
            </article>
        </div>
    </details>
</section>

<section class="commitment-section">
    <div class="container section">
        <div class="section-heading">
            <div>
                <p class="eyebrow">AU-DELÀ DU CODE</p>
                <h2>Le sens du collectif<span class="accent">.</span></h2>
            </div>
            <p class="section-aside">Deux engagements qui comptent pour moi.</p>
        </div>
        <div class="commitment-grid">
            <article class="commitment">
                <span class="outline-icon" aria-hidden="true">+</span>
                <span class="small-label">ASSOCIATION · DEPUIS DÉC. 2024</span>
                <h3>ID’A pour tous</h3>
                <p class="commitment-role">Président et membre actif</p>
                <p>Encadrer une équipe et organiser des événements à L’Isle-d’Abeau. Faire avancer des idées en rassemblant les bonnes énergies.</p>
            </article>
            <article class="commitment">
                <span class="outline-icon" aria-hidden="true">◎</span>
                <span class="small-label">SPORT · DEPUIS SEPT. 2025</span>
                <h3>Taekwondo</h3>
                <p class="commitment-role">Coach assistant</p>
                <p>Accompagner un groupe et coacher en compétition. Transmettre, rester à l’écoute et progresser ensemble.</p>
            </article>
        </div>
    </div>
</section>

<section class="section container interests-section">
    <div>
        <p class="eyebrow">ET AUSSI</p>
        <h2>Un peu plus que du code.</h2>
        <p>Le sport, le cinéma et les jeux de réflexion nourrissent ma curiosité.</p>
    </div>
    <div class="languages">
        <h3>Pour échanger</h3>
        <dl>
            <div>
                <dt>Français</dt>
                <dd>Langue maternelle</dd>
            </div>
            <div>
                <dt>Arabe</dt>
                <dd>Courant</dd>
            </div>
            <div>
                <dt>Espagnol</dt>
                <dd>B1</dd>
            </div>
            <div>
                <dt>Anglais</dt>
                <dd>A2</dd>
            </div>
        </dl>
    </div>
</section>

<section class="container cta">
    <div>
        <p class="eyebrow">LA SUITE ?</p>
        <h2>Une idée, une rencontre,<br>un projet à partager<span class="accent">.</span></h2>
    </div>
    <a class="button primary" href="<?= e($lienContact) ?>">Prenons contact</a>
</section>
<?php require __DIR__ . '/../src/footer.php'; ?>
