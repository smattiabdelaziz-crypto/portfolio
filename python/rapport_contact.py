"""Rapport privé des messages : ne jamais copier sa sortie dans public/."""

import csv
from collections import Counter
from datetime import datetime
from zoneinfo import ZoneInfo

from outils import DATA, ecrire_texte


def jour_local(date):
    try:
        valeur = datetime.fromisoformat(date.replace("Z", "+00:00"))
        if valeur.tzinfo is None:
            valeur = valeur.replace(tzinfo=ZoneInfo("UTC"))
        return valeur.astimezone(ZoneInfo("Europe/Paris")).date().isoformat()
    except (ValueError, TypeError):
        return "Date inconnue"


def citer(texte):
    # Les messages restent du texte cité ; pas de HTML ou Markdown actif.
    for caractere in ("\\", "`", "*", "_", "[", "]", "<", ">", "#", "|"):
        texte = texte.replace(caractere, "\\" + caractere)
    return "\n".join("> " + ligne for ligne in texte.splitlines())


def generer_rapport(entree, sortie):
    messages = []
    if entree.exists():
        with entree.open(encoding="utf-8", newline="") as fichier:
            messages = list(csv.DictReader(fichier))
    jours = Counter(jour_local(m.get("date", "")) for m in messages)
    lignes = ["# Rapport de contact — privé", "", f"Nombre total de messages : {len(messages)}", "", "## Messages par jour", ""]
    lignes += [f"- {jour} : {nombre}" for jour, nombre in sorted(jours.items(), reverse=True)] or ["Aucun message."]
    lignes += ["", "## Les 5 derniers messages", ""]
    for message in reversed(messages[-5:]):
        lignes += [f"### {jour_local(message.get('date', ''))}", "", citer("Nom : " + message.get("nom", "")),
                   citer("E-mail : " + message.get("email", "")), citer(message.get("message", "")), ""]
    if not messages:
        lignes.append("Aucun message.")
    ecrire_texte(sortie, "\n".join(lignes) + "\n")
    return len(messages)


def main():
    nombre = generer_rapport(DATA / "messages.csv", DATA / "rapport.md")
    print(f"Contact : rapport privé de {nombre} messages généré")


if __name__ == "__main__":
    main()
