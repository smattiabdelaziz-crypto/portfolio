"""Collecte des flux RSS : XML -> dictionnaires -> articles.json."""

from datetime import datetime, timezone
from email.utils import parsedate_to_datetime
from urllib.parse import parse_qsl, urlencode, urlsplit, urlunsplit
from xml.etree import ElementTree as ET

from outils import DATA, ecrire_json, lire_json, resumer, telecharger, texte_sans_html, url_https


def normaliser_date(date):
    if not date:
        return ""
    try:
        try:
            valeur = parsedate_to_datetime(date)
        except (ValueError, TypeError):
            valeur = datetime.fromisoformat(date.replace("Z", "+00:00"))
        if valeur.tzinfo is None:
            valeur = valeur.replace(tzinfo=timezone.utc)
        return valeur.astimezone(timezone.utc).isoformat()
    except (ValueError, TypeError, OverflowError):
        return ""


def analyser_flux(xml, source):
    # ElementTree n'effectue pas de requêtes externes ; refuser aussi les DTD.
    if b"<!DOCTYPE" in xml.upper() or b"<!ENTITY" in xml.upper():
        raise ValueError("Les déclarations DTD ne sont pas acceptées.")
    racine = ET.fromstring(xml)
    articles = []
    for item in racine.findall(".//item")[:300]:
        titre = texte_sans_html(item.findtext("title", ""))[:500]
        url = item.findtext("link", "").strip()
        contenu = texte_sans_html(item.findtext("description", ""))[:10000]
        if not titre or not url_https(url):
            continue
        articles.append({"titre": titre, "url": url, "source": source,
                         "date": normaliser_date(item.findtext("pubDate", "")),
                         "resume": resumer(contenu), "texte": contenu})
    return articles


def lire_flux(url, source):
    return analyser_flux(telecharger(url), source)


def filtrer(articles, mots_cles):
    mots = [mot.casefold() for mot in mots_cles if isinstance(mot, str) and mot.strip()]
    if not mots:
        return list(articles)
    return [a for a in articles if any(mot in (a["titre"] + " " + a.get("texte", a.get("resume", ""))).casefold() for mot in mots)]


def cle_url(url):
    parties = urlsplit(url)
    params = [(k, v) for k, v in parse_qsl(parties.query, keep_blank_values=True)
              if not k.lower().startswith("utm_") and k.lower() not in ("fbclid", "gclid")]
    return urlunsplit((parties.scheme.lower(), parties.netloc.lower(), parties.path.rstrip("/") or "/", urlencode(sorted(params)), ""))


def dedoublonner(articles):
    vus = set()
    uniques = []
    for article in articles:
        cle = cle_url(article["url"])
        if cle not in vus:
            vus.add(cle)
            uniques.append(article)
    return uniques


def main():
    config = lire_json(DATA / "config.json", {})
    ancien = lire_json(DATA / "articles.json", {})
    anciens_articles = ancien.get("articles", [])
    articles = []
    reussites = 0
    for source in config.get("rss", []):
        nom = source["nom"]
        try:
            nouveaux = lire_flux(source["url"], nom)
            articles.extend(nouveaux)
            reussites += 1
            print(f"{nom} : {len(nouveaux)} articles reçus")
        except (OSError, ValueError, ET.ParseError) as erreur:
            print(f"{nom} : source ignorée ({type(erreur).__name__}) ; anciennes données conservées")
            articles.extend(a for a in anciens_articles if a.get("source") == nom)
    if not reussites:
        raise RuntimeError("Aucune source RSS accessible ; le fichier précédent est conservé.")
    articles = filtrer(articles, config.get("mots_cles", []))
    articles.sort(key=lambda a: a["date"], reverse=True)
    articles = dedoublonner(articles)[:100]
    for article in articles:
        article.pop("texte", None)
    ecrire_json(DATA / "articles.json", {"mis_a_jour": datetime.now(timezone.utc).isoformat(), "articles": articles})
    print(f"Le Fil : {len(articles)} articles sélectionnés")


if __name__ == "__main__":
    main()
