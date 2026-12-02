import tempfile
import unittest
from pathlib import Path
from unittest.mock import patch
from xml.etree import ElementTree as ET

import flux_rss
from outils import ecrire_json, lire_json

XML = b'''<rss version="2.0"><channel><item><title>Python &amp; le web</title><link>https://example.com/a</link><description>&lt;p&gt;Un outil Python.&lt;/p&gt;</description><pubDate>Wed, 02 Dec 2026 10:00:00 +0100</pubDate></item><item><title>Dangereux</title><link>javascript:alert(1)</link></item><item><title>Sans date</title><link>https://example.com/b</link></item></channel></rss>'''


class TestRSS(unittest.TestCase):
    def test_lire_flux(self):
        with patch("flux_rss.telecharger", return_value=XML):
            articles = flux_rss.lire_flux("https://example.com/rss", "Test")
        self.assertEqual(len(articles), 2)
        self.assertEqual(articles[0]["titre"], "Python & le web")
        self.assertEqual(articles[0]["resume"], "Un outil Python.")
        self.assertEqual(articles[0]["date"], "2026-12-02T09:00:00+00:00")
        self.assertEqual(articles[1]["date"], "")
        with self.assertRaises(ET.ParseError):
            flux_rss.analyser_flux(b"<rss>", "Test")
        with self.assertRaises(ValueError):
            flux_rss.analyser_flux(b'<!DOCTYPE rss><rss/>', "Test")

    def test_filtrer(self):
        articles = flux_rss.analyser_flux(XML, "Test")
        self.assertEqual(len(flux_rss.filtrer(articles, ["PYTHON"])), 1)
        self.assertEqual(len(flux_rss.filtrer(articles, [])), 2)
        self.assertEqual(flux_rss.filtrer(articles, ["absent"]), [])

    def test_dedoublonner(self):
        a = {"url": "https://example.com/a?utm_source=test#titre"}
        b = {"url": "https://example.com/a"}
        c = {"url": "https://example.com/a?id=2"}
        self.assertEqual(flux_rss.dedoublonner([a, b, c]), [a, c])

    def test_dates(self):
        self.assertEqual(flux_rss.normaliser_date("2026-12-02T10:00:00Z"), "2026-12-02T10:00:00+00:00")
        self.assertEqual(flux_rss.normaliser_date("invalide"), "")

    def test_main_panne_isolee_et_tri(self):
        with tempfile.TemporaryDirectory() as dossier:
            data = Path(dossier)
            ecrire_json(data / "config.json", {"rss": [{"nom": "En panne", "url": "https://bad.invalid"}, {"nom": "OK", "url": "https://example.com"}], "mots_cles": []})
            ancien = {"titre": "Ancien", "url": "https://example.com/ancien", "source": "En panne", "date": "2026-11-01T00:00:00+00:00", "resume": "Ancien article"}
            ecrire_json(data / "articles.json", {"articles": [ancien]})
            with patch.object(flux_rss, "DATA", data), patch.object(flux_rss, "lire_flux", side_effect=[OSError("panne"), flux_rss.analyser_flux(XML, "OK")]):
                flux_rss.main()
            resultat = lire_json(data / "articles.json")["articles"]
            self.assertEqual([a["titre"] for a in resultat], ["Python & le web", "Ancien", "Sans date"])
            contenu = (data / "articles.json").read_bytes()
            with patch.object(flux_rss, "DATA", data), patch.object(flux_rss, "lire_flux", side_effect=OSError("panne")):
                with self.assertRaises(RuntimeError):
                    flux_rss.main()
            self.assertEqual((data / "articles.json").read_bytes(), contenu)


if __name__ == "__main__":
    unittest.main(verbosity=2)
