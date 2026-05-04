<?php
require_once __DIR__ . '/includes/functions.inc.php';
require_once __DIR__ . '/includes/header.inc.php';
$ipVisiteur = recuperer_ip_du_visiteur() ?? '';
$donneesGeo = null;
$messageIp = '';
$messageGeo = '';
if ($ipVisiteur === '') {
    $messageIp = traduire('ip_error');
} else {
    $donneesGeo = geolocaliser_ip($ipVisiteur);
    if ($donneesGeo === null) {
        $messageGeo = traduire('geo_error');
    }
}
$filmGhibli = recuperer_film_ghibli_aleatoire();
$messageFilm = '';
if ($filmGhibli === null) {
    $messageFilm = traduire('ghibli_error');
}
?>
<main class="page-technique">
        <section class="ouverture-technique">
        <h2><?= htmlspecialchars(traduire('presentation'), ENT_QUOTES, 'UTF-8') ?></h2>
        <p><?= htmlspecialchars(traduire('tech_intro'), ENT_QUOTES, 'UTF-8') ?></p>
        <p><?= htmlspecialchars(traduire('tech_intro_details'), ENT_QUOTES, 'UTF-8') ?></p>
    </section>
    <section class="cadre-technique">
        <h2><?= htmlspecialchars(traduire('random_ghibli'), ENT_QUOTES, 'UTF-8') ?></h2>
        <p><?= htmlspecialchars(traduire('ghibli_api_details'), ENT_QUOTES, 'UTF-8') ?></p>
        <?php if ($filmGhibli === null): ?>
            <p><?= htmlspecialchars($messageFilm, ENT_QUOTES, 'UTF-8') ?></p>
        <?php else: ?>
            <p>
                <strong><?= htmlspecialchars(traduire('title'), ENT_QUOTES, 'UTF-8') ?> :</strong>
                <?= htmlspecialchars((string) ($filmGhibli['title'] ?? traduire('unknown')), ENT_QUOTES, 'UTF-8') ?>
            </p>
            <p>
                <strong><?= htmlspecialchars(traduire('original_title'), ENT_QUOTES, 'UTF-8') ?> :</strong>
                <?= htmlspecialchars((string) ($filmGhibli['original_title'] ?? traduire('unknown')), ENT_QUOTES, 'UTF-8') ?>
            </p>
            <p>
                <strong><?= htmlspecialchars(traduire('director'), ENT_QUOTES, 'UTF-8') ?> :</strong>
                <?= htmlspecialchars((string) ($filmGhibli['director'] ?? traduire('unknown')), ENT_QUOTES, 'UTF-8') ?>
            </p>
            <p>
                <strong><?= htmlspecialchars(traduire('producer'), ENT_QUOTES, 'UTF-8') ?> :</strong>
                <?= htmlspecialchars((string) ($filmGhibli['producer'] ?? traduire('unknown')), ENT_QUOTES, 'UTF-8') ?>
            </p>
            <p>
                <strong><?= htmlspecialchars(traduire('release_year'), ENT_QUOTES, 'UTF-8') ?> :</strong>
                <?= htmlspecialchars((string) ($filmGhibli['release_date'] ?? traduire('unknown_female')), ENT_QUOTES, 'UTF-8') ?>
            </p>
            <p>
                <strong><?= htmlspecialchars(traduire('description'), ENT_QUOTES, 'UTF-8') ?> :</strong>
                <?= htmlspecialchars((string) ($filmGhibli['description'] ?? traduire('no_description')), ENT_QUOTES, 'UTF-8') ?>
            </p>
            <?php if (!empty($filmGhibli['image'])): ?>
                <figure class="image-film-ghibli">
                    <img
                        src="<?= htmlspecialchars((string) $filmGhibli['image'], ENT_QUOTES, 'UTF-8') ?>"
                        alt="<?= htmlspecialchars(traduire('film_poster'), ENT_QUOTES, 'UTF-8') ?>"
                    />
                </figure>
            <?php endif; ?>
        <?php endif; ?>
    </section>
    <section class="cadre-technique">
        <h2><?= htmlspecialchars(traduire('approx_geolocation'), ENT_QUOTES, 'UTF-8') ?></h2>
        <p><?= htmlspecialchars(traduire('ip_geo_details'), ENT_QUOTES, 'UTF-8') ?></p>
        <?php if ($ipVisiteur === ''): ?>
            <p><?= htmlspecialchars($messageIp, ENT_QUOTES, 'UTF-8') ?></p>
        <?php elseif ($donneesGeo === null): ?>
            <p>
                <strong><?= htmlspecialchars(traduire('detected_ip'), ENT_QUOTES, 'UTF-8') ?> :</strong>
                <?= htmlspecialchars($ipVisiteur, ENT_QUOTES, 'UTF-8') ?>
            </p>
            <p><?= htmlspecialchars($messageGeo, ENT_QUOTES, 'UTF-8') ?></p>
        <?php else: ?>
            <p>
                <strong><?= htmlspecialchars(traduire('ip_address'), ENT_QUOTES, 'UTF-8') ?> :</strong>
                <?= htmlspecialchars(($donneesGeo['ip'] ?? $ipVisiteur), ENT_QUOTES, 'UTF-8') ?>
            </p>
            <p>
                <strong><?= htmlspecialchars(traduire('city'), ENT_QUOTES, 'UTF-8') ?> :</strong>
                <?= htmlspecialchars((($donneesGeo['ville'] ?? '') !== '' ? $donneesGeo['ville'] : traduire('not_available')), ENT_QUOTES, 'UTF-8') ?>
            </p>
            <p>
                <strong><?= htmlspecialchars(traduire('region'), ENT_QUOTES, 'UTF-8') ?> :</strong>
                <?= htmlspecialchars((($donneesGeo['region'] ?? '') !== '' ? $donneesGeo['region'] : traduire('not_available')), ENT_QUOTES, 'UTF-8') ?>
            </p>
            <p>
                <strong><?= htmlspecialchars(traduire('country'), ENT_QUOTES, 'UTF-8') ?> :</strong>
                <?= htmlspecialchars( (($donneesGeo['pays'] ?? '') !== '' ? $donneesGeo['pays'] : traduire('not_available')), ENT_QUOTES, 'UTF-8') ?>
            </p>
            <p>
                <strong><?= htmlspecialchars(traduire('postal_code'), ENT_QUOTES, 'UTF-8') ?> :</strong>
                <?= htmlspecialchars((string) (($donneesGeo['code_postal'] ?? '') !== '' ? $donneesGeo['code_postal'] : traduire('not_available')), ENT_QUOTES, 'UTF-8') ?>
            </p>
            <p>
                <strong><?= htmlspecialchars(traduire('latitude'), ENT_QUOTES, 'UTF-8') ?> :</strong>
                <?= htmlspecialchars(isset($donneesGeo['latitude']) ? (string) $donneesGeo['latitude'] : traduire('not_available'), ENT_QUOTES, 'UTF-8') ?>
            </p>
            <p>
                <strong><?= htmlspecialchars(traduire('longitude'), ENT_QUOTES, 'UTF-8') ?> :</strong>
                <?= htmlspecialchars(isset($donneesGeo['longitude']) ? (string) $donneesGeo['longitude'] : traduire('not_available'), ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.inc.php'; ?>