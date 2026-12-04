import csv
import io
import logging
import tempfile
import unittest
from pathlib import Path
from xml.etree import ElementTree as ET

from maj import executer_etapes
from projets_github import en_projet
from rapport_contact import generer_rapport
from sitemap import generer_sitemap


class TestPipeline(unittest.TestCase):
    def test_github(self):
        depot = {"name": "Mon projet", "html_url": "https://github.com/test/projet", "fork": False,
                 "private": False, "description": None, "language": "Python", "updated_at": "2026-12-02T00:00:00Z"}
        self.assertEqual(en_projet(depot)["langage"], "Python")
        self.assertEqual(en_projet(depot)["description"], "")
        self.assertIsNone(en_projet({**depot, "fork": True}))
        self.assertIsNone(en_projet({**depot, "private": True}))
        self.assertIsNone(en_projet({**depot, "html_url": "javascript:alert(1)"}))

    def test_rapport_trois_messages(self):
        with tempfile.TemporaryDirectory() as dossier:
            entree, sortie = Path(dossier) / "messages.csv", Path(dossier) / "rapport.md"
            self.assertEqual(generer_rapport(entree, sortie), 0)
            with entree.open("w", encoding="utf-8", newline="") as fichier:
                writer = csv.writer(fichier)
                writer.writerow(["date", "nom", "email", "message"])
                for i in range(3):
                    writer.writerow(["2026-12-02T12:00:00+00:00", f"Test {i}", "test@example.com", "<script>alert(1)</script>\nLigne suivante"])
            self.assertEqual(generer_rapport(entree, sortie), 3)
            rapport = sortie.read_text(encoding="utf-8")
            self.assertIn("Nombre total de messages : 3", rapport)
            self.assertIn("2026-12-02 : 3", rapport)
            self.assertNotIn("<script>", rapport)
            self.assertIn("> Ligne suivante", rapport)
            self.assertLess(rapport.index("Test 2"), rapport.index("Test 0"))

    def test_sitemap(self):
        racine = ET.fromstring(generer_sitemap("http://localhost:8000"))
        urls = [e.text for e in racine.findall(".//{*}loc")]
        self.assertEqual(urls, ["http://localhost:8000/" + page for page in ("index.php", "projets.php", "blog.php")])
        for url in ("javascript:alert(1)", "http://example.com", "https://user:pass@example.com", "https://example.com?x=1"):
            with self.assertRaises(ValueError):
                generer_sitemap(url)

    def test_maj_continue_apres_erreur(self):
        appels = []
        def lancer(nom):
            appels.append(nom)
            if nom == "rss":
                raise RuntimeError("Panne simulée")
        sortie = io.StringIO()
        journal = logging.Logger("test-maj")
        journal.addHandler(logging.StreamHandler(sortie))
        self.assertEqual(executer_etapes(["rss", "github", "sitemap"], lancer, journal), 1)
        self.assertEqual(appels, ["rss", "github", "sitemap"])
        self.assertEqual(len(sortie.getvalue().splitlines()), 3)
        self.assertIn("rss : ÉCHEC", sortie.getvalue())
        self.assertIn("sitemap : OK", sortie.getvalue())

    def test_vignettes(self):
        from PIL import Image
        from vignettes import generer_vignettes
        with tempfile.TemporaryDirectory() as dossier:
            entree, sortie = Path(dossier) / "captures", Path(dossier) / "mini"
            entree.mkdir()
            Image.new("RGB", (800, 600), "#152438").save(entree / "test.png")
            Image.new("RGB", (100, 50), "#69e3cb").save(entree / "petit.png")
            self.assertEqual(generer_vignettes(entree, sortie), 2)
            with Image.open(sortie / "test.png.jpg") as image:
                self.assertEqual(image.size, (400, 300))
            with Image.open(sortie / "petit.png.jpg") as image:
                self.assertEqual(image.size, (100, 50))
            (entree / "casse.png").write_bytes(b"not an image")
            with self.assertRaises(RuntimeError):
                generer_vignettes(entree, sortie)


if __name__ == "__main__":
    unittest.main(verbosity=2)
