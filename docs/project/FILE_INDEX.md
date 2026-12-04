# Index des fichiers maintenus

- `AGENTS.md` : architecture et commandes du projet.
- `README.md` : démarrage, configuration et usage des scripts.
- `PROMPTS.md` : traçabilité de l'aide IA.
- `.gitignore` : exclusion des données privées, caches et environnement virtuel.
- `requirements.txt` : dépendance Pillow pour les images.
- `docs/project/{PLAN,TASKS,FILE_INDEX}.md` : cadrage, suivi, inventaire.
- `data/config.json` : identité, adresse de contact, sélection éditoriale des trois projets, compte GitHub, flux, mots-clés IA/développement/jeux vidéo, avis par URL avec validation explicite et URL du site.
- `src/functions.php` : échappement, URL, dates, validation et stockage pédagogique du contact ; sans lecture JSON.
- `src/models/donnees.php` : lecture JSON depuis le dossier privé data/ ; `configuration.php` : configuration et lien de contact validé.
- `src/models/articles.php` : sélection thématique, sources, limite de quatre lectures et avis explicitement validés.
- `src/models/projets.php` : sélection éditoriale, dépôts sûrs et préparation des captures et miniatures.
- `src/controllers/commun.php` : initialisation commune, configuration, protections HTTP, refus des URL inconnues et versions des ressources.
- `src/controllers/accueil.php`, `projets.php`, `blog.php` : coordination des modèles et des vues ; blog.php lit le paramètre source.
- `src/views/layout.php`, `header.php`, `footer.php`, `404.php` : composition et éléments HTML partagés, erreur 404.
- `src/views/accueil.php` : présentation, parcours principal et complément repliable, compétences et engagements.
- `src/views/projets.php` : fiches de la sélection puis dépôts GitHub ; `blog.php` : lectures et avis préparés par le modèle.
- `public/index.php`, `projets.php`, `blog.php` : points d’entrée limités au chargement du contrôleur correspondant.
- `public/favicon.png` : logo as. blanc et turquoise sur le fond bleu du site, icône commune aux trois pages.
- `public/.htaccess` : index PHP, refus des listes de répertoires et fichiers de travail sur Apache.
- `public/style.css`, `public/app.js` : styles responsive et navigation mobile.
- `public/img/projets/README.md` : emplacement des captures utilisateur.
- `public/img/projets/tplan.png`, `sourcing.png`, `portfolio.png` : trois captures originales fournies par l'utilisateur, affichées sur les fiches et utilisées par le script Pillow.
- `public/img/portrait.png` : portrait original fourni par l'utilisateur, intégré dans la section À propos de l'accueil ; cadrage par CSS sans retouche du fichier.
- `python/outils.py` : JSON atomique, résumé, URL et réseau avec cache horaire.
- `python/flux_rss.py` : extraction XML, filtre, dédoublonnage, tri et collecte tolérante aux pannes.
- `python/projets_github.py` : transformation et collecte des dépôts publics hors forks.
- `python/rapport_contact.py` : CSV privé vers rapport Markdown privé.
- `python/sitemap.py` : configuration vers sitemap des trois pages.
- `python/maj.py` : sélection d'étapes et journalisation des erreurs sans interruption.
- `python/vignettes.py` : captures vers vignettes Pillow.
- `python/test_outils.py`, `python/test_flux_rss.py`, `python/test_pipeline.py` : tests déterministes sans dépendance au réseau.
- `tests/contact_check.php`, `tests/http_check.py` : contrôles des fonctions pédagogiques PHP et des trois pages HTTP, filtres source malformés, ancienne page contact refusée, fichiers MVC privés, données fictives et stockage isolé.
- `scripts/preparer_livraison.py`, `tests/livraison_check.py` : création et contrôle de la copie alwaysdata sans données privées, avec tous les fichiers MVC.
- `docs/DEPLOIEMENT.md` : actions utilisateur pour SSH/SFTP, transfert, environnement, HTTPS, planification et retour arrière.

Sorties générées, non maintenues : `data/articles.json`, `data/projets.json`, `data/messages.csv`, `data/rapport.md`, `data/maj.log`, `data/cache/`, `public/sitemap.xml`, `public/img/mini/`. Dépendances et caches exclus de cet index.
`livraison/portfolio/` et `livraison/portfolio-alwaysdata.zip` sont aussi générés et ignorés par Git.
