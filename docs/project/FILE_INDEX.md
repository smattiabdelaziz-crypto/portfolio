# Index des fichiers maintenus

- `AGENTS.md` : architecture et commandes du projet.
- `README.md` : démarrage, configuration et usage des scripts.
- `PROMPTS.md` : traçabilité de l'aide IA.
- `.gitignore` : exclusion des données privées, caches et environnement virtuel.
- `requirements.txt` : dépendance Pillow pour les images.
- `docs/project/{PLAN,TASKS,FILE_INDEX}.md` : cadrage, suivi, inventaire.
- `data/config.json` : identité, adresse de contact, sélection éditoriale des trois projets, compte GitHub, flux, mots-clés IA/développement/jeux vidéo, avis par URL avec validation explicite et URL du site.
- `src/functions.php` : lecture JSON, validation et stockage du contact, échappement et URL.
- `src/header.php`, `src/footer.php` : structure, métadonnées et navigation partagées.
- `public/index.php` : présentation, parcours principal et complément repliable, compétences et engagements.
- `public/projets.php` : sélection tPlan/sourcing/portfolio puis dépôts GitHub ; `public/blog.php` : RSS limité à quatre lectures par filtre, thèmes choisis et avis validés échappés.
- `public/favicon.png` : logo as. blanc et turquoise sur le fond bleu du site, icône commune aux quatre pages.
- `public/contact.php` : formulaire avec validation serveur, CSRF et notice de stockage privé.
- `public/.htaccess` : index PHP, refus des listes de répertoires et fichiers de travail sur Apache.
- `public/style.css`, `public/app.js` : styles responsive et navigation mobile.
- `public/img/projets/README.md` : emplacement des captures utilisateur.
- `public/img/projets/tplan.png`, `sourcing.png`, `portfolio.png` : trois captures originales fournies par l'utilisateur, affichées sur les fiches et utilisées par le script Pillow.
- `public/img/portrait.png` : portrait original fourni par l'utilisateur, intégré dans la section À propos de l'accueil ; cadrage par CSS sans retouche du fichier.
- `python/outils.py` : JSON atomique, résumé, URL et réseau avec cache horaire.
- `python/flux_rss.py` : extraction XML, filtre, dédoublonnage, tri et collecte tolérante aux pannes.
- `python/projets_github.py` : transformation et collecte des dépôts publics hors forks.
- `python/rapport_contact.py` : CSV privé vers rapport Markdown privé.
- `python/sitemap.py` : configuration vers sitemap des quatre pages.
- `python/maj.py` : sélection d'étapes et journalisation des erreurs sans interruption.
- `python/vignettes.py` : captures vers vignettes Pillow.
- `python/test_outils.py`, `python/test_flux_rss.py`, `python/test_pipeline.py` : tests déterministes sans dépendance au réseau.
- `tests/contact_check.php`, `tests/http_check.py` : contrôles PHP et HTTP avec données fictives, stockage isolé.
- `scripts/preparer_livraison.py`, `tests/livraison_check.py` : création et contrôle de la copie alwaysdata sans données privées.
- `docs/DEPLOIEMENT.md` : actions utilisateur pour SSH/SFTP, transfert, environnement, HTTPS, planification et retour arrière.

Sorties générées, non maintenues : `data/articles.json`, `data/projets.json`, `data/messages.csv`, `data/rapport.md`, `data/maj.log`, `data/cache/`, `public/sitemap.xml`, `public/img/mini/`. Dépendances et caches exclus de cet index.
`livraison/portfolio/` et `livraison/portfolio-alwaysdata.zip` sont aussi générés et ignorés par Git.
