<?php
$page = 'projets';
$titre = 'Mes projets';
require __DIR__ . '/commun.php';
require_once __DIR__ . '/../models/projets.php';

$catalogue = charger_projets($config);
$donnees = $catalogue['donnees'];
$projets = $catalogue['projets'];
$selection = $catalogue['selection'];
$github = $catalogue['github'];

$vue = 'projets';
require __DIR__ . '/../views/layout.php';
