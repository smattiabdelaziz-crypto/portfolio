# Mise en ligne sur alwaysdata

Compte : `abdelaziz-smatti` · adresse cible : https://abdelaziz-smatti.alwaysdata.net

État : site publié et vérifié en HTTPS. Tâche distante n° 41012 créée et active, réglage horaire `0 * * * *` confirmé par capture à 15 h 54 le 2 décembre 2026. Ses exécutions automatiques à l'ancienne fréquence ont réussi avec cinq étapes et code de sortie 0 ; premier déclenchement après correction horaire encore à observer. Aucun mot de passe ou jeton ne doit être envoyé dans la conversation.

## 1. Accès SSH/SFTP

Dans alwaysdata : **Accès distant > SSH/SFTP**. Un utilisateur portant le nom du compte est normalement créé à l'inscription. Vérifier son nom et que son shell permet une session SSH (pas « SFTP uniquement »). Définir son mot de passe personnel si nécessaire ; le conserver hors du projet et de la conversation.

Hôte : `ssh-abdelaziz-smatti.alwaysdata.net` · port : `22` · utilisateur attendu : `abdelaziz-smatti` (à confirmer dans l'administration).

Au premier accès, comparer l'empreinte proposée par le terminal à celle affichée dans **Accès distant > SSH/SFTP** avant de l'accepter. Ne pas désactiver la vérification des clés d'hôte.

Source : [SSH alwaysdata](https://help.alwaysdata.com/en/docs/web-hosting/remote-access/ssh/).

## 2. Livraison depuis le Mac

Depuis un terminal dans le projet :

```sh
python3 scripts/preparer_livraison.py
```

Le dossier `livraison/portfolio/` et le ZIP `livraison/portfolio-alwaysdata.zip` contiennent uniquement les fichiers nécessaires, une configuration HTTPS et les dernières données publiques. `.venv`, messages, rapports, caches, journaux et métadonnées Git ne sont pas inclus. Le projet de travail conserve son URL locale. La copie de livraison est générée : ne pas y développer ou y recevoir des messages.

**Premier transfert uniquement** : le dossier distant `portfolio` doit être absent. S'il existe, arrêter ici et vérifier son contenu avant d'écraser quoi que ce soit. La connexion suivante permet de le vérifier :

```sh
ssh abdelaziz-smatti@ssh-abdelaziz-smatti.alwaysdata.net
ls -ld /home/abdelaziz-smatti/portfolio
exit
```

Si `ls` indique que le dossier n'existe pas, depuis le terminal du Mac ouvert à la racine du projet :

```sh
scp -r livraison/portfolio abdelaziz-smatti@ssh-abdelaziz-smatti.alwaysdata.net:/home/abdelaziz-smatti/
```

Le mot de passe demandé est celui de l'utilisateur SSH ; rien ne s'affiche lors de la saisie, c'est normal. Ne pas transférer dans `www/` et ne pas supprimer `www/` : il reste disponible pour le retour arrière.

## 3. Préparer Python sur le serveur

Se connecter avec la commande `ssh` ci-dessus, puis exécuter sur le serveur :

```sh
cd /home/abdelaziz-smatti/portfolio
chmod 700 data
PYTHON_VERSION=3.13 python -m venv .venv
.venv/bin/python -m pip install --only-binary=:all: -r requirements.txt
.venv/bin/python -m unittest discover -s python -p 'test_*.py' -v
.venv/bin/python python/maj.py
```

`maj.py` doit annoncer cinq étapes réussies. Si une étape échoue, garder le site actuel actif et communiquer uniquement le nom de l'étape et l'erreur, sans données privées. La copie contient déjà les dernières actualités pour le premier affichage.

Sur alwaysdata, le binaire système conseillé est `python`, et la version peut être sélectionnée avec `PYTHON_VERSION`. Ne jamais copier le `.venv` du Mac sur le serveur Linux.

Source : [configuration Python](https://help.alwaysdata.com/en/docs/web-hosting/languages/python/configuration/).

## 4. Activer le site et HTTPS

Dans **Web > Sites > roue dentée** du site existant :

- Adresse : `abdelaziz-smatti.alwaysdata.net` (conserver).
- Type : **PHP**.
- Répertoire racine, partie modifiable : **`portfolio/public/`**.
- Chemin complet attendu : `/home/abdelaziz-smatti/portfolio/public/`.
- PHP : **8.6**, comme la version testée localement, si proposée ; minimum 8.2.
- `php.ini personnalisé` :

```ini
display_errors = Off
log_errors = On
expose_php = Off
post_max_size = 64K
```

Enregistrer après le transfert et la préparation réussie. Dans l'onglet **SSL**, activer **Forcer HTTPS**, puis enregistrer. Laisser le WAF de l'hébergeur activé.

Source : [forcer HTTPS](https://help.alwaysdata.com/en/docs/web-hosting/sites/ssl-tls/redirect-http-to-https/).

## 5. Mise à jour horaire

Dans **Avancé > Tâches planifiées**, ajouter une tâche de type **Commande** :

```sh
/home/abdelaziz-smatti/portfolio/.venv/bin/python /home/abdelaziz-smatti/portfolio/python/maj.py
```

Périodicité retenue : sélectionner **Syntaxe crontab** et saisir `0 * * * *` pour le début de chaque heure. Le champ numérique d'intervalle de cette interface a été signalé limité à 59 par l'utilisateur ; utiliser la syntaxe cron évite cette limite. Utilisateur SSH : `abdelaziz-smatti`. Aucune tâche n'est nécessaire sur le Mac. Le journal de l'orchestrateur est `data/maj.log`, hors du dossier public ; stdout et stderr restent disponibles dans le journal de la tâche alwaysdata. Vérifier une véritable exécution après le changement de fréquence : `5/5 étapes réussies` et `exit code: 0`.

Source : [tâches planifiées](https://help.alwaysdata.com/en/docs/web-hosting/tasks/).

## 6. Contrôles publics

- Les trois pages s'affichent et la navigation fonctionne sur ordinateur et mobile.
- `http://abdelaziz-smatti.alwaysdata.net` redirige vers HTTPS.
- `/sitemap.xml` contient les trois URL en HTTPS.
- `/data/messages.csv`, `/data/config.json`, `/src/functions.php` sont refusés (403 ou 404), sans afficher de fichier privé.
- Les boutons de contact ouvrent le client mail ; `/contact.php` doit répondre 404 en GET et en POST. Lors d’une mise à jour d’une ancienne version, retirer aussi l’ancien fichier `public/contact.php` sur le serveur après sauvegarde ; recopier les fichiers ne le supprime pas automatiquement. Ne pas toucher aux messages privés.
- Le filtre des sources RSS fonctionne. Aucun dépôt public n'était disponible à la dernière collecte du compte GitHub ; ne pas afficher de faux projets.
- Confirmer une exécution réelle de la tâche horaire et ses cinq étapes.

La page du formulaire a été retirée. Les éventuels anciens messages et rapports restent privés ; les fonctions pédagogiques conservent leurs protections et plafonds. Décider séparément de la conservation des données après traitement, sans suppression automatique.

## Retour arrière

Rétablir **`www/`** dans le répertoire racine du site. Conserver `portfolio/data/` si des messages y ont été reçus. Ne rien supprimer et ne pas désactiver HTTPS ou le WAF pour contourner un échec.
