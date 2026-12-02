"""Utilitaires communs : fichiers, texte et requêtes limitées à une par heure."""

import base64
import hashlib
import ipaddress
import json
import os
import re
import socket
import ssl
import sys
import tempfile
import time
from html.parser import HTMLParser
from pathlib import Path
from urllib.error import URLError
from urllib.parse import urlsplit
from urllib.request import HTTPRedirectHandler, HTTPSHandler, Request, build_opener

RACINE = Path(__file__).resolve().parent.parent
DATA = RACINE / "data"
USER_AGENT = "PortfolioAbdelazizSmatti/1.0 (G4 student project; hourly updates)"
TAILLE_MAX = 3 * 1024 * 1024


def lire_json(chemin, defaut=None):
    try:
        return json.loads(Path(chemin).read_text(encoding="utf-8"))
    except (OSError, ValueError):
        return defaut


def ecrire_texte(chemin, texte):
    """Écriture atomique : une interruption ne détruit pas l'ancien fichier."""
    chemin = Path(chemin)
    chemin.parent.mkdir(parents=True, exist_ok=True)
    temporaire = None
    try:
        with tempfile.NamedTemporaryFile(mode="w", encoding="utf-8", dir=chemin.parent,
                                         delete=False) as fichier:
            temporaire = Path(fichier.name)
            fichier.write(texte)
        os.replace(temporaire, chemin)
    finally:
        if temporaire is not None:
            temporaire.unlink(missing_ok=True)


def ecrire_json(chemin, donnees):
    ecrire_texte(chemin, json.dumps(donnees, ensure_ascii=False, indent=2) + "\n")


def resumer(texte, longueur=180):
    """Nettoie les espaces ; coupe à un mot si possible, ellipse comprise."""
    if not isinstance(texte, str):
        raise TypeError("Le texte doit être une chaîne.")
    if not isinstance(longueur, int) or longueur < 1:
        raise ValueError("La longueur doit être un entier positif.")
    texte = " ".join(texte.split())
    if len(texte) <= longueur:
        return texte
    coupe = texte[:longueur - 1].rstrip()
    if len(coupe) < len(texte) and not texte[len(coupe)].isspace() and " " in coupe:
        coupe = coupe.rsplit(" ", 1)[0]
    return coupe + "…"


class TexteHTML(HTMLParser):
    def __init__(self):
        super().__init__(convert_charrefs=True)
        self.morceaux = []
        self.ignore = 0

    def handle_starttag(self, tag, attrs):
        if tag in ("script", "style"):
            self.ignore += 1
        elif tag in ("br", "p", "div", "li") and not self.ignore:
            self.morceaux.append(" ")

    def handle_endtag(self, tag):
        if tag in ("script", "style"):
            self.ignore = max(0, self.ignore - 1)
        elif not self.ignore:
            self.morceaux.append(" ")

    def handle_data(self, data):
        if not self.ignore:
            self.morceaux.append(data)


def texte_sans_html(texte):
    parser = TexteHTML()
    parser.feed(texte or "")
    return " ".join("".join(parser.morceaux).split())


def url_https(url):
    if not isinstance(url, str) or re.search(r"[\s\x00-\x1f]", url):
        return False
    try:
        parties = urlsplit(url)
        return (parties.scheme == "https" and bool(parties.hostname)
                and not parties.username and not parties.password
                and parties.port in (None, 443))
    except ValueError:
        return False


def verifier_destination(url):
    """Le collecteur ne doit pas contacter le réseau privé ou la machine locale."""
    if not url_https(url):
        raise ValueError("Une URL HTTPS publique est requise.")
    host = urlsplit(url).hostname
    adresses = socket.getaddrinfo(host, 443, type=socket.SOCK_STREAM)
    if not adresses or any(not ipaddress.ip_address(a[4][0]).is_global for a in adresses):
        raise ValueError("La destination doit être publique.")


class RedirectionsPubliques(HTTPRedirectHandler):
    def redirect_request(self, req, fp, code, msg, headers, newurl):
        verifier_destination(newurl)
        return super().redirect_request(req, fp, code, msg, headers, newurl)


def contexte_tls():
    # L'installeur python.org sur macOS peut ne pas avoir installé ses certificats.
    # Utiliser alors le magasin système, en conservant toutes les vérifications TLS.
    certificats = ssl.get_default_verify_paths()
    if sys.platform == "darwin" and not certificats.cafile and not certificats.capath and not os.environ.get("SSL_CERT_FILE") and Path("/etc/ssl/cert.pem").is_file():
        return ssl.create_default_context(cafile="/etc/ssl/cert.pem")
    return ssl.create_default_context()


def telecharger(url, cache_dir=None):
    """Cache horaire des réponses ET des échecs pour respecter les éditeurs."""
    if not url_https(url):
        raise ValueError("Une URL HTTPS publique est requise.")
    cache_dir = Path(cache_dir) if cache_dir is not None else DATA / "cache"
    cle = hashlib.sha256(url.encode()).hexdigest()
    chemin = cache_dir / (cle + ".json")
    cache = lire_json(chemin, {})
    if isinstance(cache, dict) and time.time() - cache.get("date", 0) < 3600:
        if cache.get("erreur"):
            raise URLError("Source indisponible : nouvel essai après le délai d’une heure.")
        return base64.b64decode(cache["contenu"], validate=True)
    try:
        verifier_destination(url)
        requete = Request(url, headers={"User-Agent": USER_AGENT, "Accept": "application/json, application/rss+xml, application/xml, text/xml;q=0.9"})
        with build_opener(RedirectionsPubliques(), HTTPSHandler(context=contexte_tls())).open(requete, timeout=15) as reponse:
            contenu = reponse.read(TAILLE_MAX + 1)
        if len(contenu) > TAILLE_MAX:
            raise ValueError("Réponse trop volumineuse.")
    except (OSError, ValueError) as erreur:
        ecrire_json(chemin, {"date": time.time(), "erreur": True})
        raise erreur
    ecrire_json(chemin, {"date": time.time(), "contenu": base64.b64encode(contenu).decode("ascii")})
    return contenu
