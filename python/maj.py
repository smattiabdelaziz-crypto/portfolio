"""Exécute les étapes indépendantes ; retourne un échec si l'une a échoué."""

import argparse
import logging

from outils import DATA

ETAPES = {"rss": "flux_rss", "github": "projets_github", "contact": "rapport_contact", "sitemap": "sitemap", "vignettes": "vignettes"}


def executer_etapes(etapes, lancer, journal):
    echecs = 0
    for nom in etapes:
        try:
            lancer(nom)
            journal.info("%s : OK", nom)
        except Exception as erreur:
            echecs += 1
            # Ne jamais journaliser de messages de contact, jetons ou réponses brutes.
            journal.error("%s : ÉCHEC (%s)", nom, type(erreur).__name__)
            print(f"{nom} : échec ({type(erreur).__name__}), voir la documentation")
    return echecs


def lancer_etape(nom):
    from importlib import import_module
    import_module(ETAPES[nom]).main()


def main():
    parser = argparse.ArgumentParser(description="Met à jour les données du portfolio. Les requêtes sont mises en cache une heure.")
    parser.add_argument("--seulement", choices=ETAPES, help="Ne lancer qu'une étape")
    args = parser.parse_args()
    DATA.mkdir(parents=True, exist_ok=True)
    logging.basicConfig(filename=DATA / "maj.log", encoding="utf-8", level=logging.INFO,
                        format="%(asctime)s %(levelname)s %(message)s")
    etapes = [args.seulement] if args.seulement else list(ETAPES)
    echecs = executer_etapes(etapes, lancer_etape, logging.getLogger("maj"))
    print(f"Mise à jour : {len(etapes) - echecs}/{len(etapes)} étapes réussies")
    return 1 if echecs else 0


if __name__ == "__main__":
    raise SystemExit(main())
