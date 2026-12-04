# Suivi V1

T01 — Structure et suivi — Terminée — Dépendances : aucune
Livrable : configuration, AGENTS.md, plan et index. Validation : structure conforme au cadrage.

T02 — Portfolio — Terminée — Dépendances : T01
Livrable : quatre pages, styles et navigation responsive. Validation : présentation fidèle au CV et navigation fonctionnelle.

T03 — Actualités — Terminée — Dépendances : T02
Livrable : outils.py, flux_rss.py, tests et blog. Validation : tri, résumé, dédoublonnage, filtre et panne isolée.

T04 — GitHub — Terminée — Dépendances : T03
Livrable : import des dépôts de smattiabdelaziz-crypto. Validation : pas de forks, liens publics valides.

T05 — Contact — Terminée — Dépendances : T04
Livrable : formulaire validé et rapport. Validation : erreurs affichées, CSV privé, rapport exact pour trois messages fictifs.

T06 — Automatisation — Terminée — Dépendances : T05
Livrable : sitemap, orchestrateur, vignettes. Validation : quatre URL, étape défaillante isolée, journal, images de largeur maximale 400 px.

T07 — Vérification — Terminée — Dépendances : T06
Livrable : résultats des contrôles et guide. Validation : tests, syntaxe PHP, HTTP et contrôles de sécurité proportionnés ; limites explicites.

## Résultats observés le 2 décembre 2026

- `.venv/bin/python -m unittest discover -s python -p 'test_*.py' -v` : 16 tests réussis, dont les cinq tests RSS. Vérifications de résumé, fichiers, cache, TLS, panne isolée, GitHub, rapport de trois messages, sitemap, orchestration et vignettes.
- `php tests/contact_check.php` : 16 contrôles réussis, données fictives temporaires uniquement.
- `python3 tests/http_check.py` : 24 contrôles réussis sur une copie temporaire. Quatre réponses HTTP 200, CSP, échappement, filtres, refus CSRF/entrée invalide, enregistrement et redirection, limitation par session, quatre accès privés refusés (404), aucun avertissement PHP.
- `find public src tests -name '*.php' -exec php -l {} \;` : les huit fichiers passent ; `src/header.php` revérifié après le traitement 404.
- `node --check public/app.js` : syntaxe valide.
- `.venv/bin/python python/maj.py` : 5/5 étapes réussies. 50 entrées reçues des trois flux, neuf articles sélectionnés ; aucun dépôt public retourné pour le compte confirmé. Deuxième exécution via cache sans nouvel appel aux sources.
- Configuration RSS temporaire contenant une vraie URL inexistante : source ignorée, neuf articles des autres sources conservés. Configuration de travail inchangée.
- Chrome local : quatre pages contrôlées à 1 440, 768, 390 et 320 px ; aucun débordement horizontal. Menu mobile ouvert puis fermé avec Échap ; filtre RSS vérifié avec les vraies données. Captures ordinateur/mobile inspectées.
- Capture réelle conservée dans `public/img/projets/portfolio.png` ; vignette générée de 400 × 278 px, sans EXIF.
- Relecture des fichiers créés et recherche ciblée de constructions dangereuses : aucun secret ajouté, aucun message de test dans les données de travail. Aucun historique Git préexistant (dossier initialement vide et non versionné).

## Limites assumées

Pas de publication, de crontab installée ou d'e-mail envoyé. Le contact est un exercice local ; sa limitation par session ne remplace pas une protection globale de production. Aucune capture de projet GitHub fournie et aucun dépôt public disponible au moment de la collecte. Compatibilité exécutée sur PHP 8.6 et Python 3.13/macOS ; PHP 8.2, Python 3.12 et Windows non exécutés. Les tests originaux du professeur n'étaient pas disponibles. Contrôles de sécurité ciblés, sans prétendre à un audit exhaustif. Les processus d'aperçu et de navigateur de vérification sont arrêtés à la fin ; relancer la commande du README pour consulter le site.

## Suite demandée le 2 décembre 2026

T08 — Planification horaire locale autorisée — Bloquée — Dépendances : T06
L'utilisateur autorise une tâche horaire, sans modification de l'heure du Mac. Lecture de la crontab : aucune tâche existante. Commande du projet exécutée avec `/bin/sh` et un environnement réduit : 5/5 étapes réussies. Installation avec `crontab -` refusée par le système (retour non nul) ; installation non confirmée. Aucune modification de l'horloge, du fuseau ou des protections de macOS. Aucun déclenchement réel par cron observé.

Hébergement : l'utilisateur privilégie un lien public et n'a pas de compte d'hébergement. Proposition étudiée : offre gratuite alwaysdata (PHP, Python, HTTPS et tâches planifiées), à sélectionner avec l'utilisateur. Aucune inscription ni publication effectuée. La planification sur l'hébergeur permettrait d'actualiser le site sans dépendre du Mac. Aucun dossier de départ fourni par le professeur, confirmé par l'utilisateur ; aucun projet personnel existant, le portfolio peut devenir son premier dépôt.

## Déploiement alwaysdata — cadrage explicitement validé

T09 — Préparer la livraison et le formulaire hébergé — Terminée — Dépendances : T07
Livrable : dossier et ZIP séparés, URL/sitemap HTTPS, instructions, protections bornées du contact. Validation : tests et inspection de l'archive, aucune donnée privée incluse.

T10 — Transfert et configuration du site — Terminée — Dépendances : T09, connexion utilisateur
Livrable : `/home/abdelaziz-smatti/portfolio/`, racine `portfolio/public/`, PHP et HTTPS. Validation : quatre pages publiques et retour arrière conservé.

T11 — Automatisation distante et vérification — À vérifier — Dépendances : T10
Livrable : tâche horaire alwaysdata. Validation : exécution des cinq étapes, journal et contrôles publics ; premier déclenchement automatique à observer.

T12 — Publier le code sur GitHub — Terminée — Dépendances : T07, dépôt fourni par l'utilisateur
Livrable : dépôt public `https://github.com/smattiabdelaziz-crypto/portfolio`, branche principale et code source versionné. Validation : dépôt distant initialement vide, fichiers privés/générés exclus, contenu du commit relu, push accepté et SHA distante identique au commit local. Publication explicitement demandée via le lien du dépôt, après l'échange sur le push.

Premier commit source : `3a35588`, 36 fichiers. Push de `main` accepté par GitHub avec suivi `origin/main`. Relecture de l'index : aucune donnée de contact, cache, journal, environnement virtuel ou livraison ; recherche ciblée de clés privées et jetons sans détection. Aucun hook actif. README lié au site public. Les vérifications fonctionnelles précédentes restent applicables : pas de modification du code d'application lors de cette publication.

## Évolution du 3 décembre 2026 — cadrage validé

T13 — Contact par e-mail — Terminée — Dépendances : T07
Livrable : mailto vers l'adresse fournie sur le bouton du menu et les deux liens de l'accueil ; formulaire accessible en pied de page. Validation : HTTP, liens exacts et formulaire toujours fonctionnel.

T14 — Sélection des trois projets — Terminée — Dépendances : T13
Livrable : tPlan, Outil de sourcing, Portfolio dans cet ordre ; dépôts GitHub conservés séparément ; aucune capture ou URL inventée. Validation : trois fiches présentes même sans import GitHub, échappement des dépôts, collecte inchangée et livraison contrôlée. Captures utilisateur encore attendues pour l'étape visuelle suivante.

T15 — Intégrer les captures fournies — Terminée — Dépendances : T14, captures reçues le 3 décembre
Livrable : tPlan (`app.png`), sourcing (capture de 09 h 05) et portfolio (capture de 09 h 07), images entières cliquables et miniatures via le script existant. Validation : correspondances exactes, chargement des trois images, absence de débordement, refus des chemins non autorisés et repli si une capture manque. Étape déjà prévue dans le cadrage T14, exécutée après réception des fichiers.

Vérifications T15 : trois miniatures générées par Pillow ; syntaxe PHP et diff vérifiés ; 41 contrôles HTTP isolés réussis, dont images associées à chaque fiche et repli pour capture absente/chemin invalide. Les sources adaptatives permettent au navigateur de choisir entre miniature et original pour la netteté, sans recadrage (`object-fit: contain`). Rendu contrôlé dans Chrome aux largeurs 1 440, 768, 390 et 320 px ; captures ordinateur/mobile inspectées. Livraison sans données privées régénérée ; paquet de mise à jour enrichi des trois originaux et des trois miniatures. Transfert sur alwaysdata encore à effectuer par l'utilisateur avec son authentification SSH.

Correctif visuel du 3 décembre, signalé par capture de 09 h 18 : les aperçus pouvaient recouvrir le corps des fiches dans Safari. Patch limité à la CSS des cartes et au lien de styles : cadre non réductible, image positionnée dans ce cadre avec débordement masqué, texte autorisé à revenir à la ligne, URL CSS versionnée par sa date de modification. Styles local et distant comparés avant correction : identiques. Vérifications : 41 contrôles HTTP, syntaxe de l'en-tête PHP, diff sans erreur ; géométrie des trois cartes vérifiée dans Chrome (1 440/768/390/320 px) et dans une WKWebView WebKit native (1 440/1 024/768/390/320 px), images contenues et texte séparé à chaque largeur. L'automatisation Safari n'était pas activée et n'a pas été activée pour le test ; aucune protection du navigateur modifiée. Mise à jour distante des seuls `public/style.css` et `src/header.php` encore nécessaire.

Portrait fourni et autorisé le 3 décembre : intégré dans À propos, à côté du titre sur ordinateur et au-dessus sur mobile. Original PNG conservé à l'identique, sans EXIF dans le fichier fourni ; présentation de 144 × 192 px avec cadrage CSS, texte alternatif et chargement différé. Vérifications : syntaxe PHP, diff, chargement de l'image et séparation du titre, aucun débordement dans Chrome (1 440/768/390/320 px) et WebKit natif (1 440/1 024/768/390/320 px). Captures de la section sur ordinateur/mobile inspectées. Mise à jour du site à transférer par l'utilisateur ; aucune mise à jour distante affirmée avant transfert.

Vérifications T13/T14 : syntaxe des sept fichiers PHP d'application, `git diff --check`, 37 contrôles HTTP isolés et contrôle de livraison réussis. Chrome : quatre pages aux largeurs 1 440, 768, 390 et 320 px, aucun débordement ; menu mobile et filtre RSS vérifiés. Captures de la page Projets ordinateur/mobile inspectées. Aucun message réel touché et aucun script de collecte modifié. Pied de page autorisé à revenir à la ligne pour le lien supplémentaire.

Mise à jour alwaysdata : authentification SSH non interactive indisponible (clé non configurée, mot de passe utilisateur nécessaire). Un paquet limité à six fichiers est préparé dans `livraison/mise-a-jour-contact-projets/` : trois fichiers publics, en-tête/pied de page et configuration HTTPS. Aucun CSV, rapport, cache ou journal à transférer. Transfert par l'utilisateur encore nécessaire ; le rendu distant n'est pas annoncé à jour. Les captures des applications sont attendues avant l'étape visuelle suivante.

### Vérifications de la préparation

- 16 tests Python et syntaxe des huit fichiers PHP : réussis.
- `php tests/contact_check.php` : 27 contrôles réussis, dont limite globale de dix messages/minute, plafond de 1 Mio et refus d'une écriture qui dépasserait ce plafond. Aucun message réel touché.
- `python3 tests/http_check.py` : 24 contrôles réussis avec une copie temporaire.
- `python3 tests/livraison_check.py` : archive contrôlée, chemins bornés, aucun message/rapport/journal/cache/venv, configuration locale inchangée et sitemap à quatre URL HTTPS.
- Dossier généré : `livraison/portfolio/` ; archive : `livraison/portfolio-alwaysdata.zip`. L'adresse locale de travail reste `http://localhost:8000`.
- L'assistant n'a pas d'accès alwaysdata authentifié ; recherche de plugin dédiée sans résultat. L'utilisateur effectue les opérations SSH et les réglages distants.
- Les directives Apache `.htaccess`, les réglages HTTPS, le cookie Secure derrière le proxy, la version Python distante et la tâche horaire devront être vérifiés sur l'hébergeur. Le serveur PHP intégré ne teste pas `.htaccess`.

### Avancement distant observé sur les captures utilisateur

- 15 h 27 : connexion SSH réussie après correction du mot de passe utilisateur, sans communication du secret.
- 15 h 29 : transfert SCP terminé, fichiers affichés à 100 % et retour au terminal du Mac.
- 15 h 30 : préparation Python distante réussie ; 16 tests passent, puis `maj.py` termine avec 5/5 étapes réussies. 11 articles sélectionnés, aucun dépôt public hors forks, rapport de zéro message, quatre pages dans le sitemap et une vignette.
- Activation de `portfolio/public/`, PHP, HTTPS, tâche horaire et contrôles publics encore en attente. Le plafond POST conseillé est de 64 Kio pour permettre un message de 3 000 caractères Unicode même après encodage du formulaire.

### Vérification après activation publique

Accueil confirmé par capture utilisateur à 15 h 42, puis contrôles HTTP réels : quatre pages HTTPS 200 avec CSP ; sitemap de quatre URL HTTPS ; redirection HTTP vers HTTPS ; accès HEAD à `data/messages.csv`, `data/config.json` et `src/functions.php` refusés (404), README d'image refusé (403) ; cookie de session Secure/HttpOnly/SameSite=Lax. Formulaire invalide refusé (422) et un message fictif identifié accepté avec confirmation après redirection. Ce message technique reste dans le CSV distant jusqu'à son traitement/suppression par le propriétaire ; aucune donnée personnelle réelle utilisée ou affichée.

T10 est vérifiée. La tâche distante alwaysdata n° 41012 est créée et active. La commande utilise les chemins absolus du Python du venv et de `python/maj.py`, sans dépendre d'une syntaxe de shell ; répertoire de travail demandé : `portfolio/`. Les traces sont conservées dans `data/maj.log` et dans le journal de l'hébergeur.

À 15 h 49, la fréquence affichée était initialement d'une minute. Après correction guidée, la capture de 15 h 54 confirme `0 * * * *` et la tâche non suspendue. Les journaux communiqués à 15 h 55 prouvent des exécutions automatiques à 15 h 49, 15 h 50, 15 h 51 et 15 h 52, toutes avec cinq étapes réussies et code de sortie 0. Le rapport traite le message fictif de validation, les quatre pages du sitemap et une vignette ; 11 articles sont sélectionnés et aucun dépôt GitHub public disponible. Ces exécutions précèdent la correction horaire. T11 reste `À vérifier` uniquement pour l'observation du premier déclenchement suivant le réglage `0 * * * *` ; aucune nouvelle modification n'est nécessaire à ce stade.

## Parcours et Fil — 3 décembre 2026

T16 — Parcours et bouton + — Terminée — Dépendances : cadrage validé
Bac avant mairie ; quatre entrées supplémentaires du CV dans un élément details/summary natif. Ordre, contenu, ouverture au clavier et absence de débordement vérifiés.

T17 — Quatre lectures sur les thèmes choisis — Terminée — Dépendances : T16
Affichage limité après filtrage par source ; mots-clés IA/développement/jeux vidéo communs à la collecte et à l’affichage. Dates conservées. Nouvelle collecte tentée mais réseau indisponible : données précédentes préservées, aucune actualisation prétendue. Aucun article de jeux vidéo dans la sélection enregistrée actuelle ; les prochains flux pourront en fournir.

T18 — Avis proposés et validation explicite — Terminée — Dépendances : T17, validation utilisateur des quatre textes
Quatre textes explicitement validés par l’utilisateur (« vazy »), activés dans config.json. Rendu PHP vérifié : quatre avis affichés, textes exacts et aucune erreur. Tests de refus implicite, échappement et absence de réattribution à un nouvel article déjà réussis. Transfert alwaysdata encore nécessaire pour mettre à jour le site distant.

Vérifications : 16 tests Python et 47 contrôles HTTP isolés réussis ; syntaxe PHP et diff vérifiés. Chrome : quatre pages aux largeurs 1 440/768/390/320 px, parcours ouvert au clavier et sans débordement. Pas de déploiement distant effectué.

Correction demandée du pied de page : remplacement du lien « Formulaire de contact » par « Me contacter par e-mail », avec le mailto validé partagé. La page pédagogique reste dans le dépôt, sans lien public vers elle lorsque l’adresse est valide. Modification CSS utilisateur préexistante laissée intacte.
Vérifications du correctif : syntaxe PHP, 47 contrôles HTTP isolés et diff réussis ; footer actualisé dans le paquet ciblé. Transfert distant encore nécessaire.

## Nettoyage validé le 3 décembre 2026

T19 — Espaces et retours à la ligne — Terminée — Dépendances : aucune
Livrable : pages PHP, gabarits, CSS et JS lisibles. Validation : structure et contenu préservés, syntaxe valide, modification utilisateur conservée.

T20 — Retirer la page contact — Terminée — Dépendances : T19
Livrable : trois pages, mailto et repli LinkedIn, sitemap cohérent. Validation : aucun lien actif vers l'ancienne page, GET/POST refusés et données privées préservées.

T21 — Vérifier et documenter — Terminée — Dépendances : T20
Livrable : tests adaptés et documentation courante synchronisée. Validation : tests Python/PHP/HTTP/livraison, syntaxe PHP/JS et diff relu.

Vérifications T19–T21 : 16 tests Python et 27 contrôles PHP de stockage pédagogique réussis ; 41 contrôles HTTP isolés réussis, dont mailto, replis sûrs, ancienne page refusée en GET/POST et données privées inaccessibles. Syntaxe des sept fichiers PHP restants (tests inclus), JavaScript et `git diff --check` valides. Sitemap local régénéré avec trois URL. Archive contrôlée sur une copie temporaire neuve : trois pages, aucun contact.php ni donnée privée ; anciennes livraisons locales préservées. Comparaison avant/après des trois HTML rendus : mêmes balises, attributs et textes, sauf la mention volontaire « Trois pages » et la version du fichier CSS. Tokens CSS préservés hors règles du formulaire, JavaScript inchangé hors espaces. Suppression utilisateur de la légende préservée. Aucun contrôle visuel dans un navigateur ni déploiement distant effectué ; l’ancien contact.php devra aussi être retiré du serveur lors du prochain transfert, comme précisé dans le guide.

## Séparation MVC — 4 décembre 2026

T22 — Modèles et préparation des données — Terminée — Dépendances : cadrage validé
Livrable et critère : Lectures JSON et filtres métier hors vues.

T23 — Contrôleurs et entrées publiques — Terminée — Dépendances : T22
Livrable et critère : Trois URL et traitement du filtre source conservés.

T24 — Vues et gabarits séparés — Terminée — Dépendances : T23
Livrable et critère : Affichage sans accès aux fichiers ni traitement HTTP ; rendu conservé.

T25 — Vérifications et documentation — Terminée — Dépendances : T24
Livrable et critère : Syntaxe, tests PHP/Python/HTTP, livraison et comparaison HTML vérifiés.

Vérifications T22–T25 : syntaxe des vingt fichiers PHP (tests inclus) valide ; 46 contrôles HTTP isolés et 27 contrôles PHP réussis ; 16 tests Python réussis avec .venv/bin/python (Pillow absent du Python système). Le serveur HTTP éphémère a nécessité une exécution hors sandbox, qui interdit l'ouverture du port local. Archive vérifiée sur copie temporaire : tous les fichiers MVC inclus, anciennes vues retirées, aucune donnée privée. Comparaison des trois pages avant/après : HTML identique hors espaces entre balises. Protections HTTP, échappement, URL et captures sûres, sources malformées et accès aux fichiers privés vérifiés. Documentation et index synchronisés ; diff relu et git diff --check valide. Aucun contrôle visuel dans un navigateur ni déploiement distant effectué ; CSS et JavaScript inchangés.
