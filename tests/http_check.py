"""Vérification HTTP isolée : copie temporaire, serveur éphémère, aucun vrai message."""

import http.cookiejar
import json
import re
import shutil
import socket
import subprocess
import tempfile
import time
from pathlib import Path
from urllib.error import HTTPError
from urllib.parse import urlencode
from urllib.request import HTTPCookieProcessor, Request, build_opener

RACINE = Path(__file__).resolve().parent.parent


def verifier(condition, message):
    if not condition:
        raise AssertionError(message)
    print("OK :", message)


def main():
    with tempfile.TemporaryDirectory(prefix="portfolio-http-") as dossier:
        copie = Path(dossier)
        for nom in ("public", "src"):
            shutil.copytree(RACINE / nom, copie / nom)
        (copie / "data").mkdir()
        shutil.copy(RACINE / "data" / "config.json", copie / "data" / "config.json")
        malveillant = '<script>alert("test")</script>'
        (copie / "data" / "articles.json").write_text(json.dumps({"articles": [{"titre": "Python " + malveillant, "url": "https://example.com/article", "source": "Source Test", "date": "2026-12-02T12:00:00Z", "resume": malveillant}, {"titre": "URL hostile", "url": "javascript:alert(1)", "source": "Autre", "date": "", "resume": ""}]}))
        (copie / "data" / "projets.json").write_text(json.dumps({"projets": [{"nom": malveillant, "url": "https://github.com/test/projet", "description": malveillant, "langage": "Python", "date": "2026-12-02T12:00:00Z"}]}))
        with socket.socket() as sock:
            sock.bind(("127.0.0.1", 0))
            port = sock.getsockname()[1]
        with (copie / "php-test.log").open("w+") as journal:
            serveur = subprocess.Popen(["php", "-S", f"127.0.0.1:{port}", "-t", str(copie / "public")], stdout=journal, stderr=journal)
            try:
                base = f"http://127.0.0.1:{port}"
                client = build_opener(HTTPCookieProcessor(http.cookiejar.CookieJar()))
                def requete(page, valeurs=None):
                    try:
                        reponse = client.open(Request(base + page, data=urlencode(valeurs).encode() if valeurs is not None else None), timeout=5)
                    except HTTPError as erreur:
                        reponse = erreur
                    return reponse.status, reponse.read().decode(), reponse.headers
                for _ in range(40):
                    if serveur.poll() is not None:
                        raise RuntimeError("Le serveur de test ne démarre pas.")
                    try:
                        requete("/index.php")
                        break
                    except OSError:
                        time.sleep(.1)
                for page in ("/index.php", "/projets.php", "/blog.php"):
                    code, html, headers = requete(page)
                    verifier(code == 200 and '<html lang="fr">' in html, "page " + page)
                    verifier('Content-Security-Policy' in headers, "CSP " + page)
                    verifier(malveillant not in html, "XSS échappé " + page)
                    verifier('href="mailto:smattiabdelaziz@gmail.com"' in html and '/contact.php' not in html, "contact e-mail sans lien obsolète " + page)
                    verifier('class="text-link" href="mailto:smattiabdelaziz@gmail.com">Me contacter par e-mail</a>' in html and 'Formulaire de contact' not in html, "contact e-mail en pied de page " + page)
                _, accueil, _ = requete("/index.php")
                verifier(accueil.count('href="mailto:smattiabdelaziz@gmail.com"') == 4, "quatre liens e-mail sur l'accueil")
                verifier(accueil.index('Baccalauréat général') < accueil.index('Au service de la vie locale'), 'bac avant expérience en mairie')
                verifier('<details class="parcours-more">' in accueil and all(t in accueil for t in ['Stage en animation jeunesse', 'Certification en espagnol', 'Diplôme national du brevet', 'Stage d’observation en bureau d’études']), 'complément de parcours repliable')
                _, projets, _ = requete("/projets.php")
                titres = re.findall(r'<article class="project-card">.*?<h2>(.*?)</h2>', projets, re.S)
                verifier(titres == ['tPlan', 'Outil de sourcing', 'Portfolio'], "trois projets dans l'ordre demandé")
                for nom, image in [('tPlan', 'tplan.png'), ('Outil de sourcing', 'sourcing.png'), ('Portfolio', 'portfolio.png')]:
                    verifier(f'alt="Interface de {nom}"' in projets and re.search(r'href="/img/projets/' + re.escape(image) + r'\?v=\d+"', projets), 'capture correcte, versionnée et agrandissement ' + nom)
                verifier('&lt;script&gt;' in projets, "dépôt GitHub hostile échappé et conservé séparément")
                fichier_projets = copie / 'data/projets.json'
                projets_importes = fichier_projets.read_bytes()
                fichier_projets.unlink()
                _, projets, _ = requete("/projets.php")
                verifier(re.findall(r'<article class="project-card">.*?<h2>(.*?)</h2>', projets, re.S) == titres, "sélection indépendante de la collecte GitHub")
                fichier_projets.write_bytes(projets_importes)
                configuration = copie / 'data/config.json'
                config = json.loads(configuration.read_text())
                configuration.write_text(json.dumps({**config, 'email': 'test@example.com\r\nBcc: autre@example.com'}))
                _, html, _ = requete("/index.php")
                verifier('href="mailto:' not in html and '/contact.php' not in html and f'class="text-link" href="{config["linkedin"]}">Discutons de votre projet</a>' in html, "e-mail invalide refusé et repli LinkedIn")
                configuration.write_text(json.dumps({**config, 'email': '', 'linkedin': 'javascript:alert(1)'}))
                _, html, _ = requete("/index.php")
                verifier('href="mailto:' not in html and 'href="javascript:' not in html and 'class="text-link" href="/index.php">Discutons de votre projet</a>' in html, "adresse absente et LinkedIn hostile : repli vers accueil")
                configuration.write_text(json.dumps(config))
                selection = [dict(p) for p in config['projets_selection']]
                selection[0]['capture'] = '../../data/config.json'
                selection[1]['capture'] = 'absente.png'
                configuration.write_text(json.dumps({**config, 'projets_selection': selection}))
                _, html, _ = requete('/projets.php')
                verifier('src="../../' not in html and 'href="/img/projets/absente.png"' not in html and html.count('class="project-art" aria-hidden="true"') == 2, 'capture absente ou chemin hostile : illustration de secours')
                configuration.write_text(json.dumps(config))
                code, html, _ = requete("/blog.php?source=Source%20Test")
                verifier('&lt;script&gt;' in html and "URL hostile" not in html, "filtre RSS et échappement")
                fichier_articles = copie / 'data/articles.json'
                articles_origine = fichier_articles.read_bytes()
                articles = [{'titre': titre, 'resume': '', 'source': 'Source Test', 'date': '', 'url': 'https://example.com/' + str(i)} for i, titre in enumerate(['Python', 'Jeux vidéo', 'ChatGPT', 'Kotlin', 'PHP', 'Nintendo', 'Recette de cuisine'])]
                fichier_articles.write_text(json.dumps({'articles': articles}))
                configuration.write_text(json.dumps({**config, 'avis_articles': [{'url': articles[0]['url'], 'texte': malveillant, 'valide': False}]}))
                _, html, _ = requete('/blog.php')
                verifier(html.count('<article class="article-row">') == 4 and 'Recette de cuisine' not in html, 'quatre lectures maximum et thèmes ciblés')
                verifier('article-opinion' not in html, 'avis non validé absent de la page publique')
                configuration.write_text(json.dumps({**config, 'avis_articles': [{'url': articles[0]['url'], 'texte': malveillant, 'valide': True}]}))
                _, html, _ = requete('/blog.php')
                verifier('article-opinion' in html and '&lt;script&gt;' in html and malveillant not in html, 'avis validé lié à son URL et échappé')
                articles[0]['url'] = 'https://example.com/nouveau'
                fichier_articles.write_text(json.dumps({'articles': articles}))
                _, html, _ = requete('/blog.php')
                verifier('article-opinion' not in html, 'aucun avis réattribué à un nouvel article')
                fichier_articles.write_bytes(articles_origine)
                configuration.write_text(json.dumps(config))
                code, html, _ = requete("/blog.php?source=Inconnue")
                verifier(code == 200 and "Aucun article" in html, "filtre inconnu")
                code, html, _ = requete("/blog.php?source[]=Source%20Test")
                verifier(code == 200 and '&lt;script&gt;' in html, "source non scalaire ignorée sans erreur")
                code, html, _ = requete("/blog.php?source=%3Cscript%3E")
                verifier(code == 200 and 'Aucun article' in html and '<script>' not in html, "source hostile sans injection")
                for valeurs in (None, {"nom": "Personne Test", "email": "test@example.com", "message": "Message fictif."}):
                    code, html, _ = requete("/contact.php", valeurs)
                    verifier(code == 404 and '<form' not in html, "ancienne page contact refusée en " + ("GET" if valeurs is None else "POST"))
                verifier(not (copie / "data/messages.csv").exists(), "aucun message créé via l'ancienne page")
                for page in ("/data/messages.csv", "/data/config.json", "/src/functions.php", "/src/models/donnees.php", "/src/controllers/blog.php", "/src/views/blog.php", "/../data/messages.csv"):
                    verifier(requete(page)[0] == 404, "fichier privé inaccessible " + page)
                journal.flush()
                journal.seek(0)
                logs = journal.read()
                verifier("PHP Warning" not in logs and "PHP Fatal" not in logs and "PHP Deprecated" not in logs, "absence d'erreurs PHP")
            finally:
                serveur.terminate()
                serveur.wait(timeout=5)


if __name__ == "__main__":
    main()
