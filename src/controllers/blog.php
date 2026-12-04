<?php
$page = 'blog';
$titre = 'Le Fil — veille tech';
require __DIR__ . '/commun.php';
require_once __DIR__ . '/../models/articles.php';

$source = champ($_GET, 'source');
$veille = charger_articles($config, $source);
$donnees = $veille['donnees'];
$sources = $veille['sources'];
$filtres = $veille['filtres'];
$avisValides = $veille['avisValides'];

$vue = 'blog';
require __DIR__ . '/../views/layout.php';
