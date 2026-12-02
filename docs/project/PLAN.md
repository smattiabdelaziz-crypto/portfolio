# V1 — cadrage validé le 2 décembre 2026

## Objectif
Créer depuis un dossier vide le portfolio B1 G4 d'Abdelaziz Smatti, conforme aux consignes transmises en conversation. Présenter son parcours réel et illustrer la séparation données Python / affichage PHP.

## Périmètre
Quatre pages responsive en français : accueil, projets GitHub, actualités RSS « Le Fil », contact. HTML/CSS/PHP sans framework, Python standard sauf Pillow. Identifiant confirmé : `smattiabdelaziz-crypto`. Pas de publication, modification de crontab, compte utilisateur, mail sortant ni bonus météo. Pas d'adresse détaillée, téléphone ou CV original téléchargeable.

## Livrables et ordre
T01 structure et documentation ; T02 pages et identité visuelle ; T03 RSS et utilitaires ; T04 GitHub ; T05 contact et rapport ; T06 sitemap, orchestration, vignettes ; T07 vérifications. Voir TASKS.md pour critères et dépendances.

## Definition of Done
- Tests Python : résumé, RSS, transformation GitHub, rapport, orchestration, sitemap et images.
- Syntaxe de tous les fichiers PHP ; réponses HTTP des quatre pages.
- Contact invalide refusé, contact valide conservé ; trois messages fictifs donnent un rapport de trois messages.
- Échappement HTML, URL sûres, protection CSRF et CSV, fichiers privés hors racine HTTP.
- Échec d'une source ou étape isolé ; cache réseau d'une heure.
- Exécution réseau réelle si autorisée/disponible ; vérifications visuelles seulement si outil de navigateur disponible.
- Diff/fichiers relus, absence de secrets et de données de test résiduelles.

## Risques et décisions
- Les données du CV sont personnelles : ne publier que les éléments utiles au parcours ; responsable : développeur.
- RSS/GitHub sont non fiables : limite de taille, HTTPS public, délais, échappement à l'affichage ; tests d'entrées hostiles.
- Le formulaire écrit des données privées : validation serveur, CSRF, limites de taille, verrouillage CSV, neutralisation des formules ; tests locaux fictifs.
- Les services externes peuvent échouer : cache et conservation des dernières données ; l'interface indique les états vides et dates réelles.
- Le squelette original n'a pas été fourni : signatures et tests créés à partir des exigences. Code explicable, fonctions courtes, prompts consignés.
- Retour arrière : aucun système existant ni données migrées ; retirer les fichiers créés suffit, en préservant les éventuels messages reçus.

## Limites de déploiement
Le serveur intégré PHP sert uniquement au développement. Avant une publication : hébergement PHP adapté, HTTPS, stockage privé protégé, politique de conservation et protection anti-abus à dimensionner. Toute publication nécessite un accord distinct.

## Extension alwaysdata — validée le 2 décembre 2026

Compte confirmé par captures : `abdelaziz-smatti`. Adresse : `https://abdelaziz-smatti.alwaysdata.net`. Racine actuelle : `/home/abdelaziz-smatti/www/`. Racine cible : `/home/abdelaziz-smatti/portfolio/public/`.

- T09 : préparer une livraison séparée, avec URL et sitemap HTTPS, données publiques utiles, sans messages, journaux, caches, environnement virtuel ni secrets. Adapter le formulaire à un usage hébergé et borner son stockage. Validation : contenu d'archive contrôlé, tests PHP/HTTP et tests de livraison.
- T10 : transfert par SSH/SFTP authentifié par l'utilisateur, préparation de Python 3.13/Pillow sur le serveur, puis modification de la racine et activation HTTPS. Validation : fichiers présents et quatre pages accessibles. Ne pas toucher à `www/` ; retour arrière en rétablissant la racine actuelle. Dépend de T09 et de l'accès utilisateur.
- T11 : tâche horaire dans l'administration alwaysdata et contrôles publics. Validation : commande exécutée, journal des cinq étapes, sitemap HTTPS, accès privé refusé, formulaire vérifié avec un message fictif identifié. Dépend de T10. Le premier déclenchement automatique reste à observer.

Protection proportionnée : les messages sont les données sensibles ; formulaires et flux sont non fiables. Conserver échappement, validation, CSRF, limites de champs, stockage privé et verrouillage ; ajouter plafond de stockage et limite globale de messages pour la publication. Authentification SSH faite dans le terminal de l'utilisateur, jamais dans la conversation. Comparer l'empreinte du serveur à celle affichée dans alwaysdata. Aucun compte d'hébergement connecté à l'assistant ; les opérations authentifiées et les réglages distants devront être effectués par l'utilisateur, avec des instructions préparées.
