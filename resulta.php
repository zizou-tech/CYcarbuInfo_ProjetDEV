<?php
require_once __DIR__ . '/includes/functions.inc.php';

$expirationCookiesUtilisateur = time() + 31536000;
$ville = trim($_GET['ville'] ?? '');
$codeDepartement = trim($_GET['departement'] ?? ($_COOKIE['dernier_departement_consulte'] ?? ''));
$autourIp = trim($_GET['autour_ip'] ?? '') === '1';
$messageMemoire = '';

$modesAffichageAutorises = ['general', 'prix', 'services', 'complet'];
$modeAffichage = trim($_GET['affichage'] ?? $_COOKIE['mode_affichage_resultats'] ?? 'general');

if (!in_array($modeAffichage, $modesAffichageAutorises, true)) {
    $modeAffichage = 'general';
}

$carburantsAutorises = [
    'tous' => traduire('all_fuels'),
    'gazole' => 'Gazole',
    'sp95' => 'SP95',
    'sp98' => 'SP98',
    'e10' => 'E10',
    'e85' => 'E85',
    'gplc' => 'GPLc'
];

$carburantSelectionne = strtolower(
    trim($_GET['carburant'] ?? $_COOKIE['carburant_prefere_resultats'] ?? 'tous')
);

if (!isset($carburantsAutorises[$carburantSelectionne])) {
    $carburantSelectionne = 'tous';
}

if (!array_key_exists($carburantSelectionne, $carburantsAutorises)) {
    $carburantSelectionne = 'tous';
}

memoriser_cookie_resultats('mode_affichage_resultats', $modeAffichage, $expirationCookiesUtilisateur);
memoriser_cookie_resultats('carburant_prefere_resultats', $carburantSelectionne, $expirationCookiesUtilisateur);

$afficherBlocGeneral = true;
$afficherBlocPrix = in_array($modeAffichage, ['prix', 'complet'], true);
$afficherBlocServices = in_array($modeAffichage, ['services', 'complet'], true);

if ($ville === '' && !$autourIp) {
    $villeMemoire = lire_valeur_cookie('derniere_ville_consultee');

    if ($villeMemoire !== '') {
        $ville = $villeMemoire;
        $messageMemoire = traduire('cookie_auto_results');
    }
}

$stations = [];
$stationsAvantPersonnalisation = [];
$stationsDansVille = [];
$stationsAutourVille = [];
$aucuneStationPourCarburant = false;
$message = '';
$nomRecherche = '';
$zoneApprox = '';
$typeRecherche = 'ville';
$codeDepartementRecherche = $codeDepartement;
$infosLieu = [
    'nom_departement' => '',
    'nom_region' => ''
];

if ($ville !== '') {
    $villeTrouvee = trouver_ville_par_nom($ville, $codeDepartement);

    if ($villeTrouvee === null) {
        $message = traduire('msg_city_not_found');
    } else {
        $nomRecherche = ($villeTrouvee['nom_commune'] ?? $ville);
        $centre = coordonnees_ville($villeTrouvee);

        if ($centre === null) {
            $message = traduire('msg_city_coords');
        } else {
            $stations = recuperer_stations_autour_coordonnees(
                $centre['latitude'],
                $centre['longitude']
            );

            if ($stations === []) {
                $message = traduire('msg_no_station_city');
            } else {
                $stations = enrichir_et_trier_stations(
                    $stations,
                    $nomRecherche,
                    $centre['latitude'],
                    $centre['longitude']
                );

                $stationsAvantPersonnalisation = $stations;

                $stations = preparer_stations_selon_affichage(
                    $stations,
                    $modeAffichage,
                    $carburantSelectionne
                );

                if ($stations === [] && $stationsAvantPersonnalisation !== [] && $carburantSelectionne !== 'tous') {
                    $aucuneStationPourCarburant = true;
                }

                $codeDepartementVille = '';

                if (isset($villeTrouvee['code_departement'])) {
                    $codeDepartementVille = (string) $villeTrouvee['code_departement'];
                }

                $codeDepartementRecherche = $codeDepartementVille;

                $infosLieu = [
                    'nom_departement' => '',
                    'nom_region' => ''
                ];

                $departements = lire_csv(chemin_data('departements.csv'));

                foreach ($departements as $departement) {
                    if (isset($departement['code_departement']) && $departement['code_departement'] === $codeDepartementVille) {
                        if (isset($departement['nom_departement'])) {
                            $infosLieu['nom_departement'] = $departement['nom_departement'];
                        }

                        if (isset($departement['code_region'])) {
                            $regions = lire_csv(chemin_data('regions.csv'));

                            foreach ($regions as $region) {
                                if (isset($region['code_region']) && $region['code_region'] === $departement['code_region']) {
                                    if (isset($region['nom_region'])) {
                                        $infosLieu['nom_region'] = $region['nom_region'];
                                    }

                                    break;
                                }
                            }
                        }

                        break;
                    }
                }

                enregistrer_recherche(
                    $nomRecherche,
                    $infosLieu['nom_departement'],
                    $infosLieu['nom_region'],
                    'ville'
                );
            }
        }
    }
} elseif ($autourIp) {
    $typeRecherche = 'autour_ip';
    $ipVisiteur = recuperer_ip_du_visiteur() ?? '';

    if ($ipVisiteur === '') {
        $message = traduire('ip_error');
    } else {
        $geoIp = geolocaliser_ip($ipVisiteur);

        if ($geoIp === null) {
            $message = traduire('msg_ip_geo');
        } else {
            $villeProche = trouver_ville_plus_proche($geoIp['latitude'], $geoIp['longitude']);

            if ($villeProche !== null) {
                $nomRecherche = ($villeProche['nom_commune'] ?? traduire('around_me'));
            } elseif (!empty($geoIp['ville'])) {
                $nomRecherche = $geoIp['ville'];
            } else {
                $nomRecherche = traduire('around_me');
            }

            $zoneApprox = traduire('estimated_area_default');

            if (!empty($geoIp['ville'])) {
                $zoneApprox .= ' : ' . $geoIp['ville'];
            }

            if (!empty($geoIp['region'])) {
                $zoneApprox .= ', ' . $geoIp['region'];
            }

            if (!empty($geoIp['pays'])) {
                $zoneApprox .= ', ' . $geoIp['pays'];
            }

            $stations = recuperer_stations_autour_coordonnees(
                $geoIp['latitude'],
                $geoIp['longitude']
            );

            if ($stations === []) {
                $message = traduire('msg_no_station_ip');
            } else {
                $stations = enrichir_et_trier_stations(
                    $stations,
                    $nomRecherche,
                    $geoIp['latitude'],
                    $geoIp['longitude']
                );

                $stationsAvantPersonnalisation = $stations;

                $stations = preparer_stations_selon_affichage(
                    $stations,
                    $modeAffichage,
                    $carburantSelectionne
                );

                if ($stations === [] && $stationsAvantPersonnalisation !== [] && $carburantSelectionne !== 'tous') {
                    $aucuneStationPourCarburant = true;
                }

                if ($villeProche !== null && isset($villeProche['code_departement'])) {
                    $codeDepartementVille = $villeProche['code_departement'];
                    $codeDepartementRecherche = $codeDepartementVille;

                    $infosLieu = [
                        'nom_departement' => '',
                        'nom_region' => ''
                    ];

                    $departements = lire_csv(chemin_data('departements.csv'));

                    foreach ($departements as $departement) {
                        if (isset($departement['code_departement']) && $departement['code_departement'] === $codeDepartementVille) {
                            if (isset($departement['nom_departement'])) {
                                $infosLieu['nom_departement'] = $departement['nom_departement'];
                            }

                            if (isset($departement['code_region'])) {
                                $regions = lire_csv(chemin_data('regions.csv'));

                                foreach ($regions as $region) {
                                    if (isset($region['code_region']) && $region['code_region'] === $departement['code_region']) {
                                        if (isset($region['nom_region'])) {
                                            $infosLieu['nom_region'] = $region['nom_region'];
                                        }

                                        break;
                                    }
                                }
                            }

                            break;
                        }
                    }
                }

                enregistrer_recherche(
                    $nomRecherche,
                    $infosLieu['nom_departement'],
                    $infosLieu['nom_region'],
                    $typeRecherche
                );
            }
        }
    }
} else {
    $message = traduire('msg_no_search');
}

foreach ($stations as $station) {
    if (!empty($station['dans_ville'])) {
        $stationsDansVille[] = $station;
    } else {
        $stationsAutourVille[] = $station;
    }
}

$resumeRecherche = calculer_resume_recherche($stations);

if ($nomRecherche !== '') {
    memoriser_cookie_resultats('derniere_ville_consultee', $nomRecherche, $expirationCookiesUtilisateur);
    memoriser_cookie_resultats('dernier_type_recherche_resultats', $typeRecherche, $expirationCookiesUtilisateur);
    memoriser_cookie_resultats('derniere_recherche_autour_ip', $autourIp ? '1' : '0', $expirationCookiesUtilisateur);
}

if ($codeDepartementRecherche !== '') {
    memoriser_cookie_resultats('dernier_departement_consulte', $codeDepartementRecherche, $expirationCookiesUtilisateur);
}

if ($infosLieu['nom_departement'] !== '') {
    memoriser_cookie_resultats('dernier_nom_departement_consulte', $infosLieu['nom_departement'], $expirationCookiesUtilisateur);
}

if ($infosLieu['nom_region'] !== '') {
    memoriser_cookie_resultats('derniere_region_consultee', $infosLieu['nom_region'], $expirationCookiesUtilisateur);
}

if ($zoneApprox !== '') {
    memoriser_cookie_resultats('derniere_zone_approximative', $zoneApprox, $expirationCookiesUtilisateur);
}

require_once __DIR__ . '/includes/header.inc.php';
?>

<main class="page-resultats-carbuscope">
    <section class="bandeau-resultats-carbuscope">
        <h1><?= htmlspecialchars(traduire('results_found'), ENT_QUOTES, 'UTF-8') ?></h1>
        <p><?= htmlspecialchars(traduire('results_intro_custom'), ENT_QUOTES, 'UTF-8') ?></p>

        <?php if ($nomRecherche !== ''): ?>
            <p>
                <strong><?= htmlspecialchars(traduire('searched_city'), ENT_QUOTES, 'UTF-8') ?> :</strong>
                <?= htmlspecialchars($nomRecherche, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <?php if ($zoneApprox !== ''): ?>
            <p>
                <strong><?= htmlspecialchars(traduire('estimated_area'), ENT_QUOTES, 'UTF-8') ?> :</strong>
                <?= htmlspecialchars($zoneApprox, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <?php if ($messageMemoire !== ''): ?>
            <p>
                <strong><?= htmlspecialchars(traduire('information'), ENT_QUOTES, 'UTF-8') ?> :</strong>
                <?= htmlspecialchars($messageMemoire, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <p><?= htmlspecialchars(traduire('results_cards_intro'), ENT_QUOTES, 'UTF-8') ?></p>
    </section>

    <?php if ($message !== ''): ?>
        <section class="alerte-resultats-carbuscope">
            <h2><?= htmlspecialchars(traduire('message'), ENT_QUOTES, 'UTF-8') ?></h2>
            <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
        </section>
    <?php endif; ?>

    <?php if ($nomRecherche !== '' || $ville !== '' || $autourIp || $stationsAvantPersonnalisation !== [] || $stations !== []): ?>
        <section class="panneau-recherche-resultats">
            <form method="get" action="resulta.php" class="formulaire-recherche-stations">
                <?php if (isset($_GET['lang'])): ?>
                    <input type="hidden" name="lang" value="<?= htmlspecialchars((string) $_GET['lang'], ENT_QUOTES, 'UTF-8') ?>" />
                <?php endif; ?>

                <?php if (isset($_GET['theme'])): ?>
                    <input type="hidden" name="theme" value="<?= htmlspecialchars((string) $_GET['theme'], ENT_QUOTES, 'UTF-8') ?>" />
                <?php endif; ?>

                <?php if (isset($_GET['style'])): ?>
                    <input type="hidden" name="style" value="<?= htmlspecialchars((string) $_GET['style'], ENT_QUOTES, 'UTF-8') ?>" />
                <?php endif; ?>

                <?php if ($codeDepartement !== ''): ?>
                    <input type="hidden" name="departement" value="<?= htmlspecialchars($codeDepartement, ENT_QUOTES, 'UTF-8') ?>" />
                <?php endif; ?>

                <?php if ($autourIp): ?>
                    <input type="hidden" name="autour_ip" value="1" />
                <?php endif; ?>

                <article class="champ-recherche-stations">
                    <?php if ($autourIp): ?>
                        <span class="etiquette-champ-resultats">
                            <?= htmlspecialchars(traduire('searched_city'), ENT_QUOTES, 'UTF-8') ?>
                        </span>
                        <article class="champ-position-resultats">
                            <span class="icone-recherche-resultats">⌖</span>
                            <span><?= htmlspecialchars(traduire('around_my_position'), ENT_QUOTES, 'UTF-8') ?></span>
                        </article>
                    <?php else: ?>
                        <label for="ville-resultats-carbuscope">
                            <?= htmlspecialchars(traduire('searched_city'), ENT_QUOTES, 'UTF-8') ?>
                        </label>
                        <article class="champ-ville-recherche-resultats">
                            <span class="icone-recherche-resultats">⌖</span>
                            <input
                                type="text"
                                id="ville-resultats-carbuscope"
                                name="ville"
                                value="<?= htmlspecialchars($nomRecherche !== '' ? $nomRecherche : $ville, ENT_QUOTES, 'UTF-8') ?>"
                                placeholder="<?= htmlspecialchars(traduire('city_placeholder_results'), ENT_QUOTES, 'UTF-8') ?>"
                            />
                        </article>
                    <?php endif; ?>
                </article>

                <input type="hidden" name="affichage" value="<?= htmlspecialchars($modeAffichage, ENT_QUOTES, 'UTF-8') ?>" />

                <article class="champ-recherche-stations">
                    <label for="carburant-resultats-carbuscope"><?= htmlspecialchars(traduire('fuel'), ENT_QUOTES, 'UTF-8') ?></label>
                    <article class="choix-carburant-resultats">
                        <span class="icone-recherche-resultats">⛽</span>
                        <select name="carburant" id="carburant-resultats-carbuscope" onchange="this.form.submit()">
                            <?php foreach ($carburantsAutorises as $codeCarburant => $nomCarburant): ?>
                                <option value="<?= htmlspecialchars($codeCarburant, ENT_QUOTES, 'UTF-8') ?>" <?= $carburantSelectionne === $codeCarburant ? 'selected="selected"' : '' ?>>
                                    <?= htmlspecialchars($nomCarburant, ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </article>
                </article>

                <article class="champ-recherche-stations champ-affichage-resultats">
                    <span class="etiquette-affichage-resultats"><?= htmlspecialchars(traduire('display'), ENT_QUOTES, 'UTF-8') ?></span>
                    <article class="choix-affichage-resultats">
                        <button type="submit" name="affichage" value="general" class="<?= $modeAffichage === 'general' ? 'actif' : '' ?>">
                            <?= htmlspecialchars(traduire('display_general'), ENT_QUOTES, 'UTF-8') ?>
                        </button>
                        <button type="submit" name="affichage" value="prix" class="<?= $modeAffichage === 'prix' ? 'actif' : '' ?>">
                            <?= htmlspecialchars(traduire('display_prices'), ENT_QUOTES, 'UTF-8') ?>
                        </button>
                        <button type="submit" name="affichage" value="services" class="<?= $modeAffichage === 'services' ? 'actif' : '' ?>">
                            <?= htmlspecialchars(traduire('display_services'), ENT_QUOTES, 'UTF-8') ?>
                        </button>
                        <button type="submit" name="affichage" value="complet" class="<?= $modeAffichage === 'complet' ? 'actif' : '' ?>">
                            <?= htmlspecialchars(traduire('display_all'), ENT_QUOTES, 'UTF-8') ?>
                        </button>
                    </article>
                </article>
            </form>
        </section>

        <?php if ($aucuneStationPourCarburant): ?>
            <section class="alerte-resultats-carbuscope">
                <h2><?= htmlspecialchars(traduire('no_station_for_fuel'), ENT_QUOTES, 'UTF-8') ?></h2>
                <p>
                    <?= htmlspecialchars(traduire('no_station_for_fuel_text_before'), ENT_QUOTES, 'UTF-8') ?>
                    <strong><?= htmlspecialchars($carburantsAutorises[$carburantSelectionne], ENT_QUOTES, 'UTF-8') ?></strong>
                    <?= htmlspecialchars(traduire('no_station_for_fuel_text_after'), ENT_QUOTES, 'UTF-8') ?>
                </p>
            </section>
        <?php endif; ?>

        <section class="resume-recherche-resultats">
            <h2><?= htmlspecialchars(traduire('search_summary'), ENT_QUOTES, 'UTF-8') ?></h2>
            <section class="grille-resume-resultats">
                <article class="carte-resume-resultats">
                    <span class="pastille-resume-resultats pastille-ville-resultats">⌖</span>
                    <article class="detail-resume-resultats">
                        <span><?= htmlspecialchars(traduire('city'), ENT_QUOTES, 'UTF-8') ?></span>
                        <strong><?= htmlspecialchars($nomRecherche !== '' ? $nomRecherche : traduire('unspecified_f'), ENT_QUOTES, 'UTF-8') ?></strong>
                    </article>
                </article>

                <article class="carte-resume-resultats">
                    <span class="pastille-resume-resultats pastille-carburant-resultats">⛽</span>
                    <article class="detail-resume-resultats">
                        <span><?= htmlspecialchars(traduire('fuel'), ENT_QUOTES, 'UTF-8') ?></span>
                        <strong><?= htmlspecialchars($carburantsAutorises[$carburantSelectionne] ?? traduire('all_fuels'), ENT_QUOTES, 'UTF-8') ?></strong>
                    </article>
                </article>

                <article class="carte-resume-resultats">
                    <span class="pastille-resume-resultats pastille-affichage-resultats">☷</span>
                    <article class="detail-resume-resultats">
                        <span><?= htmlspecialchars(traduire('display'), ENT_QUOTES, 'UTF-8') ?></span>
                        <strong>
                            <?php
                            $nomsModesAffichage = [
                                'general' => traduire('display_general'),
                                'prix' => traduire('display_prices'),
                                'services' => traduire('display_services'),
                                'complet' => traduire('display_complete')
                            ];

                            echo htmlspecialchars($nomsModesAffichage[$modeAffichage] ?? traduire('display_general'), ENT_QUOTES, 'UTF-8');
                            ?>
                        </strong>
                    </article>
                </article>

                <article class="carte-resume-resultats">
                    <span class="pastille-resume-resultats pastille-stations-resultats">⛽</span>
                    <article class="detail-resume-resultats">
                        <span><?= htmlspecialchars(traduire('displayed_stations'), ENT_QUOTES, 'UTF-8') ?></span>
                        <strong><?= htmlspecialchars((string) count($stations), ENT_QUOTES, 'UTF-8') ?></strong>
                    </article>
                </article>
            </section>
        </section>
    <?php endif; ?>

    <?php if ($resumeRecherche['station_moins_chere'] !== null): ?>
        <section class="mise-en-avant-station-carbuscope">
            <h2><?= htmlspecialchars(traduire('cheapest_station_short'), ENT_QUOTES, 'UTF-8') ?></h2>
            <p>
                <strong><?= htmlspecialchars(traduire('fuel'), ENT_QUOTES, 'UTF-8') ?> :</strong>
                <?= htmlspecialchars($resumeRecherche['station_moins_chere']['carburant'], ENT_QUOTES, 'UTF-8') ?>
                —
                <?= htmlspecialchars(number_format($resumeRecherche['station_moins_chere']['prix'], 3, ',', ' '), ENT_QUOTES, 'UTF-8') ?> €
            </p>
            <p>
                <strong><?= htmlspecialchars(traduire('address'), ENT_QUOTES, 'UTF-8') ?> :</strong>
                <?= htmlspecialchars($resumeRecherche['station_moins_chere']['adresse'], ENT_QUOTES, 'UTF-8') ?>
                —
                <?= htmlspecialchars($resumeRecherche['station_moins_chere']['ville'], ENT_QUOTES, 'UTF-8') ?>
            </p>
        </section>
    <?php endif; ?>

    <?php if ($stationsDansVille !== []): ?>
        <section class="titre-bloc-stations-carbuscope">
            <h2><?= htmlspecialchars(traduire('stations_in_city'), ENT_QUOTES, 'UTF-8') ?></h2>
            <p><?= htmlspecialchars(traduire('stations_in_city_intro'), ENT_QUOTES, 'UTF-8') ?></p>
        </section>

        <section class="liste-stations-carbuscope">
            <?php foreach ($stationsDansVille as $station): ?>
                <?php
                $services = liste_services_station($station);
                $carburants = carburants_disponibles_station($station);
                $prixLignes = lignes_prix_station($station, $carburantSelectionne);
                $distanceKm = verifier_distance_station($station['distance_km'] ?? null);
                $meilleurPrix = meilleur_prix_station($station);
                $etat = determiner_etat_station($station);
                $horaires = preparer_affichage_horaires_station($station);
                ?>

                <article class="fiche-horizontale-station-carbuscope">
                    <?php if ($afficherBlocGeneral): ?>
                        <article class="colonne-identite-station-carbuscope">
                            <article class="entete-station-carbuscope">
                                <h3>
                                    <?= htmlspecialchars(valeur_station($station, ['adresse'], traduire('address_unavailable')), ENT_QUOTES, 'UTF-8') ?>
                                </h3>
                                <p class="badge-etat-station-carbuscope <?= htmlspecialchars($etat['classe'], ENT_QUOTES, 'UTF-8') ?>">
                                    <?= htmlspecialchars($etat['texte'], ENT_QUOTES, 'UTF-8') ?>
                                </p>
                            </article>

                            <p>
                                <strong><?= htmlspecialchars(traduire('city'), ENT_QUOTES, 'UTF-8') ?> :</strong>
                                <?= htmlspecialchars(valeur_station($station, ['ville'], traduire('unknown_f')), ENT_QUOTES, 'UTF-8') ?>
                            </p>
                            <p>
                                <strong><?= htmlspecialchars(traduire('postal_code'), ENT_QUOTES, 'UTF-8') ?> :</strong>
                                <?= htmlspecialchars(valeur_station($station, ['cp'], traduire('unknown_m')), ENT_QUOTES, 'UTF-8') ?>
                            </p>
                            <p>
                                <strong><?= htmlspecialchars(traduire('department'), ENT_QUOTES, 'UTF-8') ?> :</strong>
                                <?= htmlspecialchars(valeur_station($station, ['departement'], traduire('unspecified_m')), ENT_QUOTES, 'UTF-8') ?>
                            </p>
                            <p>
                                <strong><?= htmlspecialchars(traduire('region'), ENT_QUOTES, 'UTF-8') ?> :</strong>
                                <?= htmlspecialchars(valeur_station($station, ['region'], traduire('unspecified_f')), ENT_QUOTES, 'UTF-8') ?>
                            </p>
                        </article>

                        <article class="colonne-horaires-station-carbuscope">
                            <h4>
                                <?= htmlspecialchars(traduire('opening_hours_access'), ENT_QUOTES, 'UTF-8') ?>
                                <?php if ($horaires['est_24h']): ?>
                                    <span class="badge-horaire-24h-carbuscope">24h</span>
                                <?php endif; ?>
                            </h4>

                            <p class="ligne-info-ouverture-station-carbuscope">
                                <strong><?= htmlspecialchars(traduire('opening_info'), ENT_QUOTES, 'UTF-8') ?> :</strong>
                                <span class="information-ouverture-station-carbuscope <?= htmlspecialchars($etat['classe'], ENT_QUOTES, 'UTF-8') ?>">
                                    <?= htmlspecialchars($etat['texte'], ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </p>

                            <?php if (!empty($horaires['texte'])): ?>
                                <p class="<?= htmlspecialchars($horaires['classe'], ENT_QUOTES, 'UTF-8') ?>">
                                    <strong><?= htmlspecialchars(traduire('hours'), ENT_QUOTES, 'UTF-8') ?> :</strong>
                                    <span><?= nl2br(htmlspecialchars($horaires['texte'], ENT_QUOTES, 'UTF-8')) ?></span>
                                </p>
                            <?php endif; ?>
                        </article>

                        <article class="colonne-informations-station-carbuscope">
                            <h4><?= htmlspecialchars(traduire('main_information'), ENT_QUOTES, 'UTF-8') ?></h4>

                            <?php if ($distanceKm !== null): ?>
                                <p>
                                    <strong><?= htmlspecialchars(traduire('distance'), ENT_QUOTES, 'UTF-8') ?> :</strong>
                                    <?= htmlspecialchars(number_format($distanceKm, 2, ',', ' '), ENT_QUOTES, 'UTF-8') ?> km
                                </p>
                            <?php else: ?>
                                <p class="distance-station-invalide-carbuscope">
                                    <strong><?= htmlspecialchars(traduire('distance'), ENT_QUOTES, 'UTF-8') ?> :</strong>
                                    <?= htmlspecialchars(traduire('distance_unavailable'), ENT_QUOTES, 'UTF-8') ?>
                                </p>
                            <?php endif; ?>

                            <?php if ($meilleurPrix !== null): ?>
                                <p>
                                    <strong><?= htmlspecialchars(traduire('best_price'), ENT_QUOTES, 'UTF-8') ?> :</strong>
                                    <?= htmlspecialchars($meilleurPrix['label'], ENT_QUOTES, 'UTF-8') ?>
                                    —
                                    <?= htmlspecialchars(number_format($meilleurPrix['prix'], 3, ',', ' '), ENT_QUOTES, 'UTF-8') ?> €
                                </p>
                            <?php endif; ?>
                        </article>
                    <?php endif; ?>

                    <?php if ($afficherBlocPrix): ?>
                        <article class="colonne-prix-station-carbuscope">
                            <h4><?= htmlspecialchars(traduire('available_prices'), ENT_QUOTES, 'UTF-8') ?></h4>

                            <?php if ($prixLignes !== []): ?>
                                <ul>
                                    <?php foreach ($prixLignes as $lignePrix): ?>
                                        <li><?= htmlspecialchars($lignePrix, ENT_QUOTES, 'UTF-8') ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php else: ?>
                                <p><?= htmlspecialchars(traduire('prices_unavailable_selected'), ENT_QUOTES, 'UTF-8') ?></p>
                            <?php endif; ?>

                            <?php if ($carburants !== []): ?>
                                <p>
                                    <strong><?= htmlspecialchars(traduire('available_fuels'), ENT_QUOTES, 'UTF-8') ?> :</strong>
                                    <?= htmlspecialchars(implode(', ', $carburants), ENT_QUOTES, 'UTF-8') ?>
                                </p>
                            <?php endif; ?>
                        </article>
                    <?php endif; ?>

                    <?php if ($afficherBlocServices): ?>
                        <article class="colonne-services-station-carbuscope">
                            <h4><?= htmlspecialchars(traduire('offered_services'), ENT_QUOTES, 'UTF-8') ?></h4>

                            <?php if ($services !== []): ?>
                                <ul>
                                    <?php foreach ($services as $service): ?>
                                        <li><?= htmlspecialchars($service, ENT_QUOTES, 'UTF-8') ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php else: ?>
                                <p><?= htmlspecialchars(traduire('no_service_specified'), ENT_QUOTES, 'UTF-8') ?></p>
                            <?php endif; ?>
                        </article>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>

    <?php if ($stationsAutourVille !== []): ?>
        <section class="titre-bloc-stations-carbuscope">
            <h2><?= htmlspecialchars(traduire('stations_around'), ENT_QUOTES, 'UTF-8') ?></h2>
            <p><?= htmlspecialchars(traduire('stations_around_intro'), ENT_QUOTES, 'UTF-8') ?></p>
        </section>

        <section class="liste-stations-carbuscope">
            <?php foreach ($stationsAutourVille as $station): ?>
                <?php
                $services = liste_services_station($station);
                $carburants = carburants_disponibles_station($station);
                $prixLignes = lignes_prix_station($station, $carburantSelectionne);
                $distanceKm = verifier_distance_station($station['distance_km'] ?? null);
                $meilleurPrix = meilleur_prix_station($station);
                $etat = determiner_etat_station($station);
                $horaires = preparer_affichage_horaires_station($station);
                ?>

                <article class="fiche-horizontale-station-carbuscope">
                    <?php if ($afficherBlocGeneral): ?>
                        <article class="colonne-identite-station-carbuscope">
                            <article class="entete-station-carbuscope">
                                <h3>
                                    <?= htmlspecialchars(valeur_station($station, ['adresse'], traduire('address_unavailable')), ENT_QUOTES, 'UTF-8') ?>
                                </h3>
                                <p class="badge-etat-station-carbuscope <?= htmlspecialchars($etat['classe'], ENT_QUOTES, 'UTF-8') ?>">
                                    <?= htmlspecialchars($etat['texte'], ENT_QUOTES, 'UTF-8') ?>
                                </p>
                            </article>

                            <p>
                                <strong><?= htmlspecialchars(traduire('city'), ENT_QUOTES, 'UTF-8') ?> :</strong>
                                <?= htmlspecialchars(valeur_station($station, ['ville'], traduire('unknown_f')), ENT_QUOTES, 'UTF-8') ?>
                            </p>
                            <p>
                                <strong><?= htmlspecialchars(traduire('postal_code'), ENT_QUOTES, 'UTF-8') ?> :</strong>
                                <?= htmlspecialchars(valeur_station($station, ['cp'], traduire('unknown_m')), ENT_QUOTES, 'UTF-8') ?>
                            </p>
                            <p>
                                <strong><?= htmlspecialchars(traduire('department'), ENT_QUOTES, 'UTF-8') ?> :</strong>
                                <?= htmlspecialchars(valeur_station($station, ['departement'], traduire('unspecified_m')), ENT_QUOTES, 'UTF-8') ?>
                            </p>
                            <p>
                                <strong><?= htmlspecialchars(traduire('region'), ENT_QUOTES, 'UTF-8') ?> :</strong>
                                <?= htmlspecialchars(valeur_station($station, ['region'], traduire('unspecified_f')), ENT_QUOTES, 'UTF-8') ?>
                            </p>
                        </article>

                        <article class="colonne-horaires-station-carbuscope">
                            <h4>
                                <?= htmlspecialchars(traduire('opening_hours_access'), ENT_QUOTES, 'UTF-8') ?>
                                <?php if ($horaires['est_24h']): ?>
                                    <span class="badge-horaire-24h-carbuscope">24h</span>
                                <?php endif; ?>
                            </h4>

                            <p class="ligne-info-ouverture-station-carbuscope">
                                <strong><?= htmlspecialchars(traduire('opening_info'), ENT_QUOTES, 'UTF-8') ?> :</strong>
                                <span class="information-ouverture-station-carbuscope <?= htmlspecialchars($etat['classe'], ENT_QUOTES, 'UTF-8') ?>">
                                    <?= htmlspecialchars($etat['texte'], ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </p>

                            <?php if (!empty($horaires['texte'])): ?>
                                <p class="<?= htmlspecialchars($horaires['classe'], ENT_QUOTES, 'UTF-8') ?>">
                                    <strong><?= htmlspecialchars(traduire('hours'), ENT_QUOTES, 'UTF-8') ?> :</strong>
                                    <span><?= nl2br(htmlspecialchars($horaires['texte'], ENT_QUOTES, 'UTF-8')) ?></span>
                                </p>
                            <?php endif; ?>
                        </article>

                        <article class="colonne-informations-station-carbuscope">
                            <h4><?= htmlspecialchars(traduire('main_information'), ENT_QUOTES, 'UTF-8') ?></h4>

                            <?php if ($distanceKm !== null): ?>
                                <p>
                                    <strong><?= htmlspecialchars(traduire('distance'), ENT_QUOTES, 'UTF-8') ?> :</strong>
                                    <?= htmlspecialchars(number_format($distanceKm, 2, ',', ' '), ENT_QUOTES, 'UTF-8') ?> km
                                </p>
                            <?php else: ?>
                                <p class="distance-station-invalide-carbuscope">
                                    <strong><?= htmlspecialchars(traduire('distance'), ENT_QUOTES, 'UTF-8') ?> :</strong>
                                    <?= htmlspecialchars(traduire('distance_unavailable'), ENT_QUOTES, 'UTF-8') ?>
                                </p>
                            <?php endif; ?>

                            <?php if ($meilleurPrix !== null): ?>
                                <p>
                                    <strong><?= htmlspecialchars(traduire('best_price'), ENT_QUOTES, 'UTF-8') ?> :</strong>
                                    <?= htmlspecialchars($meilleurPrix['label'], ENT_QUOTES, 'UTF-8') ?>
                                    —
                                    <?= htmlspecialchars(number_format($meilleurPrix['prix'], 3, ',', ' '), ENT_QUOTES, 'UTF-8') ?> €
                                </p>
                            <?php endif; ?>
                        </article>
                    <?php endif; ?>

                    <?php if ($afficherBlocPrix): ?>
                        <article class="colonne-prix-station-carbuscope">
                            <h4><?= htmlspecialchars(traduire('available_prices'), ENT_QUOTES, 'UTF-8') ?></h4>

                            <?php if ($prixLignes !== []): ?>
                                <ul>
                                    <?php foreach ($prixLignes as $lignePrix): ?>
                                        <li><?= htmlspecialchars($lignePrix, ENT_QUOTES, 'UTF-8') ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php else: ?>
                                <p><?= htmlspecialchars(traduire('prices_unavailable_selected'), ENT_QUOTES, 'UTF-8') ?></p>
                            <?php endif; ?>

                            <?php if ($carburants !== []): ?>
                                <p>
                                    <strong><?= htmlspecialchars(traduire('available_fuels'), ENT_QUOTES, 'UTF-8') ?> :</strong>
                                    <?= htmlspecialchars(implode(', ', $carburants), ENT_QUOTES, 'UTF-8') ?>
                                </p>
                            <?php endif; ?>
                        </article>
                    <?php endif; ?>

                    <?php if ($afficherBlocServices): ?>
                        <article class="colonne-services-station-carbuscope">
                            <h4><?= htmlspecialchars(traduire('offered_services'), ENT_QUOTES, 'UTF-8') ?></h4>

                            <?php if ($services !== []): ?>
                                <ul>
                                    <?php foreach ($services as $service): ?>
                                        <li><?= htmlspecialchars($service, ENT_QUOTES, 'UTF-8') ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php else: ?>
                                <p><?= htmlspecialchars(traduire('no_service_specified'), ENT_QUOTES, 'UTF-8') ?></p>
                            <?php endif; ?>
                        </article>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>
</main>

<?php require_once __DIR__ . '/includes/footer.inc.php'; ?>