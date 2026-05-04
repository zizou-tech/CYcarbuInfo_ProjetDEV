<?php
require_once __DIR__ . '/includes/functions.inc.php';
require_once __DIR__ . '/includes/header.inc.php';
if (isset($_GET['region'])) {
    $codeRegion = $_GET['region'];
} else {
    $codeRegion = '';
}
if (isset($_GET['departement'])) {
    $codeDepartement = $_GET['departement'];
} else {
    $codeDepartement = '';
}
$regions = recuperer_regions();
if ($codeRegion !== '') {
    $departements = filtrer_departements_par_region($codeRegion);
} else {
    $departements = [];
}
if ($codeDepartement !== '') {
    $villes = filtrer_villes_par_departement($codeDepartement);
} else {
    $villes = [];
}
$messageErreur = '';
if (isset($_COOKIE['derniere_ville_consultee'])) {
    $derniereVilleConsultee = trim($_COOKIE['derniere_ville_consultee']);
} else {
    $derniereVilleConsultee = '';
}
if ($codeRegion !== '') {
    $nomRegionSelectionnee = trouver_nom_region($regions, $codeRegion);
} else {
    $nomRegionSelectionnee = '';
}
$lang = obtenir_langue();
if ($regions === []) {
    $messageErreur = traduire('error_regions');
} elseif ($codeRegion !== '' && $departements === []) {
    $messageErreur = traduire('error_departments');
} elseif ($codeDepartement !== '' && $villes === []) {
    $messageErreur = traduire('error_cities');
}
?>
<main class="page-accueil">
    <section class="section-introduction-accueil">
        <header class="entete-accueil">
            <p class="texte-introduction-court">
                <?= htmlspecialchars(traduire('home_petite-phrase'), ENT_QUOTES, 'UTF-8') ?>
            </p>
            <h1>
                <?= htmlspecialchars(traduire('home_title'), ENT_QUOTES, 'UTF-8') ?>
            </h1>
            <p class="texte-presentation-site">
                <?= htmlspecialchars(traduire('home_text'), ENT_QUOTES, 'UTF-8') ?>
            </p>
        </header>
        <aside class="zone-recherches-rapides">
            <form method="get" action="resulta.php" class="bloc-recherche-rapide formulaire-principal">
                <input type="hidden" name="lang" value="<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>" />
                <h2><?= htmlspecialchars(traduire('quick_search'), ENT_QUOTES, 'UTF-8') ?></h2>
                <label for="ville-accueil">
                    <?= htmlspecialchars(traduire('city'), ENT_QUOTES, 'UTF-8') ?>
                </label>
                <input
                    type="text"
                    id="ville-accueil"
                    name="ville"
                    placeholder="<?= htmlspecialchars(traduire('city_example'), ENT_QUOTES, 'UTF-8') ?>"
                    value="<?= htmlspecialchars($derniereVilleConsultee, ENT_QUOTES, 'UTF-8') ?>"
                    required="required"
                />
                <?php if ($derniereVilleConsultee !== ''): ?>
                    <p class="texte-aide-formulaire">
                        <?= htmlspecialchars(traduire('last_city'), ENT_QUOTES, 'UTF-8') ?>
                        <?= htmlspecialchars($derniereVilleConsultee, ENT_QUOTES, 'UTF-8') ?>
                    </p>
                <?php endif; ?>
                <button type="submit">
                    <?= htmlspecialchars(traduire('show_stations'), ENT_QUOTES, 'UTF-8') ?>
                </button>
            </form>
            <form method="get" action="resulta.php" class="bloc-recherche-autour formulaire-principal">
                <input type="hidden" name="lang" value="<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>" />
                <input type="hidden" name="autour_ip" value="1" />
                <h2><?= htmlspecialchars(traduire('around_me'), ENT_QUOTES, 'UTF-8') ?></h2>
                <button type="submit" class="bouton-action-secondaire">
                    <?= htmlspecialchars(traduire('show_around_me'), ENT_QUOTES, 'UTF-8') ?>
                </button>
                <p class="texte-aide-formulaire">
                    <?= htmlspecialchars(traduire('around_me_text'), ENT_QUOTES, 'UTF-8') ?>
                </p>
            </form>
        </aside>
    </section>
    <?php if ($messageErreur !== ''): ?>
        <section class="bloc-message-erreur">
            <p><?= htmlspecialchars($messageErreur, ENT_QUOTES, 'UTF-8') ?></p>
        </section>
    <?php endif; ?>
<section class="section-carte-france texte-centre">
    <h2 class="titre-cache"><?= htmlspecialchars(traduire('map_france_title'), ENT_QUOTES, 'UTF-8') ?></h2>
    <figure class="bloc-carte-france">
        <img
            src="images/cart_de_France.webp"
            alt="<?= htmlspecialchars(traduire('map_france_alt'), ENT_QUOTES, 'UTF-8') ?>"
            usemap="#zones-france"
            id="image-carte-france"
            class="image-carte-france"
            width="1000"
            height="955"
        />
        <map name="zones-france" id="zones-france">
            <area shape="poly" alt="Hauts-de-France" title="Hauts-de-France" coords="516,22,479,26,459,53,460,95,454,114,467,162,469,204,564,220,580,236,591,190,615,180,631,128,612,108" href="<?= htmlspecialchars(lien_avec_lang('region.php', ['nom' => 'hauts-de-france']), ENT_QUOTES, 'UTF-8') ?>" />
            <area shape="poly" alt="Normandie" title="Normandie" coords="227,155,302,193,360,190,433,124,455,138,462,200,412,254,392,304,347,276,247,277,241,273" href="<?= htmlspecialchars(lien_avec_lang('region.php', ['nom' => 'normandie']), ENT_QUOTES, 'UTF-8') ?>" />
            <area shape="poly" alt="Île-de-France" title="Île-de-France" coords="540,318,478,293,456,209,494,211,563,225,582,248,580,285,550,289" href="<?= htmlspecialchars(lien_avec_lang('region.php', ['nom' => 'ile-de-france']), ENT_QUOTES, 'UTF-8') ?>" />
            <area shape="poly" alt="Grand Est" title="Grand Est" coords="642,137,664,119,717,167,792,183,808,203,903,220,860,376,828,340,751,328,727,362,692,356,692,341,665,313,644,327,615,326,579,284,591,238,606,208" href="<?= htmlspecialchars(lien_avec_lang('region.php', ['nom' => 'grand-est']), ENT_QUOTES, 'UTF-8') ?>" />
            <area shape="poly" alt="Bretagne" title="Bretagne" coords="37,255,124,236,224,267,251,294,267,278,261,324,215,348,178,378,123,361,53,325,28,307,57,286" href="<?= htmlspecialchars(lien_avec_lang('region.php', ['nom' => 'bretagne']), ENT_QUOTES, 'UTF-8') ?>" />
            <area shape="poly" alt="Pays de la Loire" title="Pays de la Loire" coords="288,505,275,335,265,274,330,285,396,312,384,356,349,368,333,416,270,432,215,485,187,437,172,387,271,315" href="<?= htmlspecialchars(lien_avec_lang('region.php', ['nom' => 'pays-de-la-loire']), ENT_QUOTES, 'UTF-8') ?>" />
            <area shape="poly" alt="Centre-Val de Loire" title="Centre-Val de Loire" coords="511,493,421,490,389,434,342,415,367,373,412,357,405,295,414,258,456,253,478,301,553,334,531,369,557,454,505,480" href="<?= htmlspecialchars(lien_avec_lang('region.php', ['nom' => 'centre-val-de-loire']), ENT_QUOTES, 'UTF-8') ?>" />
            <area shape="poly" alt="Bourgogne-Franche-Comté" title="Bourgogne-Franche-Comté" coords="621,525,692,474,765,505,834,367,752,322,731,365,689,355,657,319,539,362,571,290,551,293,585,290,548,371,565,454,610,459,635,497,631,499" href="<?= htmlspecialchars(lien_avec_lang('region.php', ['nom' => 'bourgogne-franche-comte']), ENT_QUOTES, 'UTF-8') ?>" />
            <area shape="poly" alt="Nouvelle-Aquitaine" title="Nouvelle-Aquitaine" coords="307,874,206,809,261,507,299,505,287,429,331,421,415,495,498,503,513,596,489,639,439,638,395,718,311,755,323,824,302,862" href="<?= htmlspecialchars(lien_avec_lang('region.php', ['nom' => 'nouvelle-aquitaine']), ENT_QUOTES, 'UTF-8') ?>" />
            <area shape="poly" alt="Occitanie" title="Occitanie" coords="565,912,325,870,331,762,451,647,513,692,589,670,680,735,655,797,569,825,554,856" href="<?= htmlspecialchars(lien_avec_lang('region.php', ['nom' => 'occitanie']), ENT_QUOTES, 'UTF-8') ?>" />
            <area shape="poly" alt="Auvergne-Rhône-Alpes" title="Auvergne-Rhône-Alpes" coords="754,726,647,711,578,653,496,669,539,459,614,473,614,523,688,533,696,481,827,521,853,605,795,629,740,677,731,706" href="<?= htmlspecialchars(lien_avec_lang('region.php', ['nom' => 'auvergne-rhone-alpes']), ENT_QUOTES, 'UTF-8') ?>" />
            <area shape="poly" alt="Provence-Alpes-Côte d’Azur" title="Provence-Alpes-Côte d’Azur" coords="690,730,664,797,820,836,909,734,849,708,823,628,743,685,757,731" href="<?= htmlspecialchars(lien_avec_lang('region.php', ['nom' => 'provence-alpes-cote-azur']), ENT_QUOTES, 'UTF-8') ?>" />
            <area shape="poly" alt="Corse" title="Corse" coords="964,783,886,830,924,929,987,931,971,823" href="<?= htmlspecialchars(lien_avec_lang('region.php', ['nom' => 'corse']), ENT_QUOTES, 'UTF-8') ?>" />
        </map>
        <figcaption>
            <?= htmlspecialchars(traduire('map_france_caption'), ENT_QUOTES, 'UTF-8') ?>
        </figcaption>
    </figure>
</section>
    <?php if ($nomRegionSelectionnee !== ''): ?>
        <section class="bloc-region-selectionnee">
            <p>
                <strong><?= htmlspecialchars(traduire('selected_region'), ENT_QUOTES, 'UTF-8') ?></strong>
                <?= htmlspecialchars($nomRegionSelectionnee, ENT_QUOTES, 'UTF-8') ?>
            </p>
        </section>
    <?php endif; ?>
    <section class="section-recherche-localisation">
        <header class="entete-recherche-localisation">
            <h2><?= htmlspecialchars(traduire('choose_region'), ENT_QUOTES, 'UTF-8') ?></h2>
            <p><?= htmlspecialchars(traduire('choose_region_text'), ENT_QUOTES, 'UTF-8') ?></p>
        </header>
        <form method="get" action="index.php" class="formulaire-principal">
            <input type="hidden" name="lang" value="<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>" />
            <label for="region-choisie">
                <?= htmlspecialchars(traduire('region'), ENT_QUOTES, 'UTF-8') ?>
            </label>
            <select name="region" id="region-choisie" onchange="this.form.submit()">
                <option value="">
                    <?= htmlspecialchars(traduire('choose_region_option'), ENT_QUOTES, 'UTF-8') ?>
                </option>
                <?php foreach ($regions as $region): ?>
                    <?php $code = trim($region['code_region'] ?? ''); ?>
                    <?php $nom = trim($region['nom_region'] ?? ''); ?>
                    <option
                        value="<?= htmlspecialchars($code, ENT_QUOTES, 'UTF-8') ?>"
                        <?= $codeRegion === $code ? 'selected="selected"' : '' ?>
                    >
                        <?= htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <label for="departement-choisi">
                <?= htmlspecialchars(traduire('department'), ENT_QUOTES, 'UTF-8') ?>
            </label>
            <select name="departement" id="departement-choisi" onchange="this.form.submit()">
                <option value="">
                    <?= htmlspecialchars(traduire('choose_department_option'), ENT_QUOTES, 'UTF-8') ?>
                </option>
                <?php foreach ($departements as $departement): ?>
                    <?php $code = trim($departement['code_departement'] ?? ''); ?>
                    <?php $nom = trim($departement['nom_departement'] ?? ''); ?>
                    <option
                        value="<?= htmlspecialchars($code, ENT_QUOTES, 'UTF-8') ?>"
                        <?= $codeDepartement === $code ? 'selected="selected"' : '' ?>
                    >
                        <?= htmlspecialchars($code . ' - ' . $nom, ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if ($codeRegion === ''): ?>
                <p class="texte-aide-formulaire">
                    <?= htmlspecialchars(traduire('choose_region_first'), ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endif; ?>
        </form>
        <form method="get" action="resulta.php" class="formulaire-principal espace-haut-simple">
            <input type="hidden" name="lang" value="<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>" />
            <input type="hidden" name="region" value="<?= htmlspecialchars($codeRegion, ENT_QUOTES, 'UTF-8') ?>" />
            <input type="hidden" name="departement" value="<?= htmlspecialchars($codeDepartement, ENT_QUOTES, 'UTF-8') ?>" />
            <label for="ville-choisie">
                <?= htmlspecialchars(traduire('city'), ENT_QUOTES, 'UTF-8') ?>
            </label>
            <select name="ville" id="ville-choisie">
                <option value="">
                    <?= htmlspecialchars(traduire('choose_city_option'), ENT_QUOTES, 'UTF-8') ?>
                </option>
                <?php foreach ($villes as $ville): ?>
                    <?php $nomVille = trim($ville['nom_commune'] ?? ''); ?>
                    <option value="<?= htmlspecialchars($nomVille, ENT_QUOTES, 'UTF-8') ?>">
                        <?= htmlspecialchars($nomVille, ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if ($codeRegion !== '' && $codeDepartement === ''): ?>
                <p class="texte-aide-formulaire">
                    <?= htmlspecialchars(traduire('choose_department_first'), ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endif; ?>
            <?php if ($codeDepartement !== '' && $villes === []): ?>
                <p class="texte-aide-formulaire">
                    <?= htmlspecialchars(traduire('error_cities'), ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endif; ?>
            <button type="submit">
                <?= htmlspecialchars(traduire('show_stations'), ENT_QUOTES, 'UTF-8') ?>
            </button>
        </form>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.inc.php'; ?>