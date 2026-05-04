<?php
require_once __DIR__ . '/config.inc.php';
/**
 * Récupère la langue courante du site.
 * La langue est recherchée dans l'URL, puis dans le cookie,
 * puis le français est utilisé par défaut.
 *
 * @return string Langue active : fr ou en.
 */
function obtenir_langue()
{
    if (isset($_GET['lang'])) {
        $lang = $_GET['lang'];
    } elseif (isset($_COOKIE['derniere_langue'])) {
        $lang = $_COOKIE['derniere_langue'];
    } else {
        $lang = 'fr';
    }
    if ($lang !== 'fr' && $lang !== 'en') {
        $lang = 'fr';
    }
    if (!headers_sent()) {
        setcookie('derniere_langue', $lang, time() + 31536000, '/projet/');
    }
    $_COOKIE['derniere_langue'] = $lang;
    return $lang;
}
/**
 * Récupère le thème courant du site.
 * Le thème est recherché dans l'URL, puis dans le cookie,
 * puis le thème jour est utilisé par défaut.
 *
 * @return string Thème actif : jour ou nuit.
 */
function obtenir_theme()
{
    if (isset($_GET['theme'])) {
        $theme = $_GET['theme'];
    } elseif (isset($_COOKIE['mode_jour_nuit'])) {
        $theme = $_COOKIE['mode_jour_nuit'];
    } else {
        $theme = 'jour';
    }
    if ($theme !== 'jour' && $theme !== 'nuit') {
        $theme = 'jour';
    }
    if (!headers_sent()) {
        setcookie('mode_jour_nuit', $theme, time() + 31536000, '/projet/');
    }
    $_COOKIE['mode_jour_nuit'] = $theme;
    return $theme;
}
/**
 * Crée un lien en conservant automatiquement la langue active.
 *
 * @param string $nomPage Nom de la page cible.
 * @param array $parametresUrl Paramètres GET à ajouter.
 * @return string URL générée.
 */
function creer_lien_langue($nomPage, $parametresUrl = [])
{
    if (!isset($parametresUrl['lang']) || $parametresUrl['lang'] === '') {
        $parametresUrl['lang'] = obtenir_langue();
    }
    $texteParametres = '';
    foreach ($parametresUrl as $nomParametre => $valeurParametre) {
        if ($texteParametres !== '') {
            $texteParametres .= '&';
        }
        $texteParametres .= urlencode((string) $nomParametre) . '=' . urlencode((string) $valeurParametre);
    }
    if ($texteParametres !== '') {
        return $nomPage . '?' . $texteParametres;
    }
    return $nomPage;
}
/**
 * Construit un lien en conservant automatiquement la langue et le thème.
 *
 * @param string $nomPage Nom de la page cible.
 * @param array $parametresUrl Paramètres GET à ajouter.
 * @return string URL générée.
 */
function lien_avec_langue_et_theme($nomPage, $parametresUrl = [])
{
    if (!isset($parametresUrl['lang']) || $parametresUrl['lang'] === '') {
        $parametresUrl['lang'] = obtenir_langue();
    }
    if (!isset($parametresUrl['theme']) || $parametresUrl['theme'] === '') {
        $parametresUrl['theme'] = obtenir_theme();
    }
    return creer_lien_langue($nomPage, $parametresUrl);
}
function lien_avec_lang($nomPage, $parametresUrl = [])
{
    return creer_lien_langue($nomPage, $parametresUrl);
}
/**
 * Charge les traductions correspondant à la langue active.
 *
 * @return array Tableau des traductions.
 */
function charger_traductions()
{
    $fichier = __DIR__ . '/lang/' . obtenir_langue() . '.php';
    if (!is_file($fichier)) {
        $fichier = __DIR__ . '/lang/fr.php';
    }
    $traductions = require $fichier;
    if (is_array($traductions)) {
        return $traductions;
    }
    return [];
}
/**
 * Retourne le texte traduit correspondant à une clé.
 *
 * @param string $cle Clé de traduction.
 * @return string Traduction ou clé d'origine si absente.
 */
function traduire_texte($cle)
{
    $traductions = charger_traductions();
    if (isset($traductions[$cle])) {
        return $traductions[$cle];
    }
    return $cle;
}
function traduire($cle)
{
    return traduire_texte($cle);
}
/**
 * Lit l'API carburants en JSON.
 *
 * @param string $url URL de l'API carburants.
 * @return array|null Données JSON transformées en tableau PHP ou null en cas d'échec.
 */
function lire_api_carburants_json($url)
{
    $contenu = @file_get_contents($url);
    if ($contenu === false) {
        return null;
    }
    $donnees = json_decode($contenu, true);
    if (!is_array($donnees)) {
        return null;
    }
    return $donnees;
}
/**
 * Lit une API JSON secondaire utilisée sur la page technique.
 *
 * @param string $url URL de l'API.
 * @return array|null Données JSON transformées en tableau PHP ou null en cas d'échec.
 */
function lire_api_films_json($url)
{
    $contenu = @file_get_contents($url);
    if ($contenu === false) {
        return null;
    }
    $donnees = json_decode($contenu, true);
    if (!is_array($donnees)) {
        return null;
    }
    return $donnees;
}
/**
 * Lit une API XML et transforme le résultat en tableau PHP.
 *
 * @param string $url URL de l'API XML.
 * @return array|null Données XML transformées en tableau PHP ou null en cas d'échec.
 */
function lire_api_geolocalisation_xml($url)
{
    $contenu = @file_get_contents($url);
    if ($contenu === false) {
        return null;
    }
    if (!function_exists('simplexml_load_string')) {
        return null;
    }
    libxml_use_internal_errors(true);
    $xml = simplexml_load_string($contenu);
    if ($xml === false) {
        libxml_clear_errors();
        return null;
    }
    libxml_clear_errors();
    $json = json_encode($xml);
    if ($json === false) {
        return null;
    }
    $donnees = json_decode($json, true);
    if (!is_array($donnees)) {
        return null;
    }
    return $donnees;
}
/**
 * Nettoie et normalise un texte pour les comparaisons.
 *
 * @param string $texte Texte à normaliser.
 * @return string Texte normalisé.
 */
function nettoyer_texte(string $texte): string
{
    $texte = trim($texte);
    if ($texte === '') {
        return '';
    }
    if (function_exists('mb_strtolower')) {
        $texte = mb_strtolower($texte, 'UTF-8');
    } else {
        $texte = strtolower($texte);
    }
    $texte = str_replace(['-', '_', '\'', '’'], ' ', $texte);
    $texte = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $texte);
    if ($texte === false) {
        $texte = '';
    }
    $texte = strtolower($texte);
    $texte = preg_replace('/[^a-z0-9 ]/', ' ', $texte);
    $texte = preg_replace('/\s+/', ' ', (string) $texte);
    return trim((string) $texte);
}
function chemin_data($nomFichier)
{
    return __DIR__ . '/../data/' . $nomFichier;
}
function chemin_csv($nomFichier)
{
    return __DIR__ . '/../csv/' . $nomFichier;
}
/**
 * Lit un CSV et retourne un tableau de lignes associatives.
 *
 * @param string $chemin Chemin vers le fichier CSV.
 * @return array Tableau de lignes associatives.
 */
function lire_csv($chemin)
{
    if (!is_file($chemin)) {
        return [];
    }
    $fichier = fopen($chemin, 'r');
    if ($fichier === false) {
        return [];
    }
    $entetes = fgetcsv($fichier, 0, ',', '"', '\\');
    if ($entetes === false) {
        fclose($fichier);
        return [];
    }
    $resultat = [];
    while (($ligne = fgetcsv($fichier, 0, ',', '"', '\\')) !== false) {
        $element = [];
        foreach ($entetes as $index => $colonne) {
            $nomColonne = trim($colonne);
            $element[$nomColonne] = '';
            if (isset($ligne[$index])) {
                $element[$nomColonne] = trim($ligne[$index]);
            }
        }
        $resultat[] = $element;
    }
    fclose($fichier);
    return $resultat;
}
/**
 * Lit un CSV et retourne un tableau de lignes associatives, en ignorant les lignes vides
 * @param string $chemin Chemin vers le fichier CSV
 * @return array Tableau de lignes associatives
 */
function comparer_regions_par_nom($premiereRegion, $deuxiemeRegion)
{
    return strcmp($premiereRegion['nom_region'] ?? '', $deuxiemeRegion['nom_region'] ?? '');
}
function comparer_departements_par_nom($premierDepartement, $deuxiemeDepartement)
{
    return strcmp($premierDepartement['nom_departement'] ?? '', $deuxiemeDepartement['nom_departement'] ?? '');
}
function comparer_villes_par_nom($premiereVille, $deuxiemeVille)
{
    return strcmp($premiereVille['nom_commune'] ?? '', $deuxiemeVille['nom_commune'] ?? '');
}
function recuperer_regions()
{
    $regions = lire_csv(chemin_data('regions.csv'));
    usort($regions, 'comparer_regions_par_nom');
    return $regions;
}
/**
 * Récupère les départements d'une région donnée.
 * @param string $codeRegion Code de la région.
 * @return array Tableau des départements de la région.
 */
function recuperer_departements_par_region($codeRegion)
{
    if ($codeRegion === '') {
        return [];
    }
    $departements = lire_csv(chemin_data('departements.csv'));
    $resultat = [];
    foreach ($departements as $departement) {
        if (isset($departement['code_region']) && $departement['code_region'] === $codeRegion) {
            $resultat[] = $departement;
        }
    }
    usort($resultat, 'comparer_departements_par_nom');
    return $resultat;
}
/**
 * Récupère les villes d'un département donné.
 * @param string $codeDepartement Code du département.
 * @return array Tableau des villes du département.
 */
function recuperer_villes_par_departement($codeDepartement)
{
    if ($codeDepartement === '') {
        return [];
    }
    $villes = lire_csv(chemin_data('villes.csv'));
    $resultat = [];
    foreach ($villes as $ville) {
        if (isset($ville['code_departement']) && $ville['code_departement'] === $codeDepartement) {
            $resultat[] = $ville;
        }
    }
    usort($resultat, 'comparer_villes_par_nom');
    return $resultat;
}
/**
 * Filtre les départements d'une région donnée.
 * @param string $codeRegion Code de la région.
 * @return array Tableau des départements de la région.
 */
function filtrer_departements_par_region($codeRegion)
{
    return recuperer_departements_par_region($codeRegion);
}
function filtrer_villes_par_departement($codeDepartement)
{
    return recuperer_villes_par_departement($codeDepartement);
}
/**
 * Récupère les coordonnées d'une ville.
 * @param array $ville Tableau associatif représentant une ville.
 * @return array|null Tableau avec 'latitude' et 'longitude' ou null si non disponible.
 */
function coordonnees_ville($ville)
{
    if (!is_array($ville)) {
        return null;
    }
    $latitude = isset($ville['latitude']) ? (float) $ville['latitude'] : 0;
    $longitude = isset($ville['longitude']) ? (float) $ville['longitude'] : 0;
    if ($latitude == 0 && $longitude == 0) {
        return null;
    }
    return ['latitude' => $latitude, 'longitude' => $longitude];
}
/**
 * Trouve la ville la plus pertinente parmi une liste de villes trouvées.
 * @param string $nomRecherche Nom de la ville recherchée, déjà nettoyé et normalisé.
 * @param array $villesTrouvees Tableau de villes trouvées.
 * @return array|null La ville la plus pertinente ou null si aucune ville trouvée.
 */
function meilleure_ville($nomRecherche, $villesTrouvees)
{
    if (empty($villesTrouvees)) {
        return null;
    }
    foreach ($villesTrouvees as $ville) {
        if (isset($ville['nom_commune']) && nettoyer_texte($ville['nom_commune']) === $nomRecherche) {
            return $ville;
        }
    }
    return $villesTrouvees[0];
}
/**
 * Vérifie si les mots d'une recherche ressemblent à ceux d'un nom de ville.
 * @param string $recherche Texte de recherche nettoyé et normalisé.
 * @param string $nomVille Nom de la ville nettoyé et normalisé.
 * @return bool True si les mots ressemblent, false sinon.
 */
function mots_ressemblent(string $recherche, string $nomVille): bool
{
    $recherche = nettoyer_texte($recherche);
    $nomVille = nettoyer_texte($nomVille);
    if ($recherche === '' || $nomVille === '') {
        return false;
    }
    if ($recherche === $nomVille) {
        return true;
    }
    if (strpos($nomVille, $recherche) !== false) {
        return true;
    }
    $motsRecherche = explode(' ', $recherche);
    $motsVille = explode(' ', $nomVille);
    foreach ($motsRecherche as $motRecherche) {
        if ($motRecherche === '') {
            continue;
        }
        foreach ($motsVille as $motVille) {
            if ($motVille === '') {
                continue;
            }
            if ($motRecherche === $motVille) {
                return true;
            }
        }
    }
    return false;
}
/**
 * Vérifie si le nom de la ville ressemble à la recherche, en tenant compte des mots et de leur ordre.
 * @param string $nomRecherche Texte de recherche nettoyé et normalisé.
 * @param string $nomVille Nom de la ville nettoyé et normalisé.
 * @return bool True si les noms ressemblent, false sinon.
 */
function noms_villes_proches($nomRecherche, $nomVille)
{
    $nomRecherche = nettoyer_texte($nomRecherche);
    $nomVille = nettoyer_texte($nomVille);
    if ($nomRecherche === '' || $nomVille === '') {
        return false;
    }
    if ($nomRecherche === $nomVille) {
        return true;
    }
    if (strpos($nomVille, $nomRecherche . ' ') === 0) {
        return true;
    }
    return false;
}
/**
 * Vérifie si une ville appartient à un département donné.
 * @param array $ville Tableau associatif représentant une ville.
 * @param string $codeDepartement Code du département à vérifier.
 * @return bool True si la ville appartient au département, false sinon.
 */
function ville_dans_departement($ville, $codeDepartement)
{
    if ($codeDepartement === '') {
        return true;
    }
    if (!isset($ville['code_departement'])) {
        return false;
    }
    return trim($ville['code_departement']) === $codeDepartement;
}
function nom_normalise_ville($ville)
{
    if (!isset($ville['nom_commune'])) {
        return '';
    }
    return nettoyer_texte($ville['nom_commune']);
}
/**
 * Calcule la distance en kilomètres entre deux points géographiques.
 * @param float|string $latitude1 Latitude du premier point.
 * @param float|string $longitude1 Longitude du premier point.
 * @param float|string $latitude2 Latitude du second point.
 * @param float|string $longitude2 Longitude du second point.
 * @return float Distance en kilomètres entre les deux points.
 */
function calculer_distance_km($latitude1, $longitude1, $latitude2, $longitude2)
{
    $differenceLatitude = (float) $latitude2 - (float) $latitude1;
    $differenceLongitude = (float) $longitude2 - (float) $longitude1;
    return sqrt($differenceLatitude * $differenceLatitude + $differenceLongitude * $differenceLongitude) * 111;
}
function calculer_distance($latitude1, $longitude1, $latitude2, $longitude2)
{
    return calculer_distance_km($latitude1, $longitude1, $latitude2, $longitude2);
}
/**
 * Trouve une ville correspondant à un nom donné, en tenant compte du département si précisé.
 * @param string $nomVille Nom de la ville à trouver.
 * @param string $codeDepartement Code du département pour affiner la recherche (optionnel).
 * @return array|null Tableau associatif représentant la ville trouvée ou null si aucune ville trouvée.
 */
function trouver_ville_par_nom(string $nomVille, string $codeDepartement = '')
{
    $nomRecherche = nettoyer_texte($nomVille);
    $codeDepartement = trim($codeDepartement);
    if ($nomRecherche === '') {
        return null;
    }
    $villes = lire_csv(chemin_data('villes.csv'));
    if (empty($villes)) {
        return null;
    }
    foreach ($villes as $ville) {
        if (!ville_dans_departement($ville, $codeDepartement)) {
            continue;
        }
        $nomNormalise = nom_normalise_ville($ville);
        if ($nomNormalise === $nomRecherche) {
            return $ville;
        }
    }
    $villeArrondissementUn = null;
    $villesAvecArrondissements = [];
    foreach ($villes as $ville) {
        if (!ville_dans_departement($ville, $codeDepartement)) {
            continue;
        }
        $nomNormalise = nom_normalise_ville($ville);
        if ($nomNormalise === '') {
            continue;
        }
        if (preg_match('/^' . preg_quote($nomRecherche, '/') . ' [0-9]{2}$/', $nomNormalise) === 1) {
            $villesAvecArrondissements[] = $ville;
            if ($nomNormalise === $nomRecherche . ' 01') {
                $villeArrondissementUn = $ville;
            }
        }
    }
    if ($villeArrondissementUn !== null) {
        return $villeArrondissementUn;
    }
    if (!empty($villesAvecArrondissements)) {
        usort($villesAvecArrondissements, function ($premiereVille, $deuxiemeVille) {
            return strnatcasecmp($premiereVille['nom_commune'] ?? '', $deuxiemeVille['nom_commune'] ?? '');
        });
        return $villesAvecArrondissements[0];
    }
    foreach ($villes as $ville) {
        if (!ville_dans_departement($ville, $codeDepartement)) {
            continue;
        }
        $nomNormalise = nom_normalise_ville($ville);
        if ($nomNormalise === '') {
            continue;
        }
        if (preg_match('/(^| )' . preg_quote($nomRecherche, '/') . '( |$)/', $nomNormalise) === 1) {
            return $ville;
        }
    }
    if ($codeDepartement !== '') {
        return trouver_ville_par_nom($nomVille, '');
    }
    return null;
}
/**
 * Trouve la ville la plus proche de coordonnées géographiques données.
 * @param float|string $latitude Latitude du point de référence.
 * @param float|string $longitude Longitude du point de référence.
 * @return array|null Tableau associatif représentant la ville la plus proche ou null si aucune ville trouvée.
 */
function trouver_ville_plus_proche($latitude, $longitude)
{
    $villes = lire_csv(chemin_data('villes.csv'));
    $plusProche = null;
    $meilleureDistance = null;
    foreach ($villes as $ville) {
        if (!isset($ville['latitude']) || !isset($ville['longitude']) || $ville['latitude'] === '' || $ville['longitude'] === '') {
            continue;
        }
        $distance = calculer_distance_km($latitude, $longitude, $ville['latitude'], $ville['longitude']);
        if ($meilleureDistance === null || $distance < $meilleureDistance) {
            $meilleureDistance = $distance;
            $plusProche = $ville;
            $plusProche['distance_ip_km'] = $distance;
        }
    }
    return $plusProche;
}
/**
 * Récupère l'adresse IP du visiteur.
 * @return string Adresse IP du visiteur ou chaîne vide si non trouvée.
 */
function recuperer_ip_du_visiteur()
{
    $clesPossibles = ['HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'];
    foreach ($clesPossibles as $cle) {
        if (empty($_SERVER[$cle])) {
            continue;
        }
        $ips = explode(',', $_SERVER[$cle]);
        foreach ($ips as $ip) {
            $ip = trim($ip);
            if (filter_var($ip, FILTER_VALIDATE_IP) !== false) {
                return $ip;
            }
        }
    }
    return '';
}
/**
 * Géolocalise une adresse IP en utilisant plusieurs API.
 * @param string $ip Adresse IP à géolocaliser.
 * @return array|null Tableau associatif avec les informations de géolocalisation ou null en cas d'échec.
 */
function geolocaliser_ip($ip)
{
    $ip = trim((string) $ip);
    if ($ip === '' || filter_var($ip, FILTER_VALIDATE_IP) === false) {
        return null;
    }
    $reponse = null;
    $sourceApi = '';
    $parametres = ['ip' => $ip, 'format' => 'xml'];
    if (defined('IP2LOCATION_API_KEY') && trim((string) IP2LOCATION_API_KEY) !== '') {
        $parametres['key'] = trim((string) IP2LOCATION_API_KEY);
    }
    $url = 'https://api.ip2location.io/?' . http_build_query($parametres);
    $reponse = lire_api_geolocalisation_xml($url);
    $sourceApi = 'IP2Location.io XML';
    if ((!is_array($reponse) || isset($reponse['error'])) && defined('IPGEOLOCATION_API_KEY') && trim((string) IPGEOLOCATION_API_KEY) !== '') {
        $parametres = ['apiKey' => trim((string) IPGEOLOCATION_API_KEY), 'ip' => $ip, 'output' => 'xml'];
        $url = 'https://api.ipgeolocation.io/ipgeo?' . http_build_query($parametres);
        $reponse = lire_api_geolocalisation_xml($url);
        $sourceApi = 'IPGeolocation.io XML';
    }
    if (!is_array($reponse) || isset($reponse['error']) || isset($reponse['message'])) {
        $parametres = ['fields' => 'status,message,country,regionName,city,zip,lat,lon,query'];
        $url = 'http://ip-api.com/json/' . rawurlencode($ip) . '?' . http_build_query($parametres);
        $reponse = lire_api_carburants_json($url);
        $sourceApi = 'ip-api.com JSON';
    }
    if (!is_array($reponse)) {
        return null;
    }
    if (isset($reponse['status']) && $reponse['status'] === 'fail') {
        return null;
    }
    if (isset($reponse['error']) || (isset($reponse['message']) && !isset($reponse['lat']) && !isset($reponse['latitude']))) {
        return null;
    }
    if (isset($reponse['latitude'])) {
        $latitude = (float) $reponse['latitude'];
    } elseif (isset($reponse['lat'])) {
        $latitude = (float) $reponse['lat'];
    } else {
        return null;
    }
    if (isset($reponse['longitude'])) {
        $longitude = (float) $reponse['longitude'];
    } elseif (isset($reponse['lon'])) {
        $longitude = (float) $reponse['lon'];
    } else {
        return null;
    }
    if ($latitude == 0 && $longitude == 0) {
        return null;
    }
    $ville = $reponse['city_name'] ?? $reponse['city'] ?? '';
    $region = $reponse['region_name'] ?? $reponse['state_prov'] ?? $reponse['regionName'] ?? '';
    $pays = $reponse['country_name'] ?? $reponse['country'] ?? '';
    $codePostal = $reponse['zip_code'] ?? $reponse['zipcode'] ?? $reponse['zip'] ?? '';
    return [
        'ip' => $ip,
        'ville' => (string) $ville,
        'region' => (string) $region,
        'pays' => (string) $pays,
        'code_postal' => (string) $codePostal,
        'latitude' => $latitude,
        'longitude' => $longitude,
        'api_source' => $sourceApi
    ];
}
/**
 * Crée une URL de recherche de stations-service autour de coordonnées géographiques données.
 * @param float|string $latitude Latitude du point de référence.
 * @param float|string $longitude Longitude du point de référence.
 * @param int $rayonKm Rayon de recherche en kilomètres (optionnel, par défaut 20 km).
 * @param int $nombreResultats Nombre maximum de résultats à retourner (optionnel, par défaut 35).
 * @return string URL de l'API pour rechercher les stations-service autour des coordonnées données.
 */
function creer_url_recherche_stations($latitude, $longitude, $rayonKm = 20, $nombreResultats = 35)
{
    $latitude = str_replace(',', '.', (string) $latitude);
    $longitude = str_replace(',', '.', (string) $longitude);
    $rayonKm = (int) $rayonKm;
    $nombreResultats = (int) $nombreResultats;
    if ($rayonKm <= 0) {
        $rayonKm = 20;
    }
    if ($nombreResultats <= 0) {
        $nombreResultats = 35;
    }
    $pointGps = "geom'POINT(" . $longitude . ' ' . $latitude . ")'";
    $zoneRecherche = 'within_distance(geom,' . $pointGps . ',' . $rayonKm . 'km)';
    $urlApi = 'https://data.economie.gouv.fr/api/explore/v2.1/catalog/datasets/prix-des-carburants-en-france-flux-instantane-v2/records?';
    return $urlApi . http_build_query([
        'where' => $zoneRecherche,
        'order_by' => 'distance(geom,' . $pointGps . ')',
        'limit' => $nombreResultats
    ]);
}
/**
 * Récupère les stations-service autour de coordonnées géographiques données.
 * @param float|string $latitude Latitude du point de référence.
 * @param float|string $longitude Longitude du point de référence.
 * @param int $rayonKm Rayon de recherche en kilomètres (optionnel, par défaut 20 km).
 * @param int $nombreResultats Nombre maximum de résultats à retourner (optionnel, par défaut 35).
 * @return array Tableau des stations-service trouvées autour des coordonnées données.
 */
function recuperer_stations_autour_coordonnees($latitude, $longitude, $rayonKm = 20, $nombreResultats = 35)
{
    $rayonActuel = (int) $rayonKm;
    if ($rayonActuel <= 0) {
        return [];
    }
    $url = creer_url_recherche_stations($latitude, $longitude, $rayonActuel, $nombreResultats);
    $donnees = lire_api_carburants_json($url);
    if (!is_array($donnees)) {
        return [];
    }
    if (!isset($donnees['results']) || !is_array($donnees['results'])) {
        return [];
    }
    return $donnees['results'];
}
/**
 * Récupère les stations-service autour de l'adresse IP du visiteur.
 * @param int $rayonKm Rayon de recherche en kilomètres (optionnel, par défaut 20 km).
 * @param int $nombreResultats Nombre maximum de résultats à retourner (optionnel, par défaut 35).
 * @return array Tableau des stations-service trouvées autour de l'adresse IP du visiteur.
 */
function recuperer_stations_autour_ip($rayonKm = 20, $nombreResultats = 35)
{
    $ip = recuperer_ip_du_visiteur();
    if ($ip === '') {
        return [];
    }
    $localisation = geolocaliser_ip($ip);
    if ($localisation === null) {
        return [];
    }
    return recuperer_stations_autour_coordonnees($localisation['latitude'], $localisation['longitude'], $rayonKm, $nombreResultats);
}
/**
 * Récupère les stations-service autour d'une ville donnée, en tenant compte du département si précisé.
 * @param string $nomVille Nom de la ville à rechercher.
 * @param string $codeDepartement Code du département pour affiner la recherche (optionnel).
 * @param int $rayonKm Rayon de recherche en kilomètres (optionnel, par défaut 20 km).
 * @param int $nombreResultats Nombre maximum de résultats à retourner (optionnel, par défaut 35).
 * @return array Tableau des stations-service trouvées autour de la ville donnée.
 */
function recuperer_stations_autour_ville($nomVille, $codeDepartement = '', $rayonKm = 20, $nombreResultats = 35)
{
    $ville = trouver_ville_par_nom($nomVille, $codeDepartement);
    $coordonnees = coordonnees_ville($ville);
    if ($coordonnees === null) {
        return [];
    }
    return recuperer_stations_autour_coordonnees($coordonnees['latitude'], $coordonnees['longitude'], $rayonKm, $nombreResultats);
}
/**
 * Récupère les coordonnées d'une station-service à partir de ses données.
 * @param array $station Tableau associatif représentant une station-service.
 * @return array|null Tableau avec 'latitude' et 'longitude' ou null si non disponible.
 */
function coordonnees_station($station)
{
    if (isset($station['geom']) && is_array($station['geom'])) {
        $geom = $station['geom'];
        if (isset($geom['coordinates']) && is_array($geom['coordinates']) && count($geom['coordinates']) >= 2) {
            return ['longitude' => $geom['coordinates'][0], 'latitude' => $geom['coordinates'][1]];
        }
        if (isset($geom['lon']) && isset($geom['lat'])) {
            return ['longitude' => $geom['lon'], 'latitude' => $geom['lat']];
        }
    }
    $latitude = null;
    $longitude = null;
    if (isset($station['latitude']) && $station['latitude'] !== '') {
        $latitude = $station['latitude'];
    } elseif (isset($station['lat']) && $station['lat'] !== '') {
        $latitude = $station['lat'];
    }
    if (isset($station['longitude']) && $station['longitude'] !== '') {
        $longitude = $station['longitude'];
    } elseif (isset($station['lon']) && $station['lon'] !== '') {
        $longitude = $station['lon'];
    }
    if ($latitude === null || $longitude === null) {
        return null;
    }
    return ['latitude' => $latitude, 'longitude' => $longitude];
}
/**
 * Vérifie si les noms de ville correspondent, en tenant compte des mots et de leur ordre.
 * @param string $villeCibleNormalisee Nom de la ville cible, déjà nettoyé et normalisé.
 * @param string $villeStationNormalisee Nom de la ville de la station, déjà nettoyé et normalisé.
 * @return bool True si les noms de ville correspondent, false sinon.
 */
function noms_de_ville_correspondent($villeCibleNormalisee, $villeStationNormalisee)
{
    if ($villeCibleNormalisee === '' || $villeStationNormalisee === '') {
        return false;
    }
    if ($villeStationNormalisee === $villeCibleNormalisee) {
        return true;
    }
    if (strpos($villeStationNormalisee, $villeCibleNormalisee . ' ') === 0) {
        return true;
    }
    if (strpos($villeCibleNormalisee, $villeStationNormalisee . ' ') === 0) {
        return true;
    }
    if (strpos($villeStationNormalisee, $villeCibleNormalisee) !== false) {
        return true;
    }
    if (strpos($villeCibleNormalisee, $villeStationNormalisee) !== false) {
        return true;
    }
    return false;
}
/**
 * Enrichit les données des stations-service avec des informations sur la proximité de la ville recherchée et trie les stations en conséquence.
 * @param array $stations Tableau des stations-service à enrichir et trier.
 * @param string $nomVilleRecherchee Nom de la ville recherchée, déjà nettoyé et normalisé.
 * @param float|string $latitudeVille Latitude de la ville recherchée.
 * @param float|string $longitudeVille Longitude de la ville recherchée.
 * @return array Tableau des stations-service enrichies et triées.
 */
function enrichir_et_trier_stations($stations, $nomVilleRecherchee, $latitudeVille, $longitudeVille)
{
    $nomVilleRechercheeNormalise = nettoyer_texte($nomVilleRecherchee);
    $stationsPreparees = [];
    foreach ($stations as $station) {
        if (!is_array($station)) {
            continue;
        }
        $nomVilleStation = '';
        if (isset($station['ville'])) {
            $nomVilleStation = nettoyer_texte((string) $station['ville']);
        }
        $distanceKm = null;
        $coordonneesStation = coordonnees_station($station);
        if ($coordonneesStation !== null) {
            $distanceKm = calculer_distance_km($latitudeVille, $longitudeVille, $coordonneesStation['latitude'], $coordonneesStation['longitude']);
        }
        $stationDansVille = noms_de_ville_correspondent($nomVilleRechercheeNormalise, $nomVilleStation);
        if ($stationDansVille === false && $distanceKm !== null && $distanceKm <= 2.0) {
            $stationDansVille = true;
        }
        $station['dans_ville'] = $stationDansVille;
        $station['distance_km'] = $distanceKm;
        $stationsPreparees[] = $station;
    }
    usort($stationsPreparees, function ($premiereStation, $deuxiemeStation) {
        $premiereDansVille = !empty($premiereStation['dans_ville']);
        $deuxiemeDansVille = !empty($deuxiemeStation['dans_ville']);
        if ($premiereDansVille && !$deuxiemeDansVille) {
            return -1;
        }
        if (!$premiereDansVille && $deuxiemeDansVille) {
            return 1;
        }
        $distancePremiereStation = $premiereStation['distance_km'] ?? null;
        $distanceDeuxiemeStation = $deuxiemeStation['distance_km'] ?? null;
        if ($distancePremiereStation !== null && $distanceDeuxiemeStation !== null) {
            return $distancePremiereStation <=> $distanceDeuxiemeStation;
        }
        if ($distancePremiereStation !== null) {
            return -1;
        }
        if ($distanceDeuxiemeStation !== null) {
            return 1;
        }
        return strcmp($premiereStation['adresse'] ?? '', $deuxiemeStation['adresse'] ?? '');
    });
    return $stationsPreparees;
}
/**
 * Récupère la première valeur non vide parmi une liste de champs d'une station-service.
 * @param array $station Tableau associatif représentant une station-service.
 * @param array $nomsChamps Liste des noms de champs à vérifier dans l'ordre de priorité.
 * @return string La première valeur non vide trouvée ou une chaîne vide si aucune valeur trouvée.
 */
function valeur_brute_station(array $station, array $nomsChamps)
{
    foreach ($nomsChamps as $nomChamp) {
        if (array_key_exists($nomChamp, $station) && $station[$nomChamp] !== null && $station[$nomChamp] !== '') {
            return $station[$nomChamp];
        }
    }
    return '';
}
function valeur_station($station, $nomsChamps, $valeurParDefaut = '')
{
    foreach ($nomsChamps as $nomChamp) {
        if (isset($station[$nomChamp])) {
            $valeur = $station[$nomChamp];
            if (is_array($valeur)) {
                return implode(', ', $valeur);
            }
            $valeur = trim((string) $valeur);
            if ($valeur !== '') {
                return $valeur;
            }
        }
    }
    return $valeurParDefaut;
}
function prix_station($station, $cle)
{
    if (!isset($station[$cle]) || $station[$cle] === null || $station[$cle] === '') {
        return '';
    }
    return number_format((float) $station[$cle], 3, ',', ' ');
}
function liste_services_station($station)
{
    $services = $station['services_service'] ?? '';
    if (is_array($services)) {
        $listeServices = [];
        foreach ($services as $service) {
            $service = trim((string) $service);
            if ($service !== '') {
                $listeServices[] = $service;
            }
        }
        return $listeServices;
    }
    $services = trim((string) $services);
    if ($services === '') {
        return [];
    }
    $listeServices = [];
    $elements = explode(';', $services);
    foreach ($elements as $service) {
        $service = trim($service);
        if ($service !== '') {
            $listeServices[] = $service;
        }
    }
    return $listeServices;
}
function carburants_disponibles_station($station)
{
    $carburants = $station['carburants_disponibles'] ?? '';
    if (is_array($carburants)) {
        $listeCarburants = [];
        foreach ($carburants as $carburant) {
            $carburant = trim((string) $carburant);
            if ($carburant !== '') {
                $listeCarburants[] = $carburant;
            }
        }
        return $listeCarburants;
    }
    $carburants = trim((string) $carburants);
    if ($carburants === '') {
        return [];
    }
    $listeCarburants = [];
    $elements = explode(';', $carburants);
    foreach ($elements as $carburant) {
        $carburant = trim($carburant);
        if ($carburant !== '') {
            $listeCarburants[] = $carburant;
        }
    }
    return $listeCarburants;
}
/**
 * Récupère un film aléatoire de Studio Ghibli à partir de l'API.
 * @return array|null Tableau associatif représentant le film ou null en cas d'erreur.
 */
function recuperer_film_ghibli_aleatoire()
{
    $films = lire_api_films_json('https://ghibliapi.vercel.app/films');
    if (!is_array($films) || empty($films)) {
        return null;
    }
    $index = array_rand($films);
    if (!isset($films[$index]) || !is_array($films[$index])) {
        return null;
    }
    return $films[$index];
}
function trouver_nom_region($regions, $codeRegion)
{
    foreach ($regions as $region) {
        $code = $region['code_region'] ?? '';
        if ($code === $codeRegion) {
            return $region['nom_region'] ?? '';
        }
    }
    return '';
}
/**
 * Initialise le fichier CSV pour enregistrer l'activité des visiteurs et des recherches.
 * Si le fichier existe déjà, il ne fait rien. Sinon, il crée le fichier avec les en-têtes de colonnes.
 */
function initialiser_csv_activite()
{
    $dossierCsv = __DIR__ . '/../csv';
    if (!is_dir($dossierCsv)) {
        mkdir($dossierCsv, 0777, true);
    }
    $cheminFichierActivite = chemin_csv('recherches.csv');
    if (is_file($cheminFichierActivite)) {
        return;
    }
    $fichier = fopen($cheminFichierActivite, 'w');
    if ($fichier === false) {
        return;
    }
    $colonnes = ['ville_consultee', 'departement_recherche', 'region_recherche', 'date_recherche', 'heure_recherche', 'mode_recherche'];
    fputcsv($fichier, $colonnes, ',', '"', '\\');
    fclose($fichier);
}
/**
 * Enregistre la visite d'un utilisateur dans le fichier CSV d'activité, en utilisant un cookie pour éviter les doublons.
 * Si le cookie indique que l'utilisateur a déjà été enregistré, la fonction ne fait rien. Sinon, elle enregistre une ligne avec les informations de la visite.
 */
function enregistrer_visiteur()
{
    initialiser_csv_activite();
    $nomCookie = 'carbuscope_visiteur_unique';
    if (isset($_COOKIE[$nomCookie]) && $_COOKIE[$nomCookie] === '1') {
        return;
    }
    if (!headers_sent()) {
        setcookie($nomCookie, '1', time() + 31536000, '/projet/');
    }
    $_COOKIE[$nomCookie] = '1';
    $fichier = fopen(chemin_csv('recherches.csv'), 'a');
    if ($fichier === false) {
        return;
    }
    $ligneVisiteur = ['', '', '', date('Y-m-d'), date('H:i:s'), 'visiteur'];
    fputcsv($fichier, $ligneVisiteur, ',', '"', '\\');
    fclose($fichier);
}
/**
 * Enregistre une recherche effectuée par un utilisateur dans le fichier CSV d'activité.
 * La fonction prend en compte les paramètres de la recherche (ville, département, région, mode de recherche) et enregistre une ligne avec ces informations.
 * Si les trois paramètres de localisation sont vides, la fonction ne fait rien. Sinon, elle enregistre la recherche.
 * @param string $ville Ville recherchée (optionnel).
 * @param string $departement Département recherché (optionnel).
 * @param string $region Région recherchée (optionnel).
 * @param string $modeRecherche Mode de recherche utilisé (optionnel, par défaut 'ville').
 */
function enregistrer_recherche($ville, $departement, $region, $modeRecherche = 'ville')
{
    $ville = trim($ville);
    $departement = trim($departement);
    $region = trim($region);
    $modeRecherche = trim($modeRecherche);
    if ($modeRecherche === '') {
        $modeRecherche = 'ville';
    }
    if ($ville === '' && $departement === '' && $region === '') {
        return;
    }
    initialiser_csv_activite();
    $fichier = fopen(chemin_csv('recherches.csv'), 'a');
    if ($fichier === false) {
        return;
    }
    $ligneRecherche = [$ville, $departement, $region, date('Y-m-d'), date('H:i:s'), $modeRecherche];
    fputcsv($fichier, $ligneRecherche, ',', '"', '\\');
    fclose($fichier);
}
function cles_prix_carburants()
{
    return [
        'gazole_prix' => 'Gazole',
        'sp95_prix' => 'SP95',
        'sp98_prix' => 'SP98',
        'e10_prix' => 'E10',
        'e85_prix' => 'E85',
        'gplc_prix' => 'GPLc'
    ];
}
/**
 * Trouve le carburant le moins cher disponible dans une station-service.
 * @param array $station Tableau associatif représentant une station-service.
 * @return array|null Tableau avec 'cle', 'label' et 'prix' du carburant le moins cher ou null si aucun prix disponible.
 */
function meilleur_prix_station($station)
{
    $meilleur = null;
    $cles = cles_prix_carburants();
    foreach ($cles as $cle => $label) {
        if (!isset($station[$cle]) || $station[$cle] === null || $station[$cle] === '') {
            continue;
        }
        $prix = (float) $station[$cle];
        if ($prix <= 0) {
            continue;
        }
        if ($meilleur === null || $prix < $meilleur['prix']) {
            $meilleur = ['cle' => $cle, 'label' => $label, 'prix' => $prix];
        }
    }
    return $meilleur;
}
/**
 * Compare deux stations-service pour les trier par prix, en tenant compte de la proximité de la ville recherchée.
 * @param array $premiereStation Tableau associatif représentant la première station-service.
 * @param array $deuxiemeStation Tableau associatif représentant la deuxième station-service.
 * @return int -1 si la première station est moins chère, 1 si la deuxième station est moins chère, 0 si égalité.
 */
function comparer_stations_par_prix($premiereStation, $deuxiemeStation)
{
    $premiereDansVille = !empty($premiereStation['dans_ville']);
    $deuxiemeDansVille = !empty($deuxiemeStation['dans_ville']);
    if ($premiereDansVille && !$deuxiemeDansVille) {
        return -1;
    }
    if (!$premiereDansVille && $deuxiemeDansVille) {
        return 1;
    }
    $meilleurPrixPremiereStation = meilleur_prix_station($premiereStation);
    $meilleurPrixDeuxiemeStation = meilleur_prix_station($deuxiemeStation);
    if ($meilleurPrixPremiereStation !== null && $meilleurPrixDeuxiemeStation !== null) {
        return $meilleurPrixPremiereStation['prix'] <=> $meilleurPrixDeuxiemeStation['prix'];
    }
    if ($meilleurPrixPremiereStation !== null) {
        return -1;
    }
    if ($meilleurPrixDeuxiemeStation !== null) {
        return 1;
    }
    $distancePremiereStation = $premiereStation['distance_km'] ?? null;
    $distanceDeuxiemeStation = $deuxiemeStation['distance_km'] ?? null;
    if ($distancePremiereStation !== null && $distanceDeuxiemeStation !== null) {
        return $distancePremiereStation <=> $distanceDeuxiemeStation;
    }
    if ($distancePremiereStation !== null) {
        return -1;
    }
    if ($distanceDeuxiemeStation !== null) {
        return 1;
    }
    return strcmp($premiereStation['adresse'] ?? '', $deuxiemeStation['adresse'] ?? '');
}
/**
 * Trie un tableau de stations-service par prix, en tenant compte de la proximité de la ville recherchée.
 * @param array $stations Tableau des stations-service à trier.
 * @return array Tableau des stations-service triées par prix.
 */
function trier_stations_par_prix($stations)
{
    usort($stations, 'comparer_stations_par_prix');
    return $stations;
}
function calculer_resume_recherche($stations)
{
    $resultat = [
        'total' => count($stations),
        'stations_dans_ville' => 0,
        'stations_autour' => 0,
        'station_moins_chere' => null,
        'prix_moyen_le_moins_cher' => null
    ];
    $sommeDesMeilleursPrix = 0;
    $nombreDeStationsAvecPrix = 0;
    foreach ($stations as $station) {
        if (!empty($station['dans_ville'])) {
            $resultat['stations_dans_ville']++;
        } else {
            $resultat['stations_autour']++;
        }
        $prixLePlusBas = meilleur_prix_station($station);
        if ($prixLePlusBas !== null) {
            $sommeDesMeilleursPrix += $prixLePlusBas['prix'];
            $nombreDeStationsAvecPrix++;
            if ($resultat['station_moins_chere'] === null || $prixLePlusBas['prix'] < $resultat['station_moins_chere']['prix']) {
                $resultat['station_moins_chere'] = [
                    'prix' => $prixLePlusBas['prix'],
                    'carburant' => $prixLePlusBas['label'],
                    'adresse' => valeur_station($station, ['adresse'], 'Adresse non disponible'),
                    'ville' => valeur_station($station, ['ville'], 'Ville inconnue')
                ];
            }
        }
    }
    if ($nombreDeStationsAvecPrix > 0) {
        $resultat['prix_moyen_le_moins_cher'] = $sommeDesMeilleursPrix / $nombreDeStationsAvecPrix;
    }
    return $resultat;
}
/**
 * Trouve la clé de prix correspondante à un carburant sélectionné.
 * @param string $carburantSelectionne Le carburant sélectionné (ex: 'gazole', 'sp95', etc.).
 * @return string|null La clé de prix correspondante (ex: 'gazole_prix') ou null si non trouvée.
 */
function cle_prix_depuis_carburant(string $carburantSelectionne)
{
    $correspondances = ['gazole' => 'gazole_prix', 'sp95' => 'sp95_prix','sp98' => 'sp98_prix','e10' => 'e10_prix','e85' => 'e85_prix','gplc' => 'gplc_prix'];
    if (isset($correspondances[$carburantSelectionne])) {
        return $correspondances[$carburantSelectionne];
    }
    return null;
}
/**
 * Récupère le prix numérique d'un carburant dans une station-service, en tenant compte de la clé de prix.
 * @param array $station Tableau associatif représentant une station-service.
 * @param string $clePrix La clé de prix à vérifier (ex: 'gazole_prix').
 * @return float|null Le prix numérique du carburant ou null si non disponible ou invalide.
 */
function prix_numerique_station(array $station, string $clePrix)
{
    if (!isset($station[$clePrix]) || $station[$clePrix] === null) {
        return null;
    }
    $valeurPrix = trim((string) $station[$clePrix]);
    if ($valeurPrix === '') {
        return null;
    }
    $valeurPrix = str_replace(',', '.', $valeurPrix);
    $prix = (float) $valeurPrix;
    if ($prix <= 0) {
        return null;
    }
    return $prix;
}
/**
 * Filtre les stations-service en fonction du carburant sélectionné.
 * @param array $stations Tableau des stations-service à filtrer.
 * @param string $carburantSelectionne Le carburant sélectionné (ex: 'gazole', 'sp95', etc.) ou 'tous' pour ne pas filtrer.
 * @return array Tableau des stations-service filtrées en fonction du carburant sélectionné.
 */
function filtrer_stations_par_carburant_selectionne(array $stations, string $carburantSelectionne): array
{
    if ($carburantSelectionne === 'tous') {
        return $stations;
    }
    $clePrix = cle_prix_depuis_carburant($carburantSelectionne);
    if ($clePrix === null) {
        return $stations;
    }
    $stationsFiltrees = [];
    foreach ($stations as $station) {
        $prix = prix_numerique_station($station, $clePrix);
        if ($prix !== null) {
            $stationsFiltrees[] = $station;
        }
    }
    return $stationsFiltrees;
}
/**
 * Compare deux stations-service pour les trier en fonction d'un carburant sélectionné, en tenant compte de la proximité de la ville recherchée.
 * @param array $premiereStation Tableau associatif représentant la première station-service.
 * @param array $deuxiemeStation Tableau associatif représentant la deuxième station-service.
 * @param string $clePrix La clé de prix à vérifier pour le carburant sélectionné (ex: 'gazole_prix').
 * @return int -1 si la première station est moins chère, 1 si la deuxième station est moins chère, 0 si égalité.
 */
function comparer_stations_par_carburant($premiereStation, $deuxiemeStation, $clePrix)
{
    $premiereDansVille = !empty($premiereStation['dans_ville']);
    $deuxiemeDansVille = !empty($deuxiemeStation['dans_ville']);
    if ($premiereDansVille && !$deuxiemeDansVille) {
        return -1;
    }
    if (!$premiereDansVille && $deuxiemeDansVille) {
        return 1;
    }
    $prixPremiereStation = prix_numerique_station($premiereStation, $clePrix);
    $prixDeuxiemeStation = prix_numerique_station($deuxiemeStation, $clePrix);
    if ($prixPremiereStation !== null && $prixDeuxiemeStation !== null) {
        return $prixPremiereStation <=> $prixDeuxiemeStation;
    }
    if ($prixPremiereStation !== null) {
        return -1;
    }
    if ($prixDeuxiemeStation !== null) {
        return 1;
    }
    $distancePremiereStation = $premiereStation['distance_km'] ?? null;
    $distanceDeuxiemeStation = $deuxiemeStation['distance_km'] ?? null;
    if ($distancePremiereStation !== null && $distanceDeuxiemeStation !== null) {
        return $distancePremiereStation <=> $distanceDeuxiemeStation;
    }
    if ($distancePremiereStation !== null) {
        return -1;
    }
    if ($distanceDeuxiemeStation !== null) {
        return 1;
    }
    return strcmp($premiereStation['adresse'] ?? '', $deuxiemeStation['adresse'] ?? '');
}
/**
 * Trie les stations-service en fonction du carburant sélectionné, en tenant compte de la proximité de la ville recherchée.
 * @param array $stations Tableau des stations-service à trier.
 * @param string $carburantSelectionne Le carburant sélectionné (ex: 'gazole', 'sp95', etc.) ou 'tous' pour trier par le meilleur prix disponible.
 * @return array Tableau des stations-service triées en fonction du carburant sélectionné.
 */
function trier_stations_par_carburant_selectionne(array $stations, string $carburantSelectionne): array
{
    $clePrix = cle_prix_depuis_carburant($carburantSelectionne);
    if ($clePrix === null) {
        return trier_stations_par_prix($stations);
    }
    usort($stations, function ($premiereStation, $deuxiemeStation) use ($clePrix) {
        return comparer_stations_par_carburant($premiereStation, $deuxiemeStation, $clePrix);
    });
    return $stations;
}
/**
 * Prépare les stations-service à afficher en fonction du mode d'affichage et du carburant sélectionné.
 * @param array $stations Tableau des stations-service à préparer.
 * @param string $modeAffichage Le mode d'affichage sélectionné (ex: 'prix', 'carburant', etc.).
 * @param string $carburantSelectionne Le carburant sélectionné (ex: 'gazole', 'sp95', etc.) ou 'tous' pour ne pas filtrer.
 * @return array Tableau des stations-service préparées pour l'affichage.
 */
function preparer_stations_selon_affichage(array $stations, string $modeAffichage, string $carburantSelectionne): array
{
    $stationsFiltrees = filtrer_stations_par_carburant_selectionne($stations, $carburantSelectionne);
    if ($modeAffichage !== 'prix') {
        return $stationsFiltrees;
    }
    if ($carburantSelectionne === 'tous') {
        return trier_stations_par_prix($stationsFiltrees);
    }
    return trier_stations_par_carburant_selectionne($stationsFiltrees, $carburantSelectionne);
}
function lire_statistiques_site()
{
    initialiser_csv_activite();
    $lignes = lire_csv(chemin_csv('recherches.csv'));
    $stats = ['total_visiteurs' => 0, 'total_recherches' => 0, 'villes_top' => []];
    foreach ($lignes as $ligne) {
        $modeRecherche = isset($ligne['mode_recherche']) ? trim($ligne['mode_recherche']) : '';
        $ville = isset($ligne['ville_consultee']) ? trim($ligne['ville_consultee']) : '';
        if ($modeRecherche === 'visiteur') {
            $stats['total_visiteurs']++;
            continue;
        }
        $stats['total_recherches']++;
        if ($ville !== '') {
            if (!isset($stats['villes_top'][$ville])) {
                $stats['villes_top'][$ville] = 0;
            }
            $stats['villes_top'][$ville]++;
        }
    }
    arsort($stats['villes_top']);
    $stats['villes_top'] = array_slice($stats['villes_top'], 0, 10, true);
    return $stats;
}
/**
 * Mémorise une valeur dans un cookie pour les résultats de recherche, en s'assurant que les en-têtes ne sont pas déjà envoyés.
 * @param string $nomCookie Le nom du cookie à créer ou mettre à jour.
 * @param string $valeurCookie La valeur à stocker dans le cookie.
 * @param int $expirationCookie Le timestamp d'expiration du cookie (en secondes depuis la date Unix).
 */
function memoriser_cookie_resultats(string $nomCookie, string $valeurCookie, int $expirationCookie): void
{
    if (!headers_sent()) {
        setcookie($nomCookie, $valeurCookie, $expirationCookie, '/projet/');
    }
    $_COOKIE[$nomCookie] = $valeurCookie;
}
function lire_valeur_cookie(string $nomCookie, string $valeurDefaut = ''): string
{
    if (!isset($_COOKIE[$nomCookie])) {
        return $valeurDefaut;
    }
    if (is_array($_COOKIE[$nomCookie])) {
        return $valeurDefaut;
    }
    return trim((string) $_COOKIE[$nomCookie]);
}
function lignes_prix_station(array $station, string $carburantSelectionne = 'tous'): array
{
    $cles = cles_prix_carburants();
    if ($carburantSelectionne !== 'tous') {
        $clePrix = cle_prix_depuis_carburant($carburantSelectionne);
        if ($clePrix === null || !isset($cles[$clePrix])) {
            return [];
        }
        $cles = [$clePrix => $cles[$clePrix]];
    }
    $lignes = [];
    foreach ($cles as $clePrix => $nomCarburant) {
        $prix = prix_numerique_station($station, $clePrix);
        if ($prix === null) {
            continue;
        }
        $lignes[] = $nomCarburant . ' : ' . number_format($prix, 3, ',', ' ') . ' €';
    }
    return $lignes;
}
/**
 * Vérifie strictement si une station est déclarée ouverte 24h/24.
 * Les valeurs vides ou ambiguës ne sont pas acceptées.
 *
 * @param array $station Station-service.
 * @return bool Vrai si la station est explicitement ouverte 24h/24.
 */
function station_ouverte_24h(array $station): bool
{
    $valeursPossibles = [
        valeur_brute_station($station, ['horaires_automate_24_24']),
        valeur_brute_station($station, ['automate_24_24']),
        valeur_brute_station($station, ['automate-24-24']),
        valeur_brute_station($station, ['@automate-24-24']),
        valeur_brute_station($station, ['ouvert_24_24'])
    ];
    $horairesBruts = valeur_brute_station($station, ['horaires_jour', 'horaires', 'horaires_texte']);
    $horairesTableau = transformer_horaires_en_tableau($horairesBruts);
    if (is_array($horairesTableau)) {
        $valeursPossibles[] = extraire_valeur_horaire_station($horairesTableau, ['@automate-24-24', 'automate-24-24', 'automate_24_24', 'automate24h']);
    }
    foreach ($valeursPossibles as $valeur) {
        if (is_array($valeur)) {
            continue;
        }
        $valeurNormalisee = nettoyer_texte((string) $valeur);
        if (in_array($valeurNormalisee, ['1', 'oui', 'true', 'vrai', 'yes', '24', '24h', '24 24', '24h 24'], true)) {
            return true;
        }
    }
    return false;
}
/**
 * Vérifie et normalise la distance d'une station-service à la ville recherchée.
 *
 * @param mixed $distanceKm Distance brute en kilomètres.
 * @return float|null Distance normalisée en kilomètres ou null si invalide ou non disponible.
 */
function verifier_distance_station($distanceKm): ?float
{
    if ($distanceKm === null || $distanceKm === '') {
        return null;
    }
    if (is_string($distanceKm)) {
        $distanceKm = str_replace(',', '.', trim($distanceKm));
    }
    if (!is_numeric($distanceKm)) {
        return null;
    }
    $distance = (float) $distanceKm;
    if ($distance < 0 || $distance > 500) {
        return null;
    }
    return $distance;
}
/**
 * Détermine l'état d'ouverture d'une station-service.
 *
 * @param array $station Station-service.
 * @return array Texte affiché et classe CSS associée.
 */
function determiner_etat_station(array $station): array
{
    if (station_ouverte_24h($station)) {
        return [
            'texte' => traduire('open_24h'),
            'classe' => 'etat-station-ouverte'
        ];
    }
    $horairesAffiches = preparer_affichage_horaires_station($station);
    if (!empty($horairesAffiches['est_24h'])) {
        return [
            'texte' => traduire('open_24h'),
            'classe' => 'etat-station-ouverte'
        ];
    }
    if (($horairesAffiches['classe'] ?? '') === 'horaire-station-fermee') {
        return [
            'texte' => traduire('closed'),
            'classe' => 'etat-station-fermee'
        ];
    }
    $ouvert = valeur_station($station, ['ouvert', 'est_ouverte', 'etat']);
    $ouvertNormalise = nettoyer_texte($ouvert);
    if (in_array($ouvertNormalise, ['1', 'oui', 'true', 'vrai', 'yes', 'open', 'ouverte', 'ouvert'], true)) {
        return [
            'texte' => traduire('open'),
            'classe' => 'etat-station-ouverte'
        ];
    }
    if (in_array($ouvertNormalise, ['0', 'non', 'false', 'faux', 'no', 'closed', 'fermee', 'ferme'], true)) {
        return [
            'texte' => traduire('closed'),
            'classe' => 'etat-station-fermee'
        ];
    }
    if (($horairesAffiches['classe'] ?? '') === 'horaire-station-detaille') {
        return [
            'texte' => traduire('hours_available'),
            'classe' => 'etat-station-inconnue'
        ];
    }
    return [
        'texte' => traduire('opening_state_unspecified'),
        'classe' => 'etat-station-inconnue'
    ];
}
/**
 * Normalise une heure venant de l'API : 800, 08h00, 08.00 deviennent 08:00.
 *
 * @param mixed $heure Heure brute.
 * @return string Heure normalisée ou chaîne vide.
 */
function normaliser_heure_station($heure): string
{
    $heure = trim((string) $heure);
    if ($heure === '') {
        return '';
    }
    $heure = str_replace(['h', 'H', '.'], ':', $heure);
    $heure = preg_replace('/[^0-9:]/', '', $heure);
    if ($heure === null || $heure === '') {
        return '';
    }
    if (preg_match('/^([0-9]{1,2}):([0-9]{1,2})$/', $heure, $m) === 1) {
        $h = (int) $m[1];
        $min = (int) $m[2];
        if ($h >= 0 && $h <= 24 && $min >= 0 && $min <= 59) {
            return sprintf('%02d:%02d', $h, $min);
        }
    }
    if (preg_match('/^[0-9]{3,4}$/', $heure) === 1) {
        $heure = str_pad($heure, 4, '0', STR_PAD_LEFT);
        $h = (int) substr($heure, 0, 2);
        $min = (int) substr($heure, 2, 2);
        if ($h >= 0 && $h <= 24 && $min >= 0 && $min <= 59) {
            return sprintf('%02d:%02d', $h, $min);
        }
    }
    return '';
}
/**
 * Transforme un champ d'horaires JSON ou tableau en tableau exploitable.
 *
 * @param mixed $valeur Valeur brute.
 * @return array|null Tableau d'horaires ou null.
 */
function transformer_horaires_en_tableau($valeur): ?array
{
    if (is_array($valeur)) {
        return $valeur;
    }
    if (!is_string($valeur)) {
        return null;
    }
    $texte = trim($valeur);
    if ($texte === '' || ($texte[0] !== '{' && $texte[0] !== '[')) {
        return null;
    }
    $donnees = json_decode($texte, true);
    if (!is_array($donnees)) {
        return null;
    }
    return $donnees;
}
function extraire_valeur_horaire_station(array $tableau, array $cles): string
{
    foreach ($cles as $cle) {
        if (isset($tableau[$cle]) && !is_array($tableau[$cle])) {
            $valeur = trim((string) $tableau[$cle]);
            if ($valeur !== '') {
                return $valeur;
            }
        }
    }
    foreach (['@attributes', 'attributes'] as $cleAttributs) {
        if (!isset($tableau[$cleAttributs]) || !is_array($tableau[$cleAttributs])) {
            continue;
        }
        foreach ($cles as $cle) {
            $cleSimple = ltrim($cle, '@');
            if (isset($tableau[$cleAttributs][$cleSimple]) && !is_array($tableau[$cleAttributs][$cleSimple])) {
                $valeur = trim((string) $tableau[$cleAttributs][$cleSimple]);
                if ($valeur !== '') {
                    return $valeur;
                }
            }
        }
    }
    return '';
}
function normaliser_liste_horaires_station($valeur): array
{
    if (!is_array($valeur)) {
        return [];
    }
    if (isset($valeur['@id']) || isset($valeur['id']) || isset($valeur['@nom']) || isset($valeur['nom']) || isset($valeur['horaire']) || isset($valeur['horaires']) || isset($valeur['@ouverture']) || isset($valeur['ouverture'])) {
        return [$valeur];
    }
    return $valeur;
}
function nettoyer_texte_horaires_station(string $texte): string
{
    $texte = trim(html_entity_decode($texte, ENT_QUOTES, 'UTF-8'));
    if ($texte === '') {
        return '';
    }
    $normalise = nettoyer_texte($texte);
    $valeursInvalides = ['', '0', '1', 'oui', 'non', 'true', 'false', 'vrai', 'faux', 'yes', 'no', 'null', 'undefined', 'nan', 'non precise', 'non precisee', 'non precises', 'not specified', 'not available', '{}', '[]', 'array'];
    if (in_array($normalise, $valeursInvalides, true)) {
        return '';
    }
    if (strpos($texte, '{') !== false || strpos($texte, '[') !== false || strpos($texte, '@') !== false) {
        return '';
    }
    $texte = str_replace(["\r\n", "\r"], "\n", $texte);
    $texte = preg_replace('/[ \t]+/u', ' ', $texte);
    if ($texte === null) {
        return '';
    }
    $jours = 'Lundi|Mardi|Mercredi|Jeudi|Vendredi|Samedi|Dimanche|Monday|Tuesday|Wednesday|Thursday|Friday|Saturday|Sunday';
    $texte = preg_replace('/\b(' . $jours . ')\s*(?=[0-9])/u', '$1 : ', (string) $texte);
    $texte = preg_replace('/\b(' . $jours . ')\s*:\s*/u', "\n$1 : ", (string) $texte);
    if ($texte === null) {
        return '';
    }
    $lignes = preg_split('/\n+/u', trim($texte));
    if (!is_array($lignes)) {
        return '';
    }
    $lignesPropres = [];
    foreach ($lignes as $ligne) {
        $ligne = trim($ligne, " \t,;");
        if ($ligne === '') {
            continue;
        }
        $ligne = preg_replace('/(?<=\d)\.(?=\d{2})/u', ':', $ligne);
        $ligne = preg_replace('/\s*-\s*/u', '-', (string) $ligne);
        $ligne = preg_replace('/\s*,\s*/u', ', ', (string) $ligne);
        $ligne = preg_replace('/\s{2,}/u', ' ', (string) $ligne);
        $ligne = preg_replace('/00:00\s*-\s*00:00/u', '24h/24', (string) $ligne);
$ligne = preg_replace('/0:00\s*-\s*0:00/u', '24h/24', (string) $ligne);
$ligne = preg_replace('/00:01\s*-\s*23:59/u', '24h/24', (string) $ligne);
$ligne = preg_replace('/0:01\s*-\s*23:59/u', '24h/24', (string) $ligne);
$ligne = preg_replace('/00:00\s*-\s*23:59/u', '24h/24', (string) $ligne);
$ligne = preg_replace('/0:00\s*-\s*23:59/u', '24h/24', (string) $ligne);
        if ($ligne !== null && trim($ligne) !== '') {
            $lignesPropres[] = trim($ligne);
        }
    }
    return implode("\n", array_values(array_unique($lignesPropres)));
}
/**
 * Prépare l'affichage fiable des horaires d'une station.
 * La fonction affiche 24h/24 si c'est explicite, affiche les horaires détaillés
 * si l'API les donne, sinon affiche seulement "horaires non précisés".
 *
 * @param array $station Station-service.
 * @return array Texte des horaires, indicateur 24h et classe CSS.
 */
function formater_tableau_horaires_station(array $donnees): string
{
    $sourceJours = $donnees['jour'] ?? $donnees['jours'] ?? [];
    if ($sourceJours === [] && isset($donnees['horaire']) && is_array($donnees['horaire'])) {
        $sourceJours = $donnees['horaire']['jour'] ?? $donnees['horaire']['jours'] ?? [];
    }
    if ($sourceJours === [] && isset($donnees['horaires']) && is_array($donnees['horaires'])) {
        $sourceJours = $donnees['horaires']['jour'] ?? $donnees['horaires']['jours'] ?? [];
    }
    if ($sourceJours === [] && isset($donnees['pdv_horaires']) && is_array($donnees['pdv_horaires'])) {
        $sourceJours = $donnees['pdv_horaires']['jour'] ?? $donnees['pdv_horaires']['jours'] ?? [];
    }
    $jours = normaliser_liste_horaires_station($sourceJours);
    if ($jours === []) {
        return '';
    }
    $joursParId = ['1' => 'Lundi', '2' => 'Mardi','3' => 'Mercredi','4' => 'Jeudi','5' => 'Vendredi', '6' => 'Samedi', '7' => 'Dimanche'
    ];
    $lignes = [];
    foreach ($jours as $jour) {
        if (!is_array($jour)) {
            continue;
        }
        $nomJour = extraire_valeur_horaire_station($jour, ['@nom', 'nom', 'jour', '@jour']);
        if ($nomJour === '') {
            $idJour = extraire_valeur_horaire_station($jour, ['@id', 'id']);
            $nomJour = $joursParId[$idJour] ?? '';
        }
        if ($nomJour === '') {
            continue;
        }
        $ferme = nettoyer_texte(extraire_valeur_horaire_station($jour, ['@ferme', 'ferme', 'closed']));
        if (in_array($ferme, ['1', 'oui', 'true', 'vrai', 'yes', 'ferme', 'fermee', 'closed'], true)) {
            $lignes[] = $nomJour . ' : ' . traduire('closed');
            continue;
        }
        $plages = normaliser_liste_horaires_station(
            $jour['horaire'] ?? $jour['horaires'] ?? $jour['plage'] ?? $jour['plages'] ?? []
        );
        if ($plages === []) {
            continue;
        }
        $plagesTexte = [];
        foreach ($plages as $plage) {
            if (!is_array($plage)) {
                continue;
            }
            $ouverture = normaliser_heure_station(
                extraire_valeur_horaire_station($plage, ['@ouverture', 'ouverture', 'debut', '@debut', 'start'])
            );
            $fermeture = normaliser_heure_station(
                extraire_valeur_horaire_station($plage, ['@fermeture', 'fermeture', 'fin', '@fin', 'end'])
            );
            if ($ouverture === '' || $fermeture === '') {
                continue;
            }
            if ($ouverture === '00:00' && $fermeture === '00:00') {
                $plagesTexte[] = '24h/24';
                continue;
            }
            if ($ouverture === '00:00' && in_array($fermeture, ['23:59', '24:00'], true)) {
                $plagesTexte[] = '24h/24';
                continue;
            }
            if ($ouverture === '00:01' && $fermeture === '23:59') {
                $plagesTexte[] = '24h/24';
                continue;
            }
            if ($ouverture !== $fermeture) {
                $plagesTexte[] = $ouverture . '-' . $fermeture;
            }
        }
        $plagesTexte = array_values(array_unique($plagesTexte));
        if ($plagesTexte !== []) {
            $lignes[] = $nomJour . ' : ' . implode(', ', $plagesTexte);
        }
    }
    return implode("\n", $lignes);
}
function chercher_horaires_station($donnees): string
{
    if (!is_array($donnees)) {
        return nettoyer_texte_horaires_station((string) $donnees);
    }
   $clesPrioritaires = ['horaires_jour','horaires', 'horaire', 'pdv_horaires','horaires_texte', 'opening_hours','openingHours', 'hours' ];
    foreach ($clesPrioritaires as $cle) {
        if (!array_key_exists($cle, $donnees)) {
            continue;
        }
        $valeur = $donnees[$cle];
        if (is_array($valeur)) {
            $texte = formater_tableau_horaires_station($valeur);
            if ($texte !== '') {
                return $texte;
            }
            $texte = chercher_horaires_station($valeur);
            if ($texte !== '') {
                return $texte;
            }
            continue;
        }
        $tableau = transformer_horaires_en_tableau($valeur);
        if (is_array($tableau)) {
            $texte = formater_tableau_horaires_station($tableau);
            if ($texte !== '') {
                return $texte;
            }
            $texte = chercher_horaires_station($tableau);
            if ($texte !== '') {
                return $texte;
            }
            continue;
        }
        $texte = nettoyer_texte_horaires_station((string) $valeur);
        if ($texte !== '') {
            return $texte;
        }
    }
    $texte = formater_tableau_horaires_station($donnees);
    if ($texte !== '') {
        return $texte;
    }
    foreach ($donnees as $valeur) {
        if (!is_array($valeur)) {
            continue;
        }
        $texte = chercher_horaires_station($valeur);
        if ($texte !== '') {
            return $texte;
        }
    }
    return '';
}
/**
 * Prépare l'affichage des horaires d'une station-service en déterminant si elle est ouverte 24h/24, fermée ou si les horaires sont détaillés.
 *
 * @param array $station Station-service.
 * @return array Tableau contenant le texte à afficher, un indicateur si la station est ouverte 24h/24 et la classe CSS associée.
 */
function preparer_affichage_horaires_station(array $station): array
{
    $retourInconnu = [
        'texte' => '',
        'est_24h' => false,
        'classe' => 'horaire-station-inconnu'
    ];
    $retour24h = [
        'texte' => traduire('open_24h'),
        'est_24h' => true,
        'classe' => 'horaire-station-24h'
    ];
    if (station_ouverte_24h($station)) {
        return $retour24h;
    }
    $texteHoraires = chercher_horaires_station($station);
    if ($texteHoraires === '') {
        return $retourInconnu;
    }
    $lignes = preg_split('/\n+/u', $texteHoraires);
    $lignes24h = 0;
    $lignesFermees = 0;
    $totalLignes = 0;
    if (is_array($lignes)) {
        foreach ($lignes as $ligne) {
            $ligne = trim($ligne);
            if ($ligne === '') {
                continue;
            }
            $totalLignes++;
            if (strpos($ligne, '24h/24') !== false) {
                $lignes24h++;
            }
            $ligneNormalisee = nettoyer_texte($ligne);
            if (
                strpos($ligneNormalisee, 'ferme') !== false ||
                strpos($ligneNormalisee, 'fermee') !== false ||
                strpos($ligneNormalisee, 'closed') !== false
            ) {
                $lignesFermees++;
            }
        }
    }
    if ($totalLignes >= 7 && $lignes24h >= 7) {
        return $retour24h;
    }
    if ($totalLignes >= 7 && $lignesFermees >= 7) {
        return [
            'texte' => traduire('closed'),
            'est_24h' => false,
            'classe' => 'horaire-station-fermee'
        ];
    }
    return [
        'texte' => $texteHoraires,
        'est_24h' => false,
        'classe' => 'horaire-station-detaille'
    ];
}