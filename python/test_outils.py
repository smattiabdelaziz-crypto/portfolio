"""Tests sans accès réseau ; exécuter depuis python/ ou via unittest discover."""

import tempfile
import ssl
import unittest
from pathlib import Path
from unittest.mock import patch

from outils import contexte_tls, ecrire_json, lire_json, resumer, telecharger, texte_sans_html, url_https, verifier_destination


class TestOutils(unittest.TestCase):
    def test_resumer(self):
        self.assertEqual(resumer(" Bonjour\n  le monde ", 40), "Bonjour le monde")
        self.assertEqual(resumer("Bonjour le monde", 12), "Bonjour le…")
        self.assertEqual(resumer("abcdefgh", 4), "abc…")
        self.assertEqual(resumer("bonjour", 1), "…")
        self.assertEqual(resumer("été", 3), "été")
        self.assertEqual(resumer("", 10), "")
        with self.assertRaises(ValueError):
            resumer("abc", 0)
        with self.assertRaises(TypeError):
            resumer(None)

    def test_html(self):
        self.assertEqual(texte_sans_html("<p>A &amp; B</p><script>secret()</script><p>C</p>"), "A & B C")

    def test_json(self):
        with tempfile.TemporaryDirectory() as dossier:
            chemin = Path(dossier) / "sous" / "test.json"
            self.assertEqual(lire_json(chemin, []), [])
            ecrire_json(chemin, {"été": [1, 2]})
            self.assertEqual(lire_json(chemin), {"été": [1, 2]})
            chemin.write_text("{invalide", encoding="utf-8")
            self.assertIsNone(lire_json(chemin))

    def test_urls(self):
        self.assertTrue(url_https("https://example.com/article"))
        for url in ("javascript:alert(1)", "http://example.com", "https://user:pass@example.com", "https://example.com:8888", "https://example.com/\nx", "https://["):
            self.assertFalse(url_https(url))
        with patch("outils.socket.getaddrinfo", return_value=[(2, 1, 6, "", ("127.0.0.1", 443))]):
            with self.assertRaises(ValueError):
                verifier_destination("https://example.com")

    def test_cache_horaire(self):
        with tempfile.TemporaryDirectory() as dossier:
            with patch("outils.verifier_destination", side_effect=ValueError("indisponible")) as validation:
                with self.assertRaises(ValueError):
                    telecharger("https://example.com/feed", dossier)
                with self.assertRaises(OSError):
                    telecharger("https://example.com/feed", dossier)
                self.assertEqual(validation.call_count, 1)

    def test_tls_verifie_certificat_et_hote(self):
        contexte = contexte_tls()
        self.assertEqual(contexte.verify_mode, ssl.CERT_REQUIRED)
        self.assertTrue(contexte.check_hostname)


if __name__ == "__main__":
    unittest.main(verbosity=2)
