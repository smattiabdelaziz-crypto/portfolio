# Portfolio Abdelaziz Smatti

Portfolio pédagogique B1 G4 : HTML/CSS/PHP pour l'affichage, Python pour les données.
Code versionné sur `https://github.com/smattiabdelaziz-crypto/portfolio`, branche `main` ; site hébergé séparément chez alwaysdata. Un push GitHub ne déploie pas le site PHP.
Environnement constaté : PHP 8.6.0, Python 3.13.17. Compatibilité visée : PHP >= 8.2, Python >= 3.12.

- `public/` : seule racine HTTP. Trois points d’entrée PHP courts, CSS, JS, images et sitemap.
- `src/models/` : lecture JSON, sélection des articles et préparation des projets.
- `src/controllers/` : requêtes HTTP, variables des vues, protections communes et erreurs 404.
- `src/views/` : affichage des pages et gabarits partagés ; aucun accès aux fichiers ni filtre métier.
- `src/functions.php` : aides PHP et fonctions pédagogiques du contact conservées.
- `data/config.json` : identité, sources RSS et URL locale ; aucun secret.
- `data/` : sorties Python et messages privés, jamais exposés par le serveur.
- `python/` : scripts autonomes et tests `unittest`. Pillow, isolé dans `.venv`, sert uniquement aux vignettes.
- `scripts/preparer_livraison.py` : dossier et ZIP alwaysdata dans `livraison/`, sans changer l'URL locale. Transfert et réglages distants : `docs/DEPLOIEMENT.md`.

Commandes depuis la racine :

```sh
php -S localhost:8000 -t public
python3 -m unittest discover -s python -p 'test_*.py' -v
python3 python/maj.py --help
python3 python/maj.py
find public src -name '*.php' -exec php -l {} \;
```

Pas de build ni de lint configuré. Ne jamais servir la racine du projet.
Échapper les données avec `e()`, valider les URL avant de créer des liens.
Le contact utilise un lien mailto ; aucune page de formulaire publique. Les fonctions de stockage et le rapport restent disponibles pour les exercices et les anciens messages privés.
Respecter le cache réseau d'une heure ; ne jamais versionner messages, rapports ou journaux.
Sur macOS sans certificats Python, `outils.py` utilise le magasin système `/etc/ssl/cert.pem`, sans désactiver TLS.
Le compte confirmé n'avait aucun dépôt public lors de la première collecte ; ne pas le remplacer par un compte de démonstration.
Le stockage pédagogique du contact est borné globalement à dix messages par minute et 1 Mio de CSV, avec verrouillage et refus avant dépassement ; ne pas contourner ces bornes ou publier les données pour diagnostiquer une erreur.
Suivi : [plan](docs/project/PLAN.md), [tâches](docs/project/TASKS.md), [index](docs/project/FILE_INDEX.md).
