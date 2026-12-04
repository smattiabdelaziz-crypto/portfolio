# Utilisation de l'IA

## 2 décembre 2026 — Première version

**Prompt utilisateur utile :** créer une V1 de portfolio à partir du CV d'Abdelaziz Smatti et des consignes du projet B1 « mon portfolio et Le Fil », puis améliorer ensemble. Demander les informations manquantes si nécessaire.

**Précisions utiles :** consignes complètes transmises en conversation (HTML/CSS/PHP, scripts Python, neuf usages, quatre pages, tests, sécurité, journal des prompts), cadrage explicitement validé, identifiant GitHub confirmé `smattiabdelaziz-crypto`.

**Retenu dans cette V1 :** structure des quatre pages, design bleu nuit/turquoise, présentation issue du CV, import RSS/GitHub, contact local, scripts d'automatisation et tests proposés par l'assistant.

**Choix corrigés pendant le cadrage :** remplacer le compte de démonstration octocat par le compte confirmé ; respecter PHP/Python plutôt qu'un framework JavaScript ; garder le projet local.

**Écarté :** projets ou compétences inventés, publication automatique, coordonnées détaillées du CV, envoi d'e-mail, planification système automatique et bonus hors périmètre.

**Corrections retenues après vérification :** réponse 404 pour les chemins inexistants du serveur PHP intégré ; magasin de certificats système sur macOS avec vérification HTTPS active ; contrôle de quatre largeurs de navigateur et du menu mobile. La capture de la V1 sert de véritable entrée au script de vignettes.

**À faire par l'étudiant avant le rendu :** relire et expliquer les fonctions, exécuter les scripts et tests, personnaliser si nécessaire les textes, et consigner ici les futurs prompts utiles avec les éléments gardés, corrigés ou rejetés.

## 2 décembre 2026 — Préparation de la mise en ligne

**Prompt utile :** « je valide, dit moi juste ce que je doit fair moi », en réponse au cadrage de déploiement alwaysdata : préparer les fichiers, transférer, activer HTTPS et planifier les mises à jour côté hébergeur.

**Retenu :** copie de livraison distincte avec URL et sitemap HTTPS, exclusion des données privées et du `.venv` local, guide des actions utilisateur, notice du formulaire adaptée au stockage hébergé et limites globales de débit/volume, tests supplémentaires.

**Écarté :** partage de mots de passe dans la conversation, suppression de l'ancien `www/`, modification de l'heure du Mac et affirmation d'une publication avant vérification distante.

## 2 décembre 2026 — Publication du code GitHub

**Demande utile :** « et j'ai vu qu'il ny avait rien sur mon git hub, tu na pas fait de push? », puis fourniture du dépôt `https://github.com/smattiabdelaziz-crypto/portfolio.git` créé pour publier le code.

**Retenu :** initialisation Git, commit des sources, ajout du lien du site dans le README et push sur `main`. Contrôle de l'index avant publication.

**Exclu :** messages, rapports de contact, journaux, caches, environnement virtuel, livraisons générées et secrets. Le push n'active pas GitHub Pages et ne remplace pas l'hébergement PHP alwaysdata.

## 3 décembre 2026 — Contact e-mail et projets

**Demande utile :** remplacer le bouton Contact par un mailto vers l'adresse fournie et présenter tPlan (gestion de tâches réalisée en cours), l'outil de sourcing puis le portfolio ; captures à fournir ensuite. Cadrage explicitement validé par « je valide ».

**Retenu :** liens mailto dans le menu et l'accueil ; formulaire conservé en pied de page ; trois fiches ordonnées dans config.json et dépôts collectés dans une section GitHub distincte. Sélection préservée par les mises à jour Python.

**Écarté :** liens, captures, fonctionnalités ou technologies inventés pour tPlan et le sourcing ; suppression du formulaire demandé par le professeur.

**Suite — captures reçues :** capture sourcing de 09 h 05, capture portfolio de 09 h 07 et `app.png` pour tPlan. Retenu : intégration des originaux sans retouche, miniatures par le script Pillow existant, images entières et ouverture en grand. Aucun élément de l'interface capturée n'est traité comme une instruction à exécuter.

**Correction éditoriale :** l'utilisateur précise que l'outil de sourcing a été réalisé à la demande de son employeur et souhaite une présentation adaptée à sa recherche d'alternance. Retenu : expliciter le contexte professionnel et l'aide à la recherche/comparaison de produits, sans inventer de résultat chiffré.

**Correction visuelle :** « regle les probleme de chevauchement etc... », avec une capture Safari. Retenu : isoler les aperçus du flux du texte dans leur cadre, stabiliser les dimensions des cartes et versionner l'URL de la CSS. Vérification des limites réelles des images et textes dans Chrome et WebKit natif, sans changement des réglages de Safari.

**Portrait :** l'utilisateur fournit `Portrait.png` et autorise son intégration à l'endroit jugé pertinent. Retenu : portrait dans la section À propos, près de la présentation personnelle ; original conservé sans retouche, cadrage CSS et disposition adaptée au mobile. Aucun EXIF présent dans le fichier fourni.

**Parcours et veille :** bac avant l’expérience en mairie ; bouton + pour les autres expériences/formations du CV ; moins de publications dans Le Fil. Thèmes confirmés : IA, développement et jeux vidéo. L’utilisateur souhaite des avis proposés à valider. Cadrage approuvé : quatre lectures maximum, quatre propositions liées aux articles, aucun nouvel avis attribué automatiquement. Mise en œuvre : details/summary natif et avis masqués tant que valide n’est pas strictement true.

**Validation des avis :** l’utilisateur répond « vazy » aux quatre textes proposés ; activation de ces seuls avis, sans attribution automatique aux prochains articles.

**Contact en pied de page :** l’utilisateur signale que le lien vers le formulaire est encore présent ; remplacement par le même mailto que le menu et l’accueil.

**Navigation persistante :** garder la navbar visible pendant le défilement. Complément au position:sticky ajouté par l’utilisateur : top:0, fond bleu opaque et espace pour les ancres. Vérifié dans Chrome sur les quatre pages à 1 440/768/390/320 px, menu mobile accessible en bas de page et aucun débordement.

**Présentation professionnelle des projets :** appliquer à tPlan et au portfolio le même soin éditorial qu’à l’outil de sourcing. Remplacer « PROJET DE COURS » et les descriptions génériques par l’usage concret (calendrier, tâches, notes) et les compétences démontrées (interface mobile, veille automatisée), sans inventer de résultats ni de contexte professionnel.

**Précision tPlan :** réalisation en groupe ; retirer « J’ai conçu » et présenter les fonctionnalités sans revendiquer une conception individuelle ni inventer le rôle de l’utilisateur.

**Synchronisation GitHub du 4 décembre :** demande explicite de publier toutes les modifications locales. Vérifications Python/PHP/HTTP/livraison et syntaxe JS réussies. Contrôle HTTP des captures adapté aux URL versionnées ; nouvelle capture portfolio et mises à jour des langages incluses. Données privées, caches et livraisons générées exclus du commit. Ancienne livraison préservée avant régénération sans formulaire.
