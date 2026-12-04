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

## Contact e-mail et sélection de projets — validé le 3 décembre 2026

T13 : mettre l'adresse e-mail fournie dans la configuration, faire ouvrir le client mail par le bouton du menu et les deux liens de contact de l'accueil ; conserver le formulaire pédagogique via un lien en pied de page. T14, après T13 : afficher tPlan, Outil de sourcing et Portfolio dans cet ordre, avec les descriptions confirmées et sans lien inventé ; garder les dépôts importés dans une section GitHub distincte. La sélection doit survivre aux mises à jour Python ; elle est donc dans config.json et non projets.json. Les captures seront ajoutées quand l'utilisateur les aura fournies.

Validation : syntaxe PHP, HTTP des quatre pages, liens mailto et formulaire accessibles, trois fiches dans l'ordre demandé, échappement des données GitHub et diff ciblé. Pas de dépendance ni changement des scripts de collecte, de l'API ou du stockage des messages. Adresse validée avant création du mailto, sorties échappées avec e(). La livraison locale pourra être régénérée ; aucune mise à jour distante n'est affirmée sans preuve de transfert.

## Parcours et veille personnelle — cadrage validé le 3 décembre 2026

T16 : placer le bac avant l’expérience municipale et révéler quatre autres entrées du CV via un bouton + natif, utilisable au clavier. T17 : limiter l’affichage du Fil à quatre articles par filtre, avec mots-clés IA, développement et jeux vidéo, sources et dates conservées. T18 : préparer quatre avis liés aux URL des articles ; affichage entre guillemets uniquement après validation explicite de chaque proposition. Les futurs articles ne reçoivent aucun avis automatiquement.

Vérifications : syntaxe PHP, tests HTTP isolés (ordre, limite, thèmes, avis non validés masqués, échappement et association par URL), collecte Python existante, navigateur aux largeurs 1 440/768/390/320 px et ouverture du parcours au clavier. Aucune dépendance, modification du formulaire ou donnée privée supplémentaire. Les avis utilisent la configuration et l’échappement existants ; retour arrière par restauration des fichiers modifiés, sans toucher aux messages. Publication des avis encore soumise à l’utilisateur.

## Nettoyage et retrait du formulaire — validé le 3 décembre 2026

T19 : aérer les pages PHP, les gabarits partagés, la CSS et le JavaScript sans modifier le rendu ni la suppression utilisateur de la légende de l'accueil. T20 : supprimer `public/contact.php`, ses styles exclusifs, son URL du sitemap et les références actives ; conserver messages privés, fonctions pédagogiques et rapport Python. Une adresse e-mail invalide doit proposer le lien LinkedIn validé, ou l'accueil si ce lien manque. T21 : adapter les contrôles HTTP, sitemap et livraison, actualiser la documentation et vérifier le diff.

Critères : trois pages accessibles, liens mailto valides, ancienne page refusée en GET/POST sans écriture de message, données échappées et données privées inaccessibles. Vérifications : syntaxe PHP/JS, tests Python, contrôles PHP/HTTP et archive sur copie temporaire. Risques : espaces significatifs dans les éléments en ligne (à préserver), liens obsolètes et copie de livraison ancienne. Aucune dépendance, publication, migration ou suppression de données privées ; retour arrière par restauration des seuls fichiers de code concernés.

## Séparation MVC — validée le 4 décembre 2026

Objectif : retirer des vues la lecture JSON, les filtres métier, la préparation des images et le traitement HTTP. Conserver les trois URL, le rendu et les scripts Python, sans framework ni dépendance. public/ reste la seule racine HTTP.

- T22 : modèles dans src/models/ pour données, configuration, articles et projets. Critère : lecture et filtrage hors vues.
- T23 (après T22) : contrôleurs dans src/controllers/, entrées public/*.php courtes. Critère : requêtes, source sélectionnée, réponses et 404 gérées avant affichage.
- T24 (après T23) : vues dans src/views/, en-tête, pied de page et 404 séparés. Critère : affichage seulement (boucles, conditions, échappement, formats), rendu préservé.
- T25 (après T24) : tests et documentation synchronisés. Critère : syntaxe PHP, contrôles PHP/HTTP, tests Python et livraison sur copie temporaire réussis ; comparaison HTML avant/après et diff relu.

Risques : chemins déplacés, changement du filtrage, perte de protections. Entrées non fiables : paramètres GET et JSON RSS/GitHub/configuration. Conserver validation des URL et des chemins d'images, échappement HTML, en-têtes HTTP et refus des chemins inconnus ; contrôler sources inconnues, tableaux GET, liens hostiles et fichiers privés inaccessibles. Les messages privés ne sont ni lus ni migrés. Aucun déploiement. Retour arrière : restaurer seulement les fichiers de code concernés, sans toucher aux données.
