"""Import des dépôts publics GitHub ; les forks et dépôts privés sont exclus."""

import json
import re
from datetime import datetime, timezone

from outils import DATA, ecrire_json, lire_json, resumer, telecharger, url_https


def en_projet(depot):
    if not isinstance(depot, dict) or depot.get("fork") or depot.get("private"):
        return None
    url = depot.get("html_url", "")
    if not url_https(url) or not depot.get("name"):
        return None
    return {"nom": str(depot["name"])[:200], "description": resumer(str(depot.get("description") or ""), 240),
            "url": url, "langage": str(depot.get("language") or ""),
            "date": str(depot.get("updated_at") or "")}


def main():
    config = lire_json(DATA / "config.json", {})
    compte = config.get("github", "")
    if not isinstance(compte, str) or not re.fullmatch(r"[A-Za-z0-9](?:[A-Za-z0-9-]{0,37}[A-Za-z0-9])?", compte):
        raise ValueError("Identifiant GitHub invalide dans config.json.")
    projets = []
    # Pagination bornée : 1 000 dépôts au maximum, sans jeton ni secret.
    for page in range(1, 11):
        url = f"https://api.github.com/users/{compte}/repos?per_page=100&sort=updated&page={page}"
        depots = json.loads(telecharger(url))
        if not isinstance(depots, list):
            raise ValueError("Réponse GitHub inattendue ; anciennes données conservées.")
        for depot in depots:
            projet = en_projet(depot)
            if projet:
                projets.append(projet)
        if len(depots) < 100:
            break
    projets.sort(key=lambda p: p["date"], reverse=True)
    ecrire_json(DATA / "projets.json", {"mis_a_jour": datetime.now(timezone.utc).isoformat(), "compte": compte, "projets": projets})
    print(f"GitHub : {len(projets)} dépôts publics hors forks")


if __name__ == "__main__":
    main()
