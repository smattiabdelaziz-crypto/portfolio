"""Prépare une copie alwaysdata sans modifier le projet local ni ses messages."""

import json
import sys
from pathlib import Path
from zipfile import ZIP_DEFLATED, ZipFile

RACINE = Path(__file__).resolve().parent.parent
sys.path.insert(0, str(RACINE / "python"))
from sitemap import generer_sitemap

ADRESSE = "https://abdelaziz-smatti.alwaysdata.net"


def fichiers_livraison(racine):
    fichiers = {}
    # Liste positive : ne jamais recopier data/ ou la racine en bloc.
    for dossier in ("public", "src", "python", "tests", "scripts"):
        for chemin in (racine / dossier).rglob("*"):
            if chemin.is_symlink() or "__pycache__" in chemin.parts or chemin.name == ".DS_Store":
                continue
            if chemin.is_file():
                relatif = chemin.relative_to(racine)
                if chemin.suffix.lower() not in (".php", ".css", ".js", ".py", ".png", ".jpg", ".jpeg", ".webp", ".md") and chemin.name != ".htaccess":
                    continue
                fichiers[str(relatif)] = chemin.read_bytes()
    for nom in ("README.md", "PROMPTS.md", "AGENTS.md", ".gitignore", "requirements.txt", "docs/DEPLOIEMENT.md", "docs/project/PLAN.md", "docs/project/TASKS.md", "docs/project/FILE_INDEX.md"):
        fichiers[nom] = (racine / nom).read_bytes()
    config = json.loads((racine / "data/config.json").read_text(encoding="utf-8"))
    config["site_url"] = ADRESSE
    fichiers["data/config.json"] = (json.dumps(config, ensure_ascii=False, indent=2) + "\n").encode()
    for nom in ("articles.json", "projets.json"):
        chemin = racine / "data" / nom
        if chemin.is_file() and not chemin.is_symlink():
            fichiers["data/" + nom] = chemin.read_bytes()
    fichiers["public/sitemap.xml"] = generer_sitemap(ADRESSE).encode()
    return fichiers


def main():
    fichiers = fichiers_livraison(RACINE)
    sortie = RACINE / "livraison"
    copie = sortie / "portfolio"
    # Ne pas réutiliser une copie qui aurait été employée comme site actif.
    for chemin in copie.rglob("*") if copie.exists() else []:
        if chemin.is_symlink() or (chemin.is_file() and str(chemin.relative_to(copie)) not in fichiers):
            raise RuntimeError("Fichier inattendu dans la livraison ; déplacer cette copie avant de continuer, sans supprimer ses données.")
    for nom, contenu in fichiers.items():
        destination = copie / nom
        if destination.is_symlink() or any(p.is_symlink() for p in destination.parents):
            raise RuntimeError("Lien symbolique refusé dans le dossier de livraison.")
        destination.parent.mkdir(parents=True, exist_ok=True)
        destination.write_bytes(contenu)
    archive = sortie / "portfolio-alwaysdata.zip"
    # L'archive est construite depuis la liste positive, pas depuis la copie.
    with ZipFile(archive, "w", ZIP_DEFLATED) as fichier:
        for nom, contenu in sorted(fichiers.items()):
            fichier.writestr("portfolio/" + nom, contenu)
    print(f"Livraison : {len(fichiers)} fichiers, {archive.stat().st_size} octets")
    print("Dossier à transférer :", copie)
    print("Configuration locale inchangée. Aucun message, rapport ou journal inclus.")


if __name__ == "__main__":
    main()
