# Abdelaziz Smatti — Portfolio & Le Fil

Projet pédagogique B1, Institut G4 Lyon. Trois pages en HTML/CSS/PHP ; Python prépare les données JSON, le rapport de contact et le sitemap. Aucun framework, aucune clé API.

**Site en ligne : [abdelaziz-smatti.alwaysdata.net](https://abdelaziz-smatti.alwaysdata.net/)**

## Démarrer

Prérequis : PHP >= 8.2 et Python >= 3.12. Depuis la racine :

```sh
php -S localhost:8000 -t public
```

Ouvrir http://localhost:8000. **Servir uniquement `public/`**, jamais la racine : `data/` contient les messages privés. Le serveur intégré PHP sert au développement local.

Installer Pillow dans un environnement isolé (seule dépendance externe) :

```sh
python3 -m venv .venv
.venv/bin/python -m pip install -r requirements.txt
```

`.venv` isole les bibliothèques de ce projet de celles du système. Il n'est pas à versionner. Windows : remplacer `.venv/bin/python` par `.venv\Scripts\python.exe`.

## Préparer les données

```sh
.venv/bin/python python/maj.py
.venv/bin/python python/maj.py --seulement rss
.venv/bin/python python/maj.py --help
```

Les scripts fonctionnent depuis n'importe quel dossier : les chemins sont calculés depuis leur fichier. Ils sont aussi exécutables séparément (`python3 python/flux_rss.py`, etc.). Seul `vignettes.py` dépend de Pillow.

`data/config.json` contient le nom, `smattiabdelaziz-crypto`, les flux RSS, les mots-clés et `site_url`. Cette dernière vaut `http://localhost:8000` et devra être remplacée par l'URL HTTPS réelle avant une éventuelle publication, puis le sitemap régénéré.

La configuration contient aussi l'adresse de contact et `projets_selection`, la sélection éditoriale tPlan, Outil de sourcing, Portfolio. Les boutons de contact ouvrent le client mail ; la page du formulaire a été supprimée. Si l’adresse manque ou est invalide, les liens utilisent LinkedIn, ou l’accueil si LinkedIn est également invalide. La section « Sur GitHub » affiche toujours les dépôts collectés, séparément des trois fiches. Les trois captures fournies illustrent les fiches, avec ouverture des originaux en grand et miniatures Pillow si disponibles ; aucun lien de dépôt n'est inventé pour les projets non encore partagés.

- RSS : courts extraits, source, date et URL ; filtrage par mots-clés, dédoublonnage des URL sans paramètres de suivi, tri du plus récent au plus ancien.
- GitHub : API publique paginée, sans forks ni dépôts privés ; aucun jeton requis.
- Réseau : User-Agent explicite, HTTPS public, délai de 15 secondes, réponses limitées à 3 Mio, cache d'une heure y compris en cas d'échec. Ne pas supprimer le cache pour forcer des appels rapprochés. Une indisponibilité conserve les dernières données.
- Sur macOS, si Python ne dispose pas de son magasin de certificats, le collecteur utilise `/etc/ssl/cert.pem`. La vérification TLS reste activée.
- Contact pédagogique conservé : fonctions PHP de validation et stockage CSV verrouillé, formules neutralisées, limite globale de dix messages par minute et de 1 Mio. Ces fonctions ne sont plus exposées par une page publique ; les messages existants restent privés et ne sont pas supprimés.
- Rapport : `data/rapport.md`, privé, total, répartition par jour de Paris et cinq dernières entrées du CSV. Effacer les messages et rapports devenus inutiles ; ne pas les publier.
- Images : déposer ses captures dans `public/img/projets/`, puis lancer `.venv/bin/python python/vignettes.py`. Les vignettes JPEG vont dans `public/img/mini/`. Largeur maximale 400 px, proportions conservées, aucune image agrandie, métadonnées EXIF retirées. Aucun visuel de projet fictif n'est fourni.
- Une vraie capture de cette V1 (`portfolio.png`) permet de vérifier immédiatement la génération d'une vignette. Les futurs visuels GitHub pourront être ajoutés au même dossier.
- Journal : `data/maj.log`. Une erreur est consignée sans bloquer les étapes suivantes. Le processus retourne le code 1 si au moins une étape échoue.

Pour vérifier une source en panne, ajouter temporairement `{"nom":"Test panne","url":"https://source-inexistante.invalid/rss"}` à `rss`, puis lancer l'étape RSS. Les autres sources continuent. Restaurer ensuite la configuration. Les tests simulent aussi cette panne sans réseau.

## Planification horaire (à installer soi-même)

Exemple Mac/Linux à adapter dans `crontab -e` ; utiliser des chemins absolus, entre guillemets s'ils contiennent des espaces :

```cron
0 * * * * cd "/chemin/du/portfolio" && "/chemin/du/portfolio/.venv/bin/python" python/maj.py
```

Windows : Planificateur de tâches, programme `.venv\Scripts\python.exe`, argument `python\maj.py`, dossier de démarrage à la racine du projet. Aucune tâche système n'est installée automatiquement.

## Vérifier

```sh
.venv/bin/python -m unittest discover -s python -p 'test_*.py' -v
php tests/contact_check.php
python3 tests/http_check.py
find public src -name '*.php' -exec php -l {} \;
```

Les tests HTTP créent une copie temporaire du site, un serveur éphémère et des données fictives ; ils vérifient aussi le refus de l’ancienne page contact en GET/POST. Ils ne modifient pas les données réelles. Le test de rapport vérifie trois messages. Les tests d'images créent leurs images dans un dossier temporaire.

Lecture du code (MVC sans framework) :

- `public/index.php`, `projets.php`, `blog.php` chargent leur contrôleur ; les URL restent inchangées.
- `src/controllers/` reçoit la requête, normalise le filtre `source`, appelle les modèles et transmet les variables aux vues. `commun.php` prépare les données partagées, les en-têtes HTTP et les erreurs 404.
- `src/models/` lit les JSON, filtre les articles (thèmes, source, quatre résultats maximum, avis validés) et prépare les projets et leurs captures. Les chemins de données ne viennent jamais d’une requête.
- `src/views/` contient le HTML des trois pages, le layout, l’en-tête, le pied de page et la page 404. Le PHP y sert aux boucles, conditions et formats d’affichage, avec échappement par `e()`.
- `src/functions.php` conserve les aides communes et les fonctions pédagogiques de contact, non exposées publiquement.

Exemple : `/blog.php?source=Source` → `controllers/blog.php` → `models/articles.php` → `views/blog.php`, insérée dans `views/layout.php`.

Les scripts Python font la collecte et l'écriture ; PHP n'appelle pas Python pendant une requête. Les pages publiques n’écrivent aucun message ; les fonctions pédagogiques de stockage sont conservées et testées séparément.

Le squelette et les tests originaux du professeur n'ont pas été fournis. Cette implémentation suit les exigences copiées ; les tests sont propres à ce projet. Le menu mobile fonctionne sans JavaScript en restant visible ; JavaScript permet de le replier.

La livraison alwaysdata a été autorisée : [instructions de déploiement](docs/DEPLOIEMENT.md). `python3 scripts/preparer_livraison.py` crée un dossier et un ZIP séparés avec l'URL HTTPS confirmée, sans toucher à la configuration locale. `python3 tests/livraison_check.py` contrôle l'archive. Transfert et activation distante restent à effectuer par l'utilisateur dans son compte. Le stockage privé doit être protégé, le WAF conservé et les messages devenus inutiles supprimés après traitement.

Pillow est verrouillé à la version 13.0.0, contrôlée dans sa [fiche PyPI](https://pypi.org/project/pillow/) et ses [notes de version officielles](https://pillow.readthedocs.io/en/stable/releasenotes/13.0.0.html).

Suivi : [plan validé](docs/project/PLAN.md), [tâches](docs/project/TASKS.md), [index](docs/project/FILE_INDEX.md). Aide IA : [PROMPTS.md](PROMPTS.md).
