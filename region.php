<?php
require_once __DIR__ . '/includes/functions.inc.php';
if (isset($_GET['nom'])) {
    $nomRegion = $_GET['nom'];
} else {
    $nomRegion = '';
}
$correspondancesRegions = [
    'hauts-de-france' => '32',
    'normandie' => '28',
    'ile-de-france' => '11',
    'grand-est' => '44',
    'bretagne' => '53',
    'pays-de-la-loire' => '52',
    'centre-val-de-loire' => '24',
    'bourgogne-franche-comte' => '27',
    'nouvelle-aquitaine' => '75',
    'occitanie' => '76',
    'auvergne-rhone-alpes' => '84',
    'provence-alpes-cote-azur' => '93',
    'corse' => '94'
];
if (isset($correspondancesRegions[$nomRegion])) {
    $codeRegion = $correspondancesRegions[$nomRegion];
    header('Location: ' . lien_avec_lang('index.php', ['region' => $codeRegion]));
    exit;
}
header('Location: ' . lien_avec_lang('index.php'));
exit;
