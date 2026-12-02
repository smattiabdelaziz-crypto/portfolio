"""Redimensionne les captures utilisateur avec Pillow, sans métadonnées EXIF."""

import warnings
from pathlib import Path

from outils import RACINE


def generer_vignettes(entree, sortie):
    try:
        from PIL import Image, ImageOps, UnidentifiedImageError
    except ImportError as erreur:
        raise RuntimeError("Pillow est requis : utiliser .venv/bin/python après installation de requirements.txt.") from erreur
    entree, sortie = Path(entree), Path(sortie)
    sortie.mkdir(parents=True, exist_ok=True)
    nombre = 0
    erreurs = 0
    for chemin in sorted(entree.iterdir()):
        if chemin.suffix.lower() not in (".png", ".jpg", ".jpeg", ".webp") or not chemin.is_file() or chemin.is_symlink():
            continue
        try:
            with warnings.catch_warnings():
                warnings.simplefilter("error", Image.DecompressionBombWarning)
                with Image.open(chemin) as original:
                    image = ImageOps.exif_transpose(original)
                    largeur, hauteur = image.size
                    cible = (min(400, largeur), max(1, round(hauteur * min(400, largeur) / largeur)))
                    # Les images sont des captures locales maîtrisées, jamais des fichiers téléversés.
                    if cible[1] > 10000:
                        raise ValueError("Image trop haute.")
                    image = image.convert("RGB").resize(cible, Image.Resampling.LANCZOS)
                    image.save(sortie / (chemin.name + ".jpg"), "JPEG", quality=85)
            nombre += 1
        except (OSError, ValueError, UnidentifiedImageError, Image.DecompressionBombWarning, Image.DecompressionBombError):
            erreurs += 1
            print(f"Vignette ignorée : {chemin.name}")
    if erreurs:
        raise RuntimeError(f"{erreurs} image(s) invalide(s), {nombre} vignette(s) créée(s).")
    return nombre


def main():
    nombre = generer_vignettes(RACINE / "public" / "img" / "projets", RACINE / "public" / "img" / "mini")
    print(f"Images : {nombre} vignettes générées (largeur maximale 400 px)")


if __name__ == "__main__":
    main()
