"""Contrôle déterministe de l'archive, sans connexion à l'hébergeur."""

import json
import subprocess
import sys
from pathlib import Path
from xml.etree import ElementTree as ET
from zipfile import ZipFile

racine = Path(__file__).resolve().parent.parent
avant = (racine / 'data/config.json').read_bytes()
subprocess.run([sys.executable, str(racine / 'scripts/preparer_livraison.py')], check=True)
assert (racine / 'data/config.json').read_bytes() == avant
with ZipFile(racine / 'livraison/portfolio-alwaysdata.zip') as archive:
    noms = archive.namelist()
    assert len(noms) == len(set(noms))
    for nom in noms:
        chemin = Path(nom)
        assert not chemin.is_absolute() and '..' not in chemin.parts
        assert nom.startswith('portfolio/')
        assert not any(part in chemin.parts for part in ('.venv', '__pycache__', '.git', 'cache'))
        assert chemin.name not in ('messages.csv', 'rapport.md', 'maj.log', 'cron.log')
    donnees = [nom for nom in noms if nom.startswith('portfolio/data/')]
    assert all(Path(nom).name in ('config.json', 'articles.json', 'projets.json') for nom in donnees)
    config = json.loads(archive.read('portfolio/data/config.json'))
    assert config['site_url'] == 'https://abdelaziz-smatti.alwaysdata.net'
    sitemap = ET.fromstring(archive.read('portfolio/public/sitemap.xml'))
    urls = [e.text for e in sitemap.findall('.//{*}loc')]
    assert urls == [config['site_url'] + '/' + page for page in ('index.php', 'projets.php', 'blog.php')]
    assert 'portfolio/public/.htaccess' in noms
    assert 'portfolio/public/contact.php' not in noms
    for nom in ('src/models/donnees.php', 'src/models/articles.php', 'src/models/projets.php', 'src/models/configuration.php', 'src/controllers/commun.php', 'src/controllers/accueil.php', 'src/controllers/blog.php', 'src/controllers/projets.php', 'src/views/layout.php', 'src/views/header.php', 'src/views/footer.php', 'src/views/404.php', 'src/views/accueil.php', 'src/views/blog.php', 'src/views/projets.php'):
        assert 'portfolio/' + nom in noms, nom
    assert 'portfolio/src/header.php' not in noms
    assert 'portfolio/src/footer.php' not in noms
    assert 'portfolio/docs/DEPLOIEMENT.md' in noms
print('OK : livraison bornée, sans données privées, URL et trois pages HTTPS, configuration locale préservée.')
