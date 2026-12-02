"""Génère les URL des quatre pages, sans les données privées."""

from urllib.parse import urlsplit
from xml.etree import ElementTree as ET

from outils import DATA, RACINE, ecrire_texte, lire_json

PAGES = ("index.php", "projets.php", "blog.php", "contact.php")


def generer_sitemap(base):
    parties = urlsplit(base)
    if parties.scheme not in ("https", "http") or not parties.hostname or parties.username or parties.query or parties.fragment:
        raise ValueError("site_url doit être une URL HTTP(S) sans identifiants, paramètres ou fragment.")
    if parties.scheme == "http" and parties.hostname not in ("localhost", "127.0.0.1", "::1"):
        raise ValueError("HTTPS est requis hors du développement local.")
    namespace = "http://www.sitemaps.org/schemas/sitemap/0.9"
    ET.register_namespace("", namespace)
    racine = ET.Element(f"{{{namespace}}}urlset")
    for page in PAGES:
        url = ET.SubElement(racine, f"{{{namespace}}}url")
        ET.SubElement(url, f"{{{namespace}}}loc").text = base.rstrip("/") + "/" + page
    ET.indent(racine)
    return '<?xml version="1.0" encoding="UTF-8"?>\n' + ET.tostring(racine, encoding="unicode") + "\n"


def main():
    config = lire_json(DATA / "config.json", {})
    ecrire_texte(RACINE / "public" / "sitemap.xml", generer_sitemap(config.get("site_url", "")))
    print("Sitemap : 4 pages générées")


if __name__ == "__main__":
    main()
