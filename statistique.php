<?php
require_once __DIR__ . '/includes/functions.inc.php';
enregistrer_visiteur();
$stats = lire_statistiques_site();
$nomsVillesGraphique = array_keys($stats['villes_top']);
$nombresRecherchesGraphique = array_values($stats['villes_top']);
$labelsGraphiqueJson = htmlspecialchars(
    json_encode($nomsVillesGraphique, JSON_UNESCAPED_UNICODE),
    ENT_QUOTES,
    'UTF-8'
);
$valeursGraphiqueJson = htmlspecialchars(
    json_encode($nombresRecherchesGraphique),
    ENT_QUOTES,
    'UTF-8'
);
require_once __DIR__ . '/includes/header.inc.php';
?>
<main class="page-statistiques">
    <section class="introduction-statistiques" aria-labelledby="titre-statistiques">
        <h1 id="titre-statistiques">
            <?= htmlspecialchars(traduire('stats_title'), ENT_QUOTES, 'UTF-8') ?>
        </h1>
        <p>
            <?= htmlspecialchars(traduire('stats_intro'), ENT_QUOTES, 'UTF-8') ?>
        </p>
    </section>
    <section class="resume-chiffres-site" aria-labelledby="titre-resume-statistiques">
        <h2 id="titre-resume-statistiques" class="titre-cache">
            <?= htmlspecialchars(traduire('stats_summary_title'), ENT_QUOTES, 'UTF-8') ?>
        </h2>
        <article class="carte-resume-statistique">
            <h3>
                <?= htmlspecialchars(traduire('visitors'), ENT_QUOTES, 'UTF-8') ?>
            </h3>
            <p class="nombre-statistique">
                <?= htmlspecialchars((string) $stats['total_visiteurs'], ENT_QUOTES, 'UTF-8') ?>
            </p>
        </article>
        <article class="carte-resume-statistique">
            <h3>
                <?= htmlspecialchars(traduire('saved_searches'), ENT_QUOTES, 'UTF-8') ?>
            </h3>
            <p class="nombre-statistique">
                <?= htmlspecialchars((string) $stats['total_recherches'], ENT_QUOTES, 'UTF-8') ?>
            </p>
        </article>
    </section>
    <section class="bloc-villes-populaires" aria-labelledby="titre-villes-populaires">
        <h2 id="titre-villes-populaires">
            <?= htmlspecialchars(traduire('top_cities'), ENT_QUOTES, 'UTF-8') ?>
        </h2>
        <p>
            <?= htmlspecialchars(traduire('top_cities_intro'), ENT_QUOTES, 'UTF-8') ?>
        </p>
        <?php if (empty($stats['villes_top'])): ?>
            <p class="message-statistiques-vide">
                <?= htmlspecialchars(traduire('no_search_yet'), ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php else: ?>
            <figure class="zone-graphique-statistiques">
                <canvas
                    id="graphique-villes-consultees"
                    width="960"
                    height="460"
                    data-labels="<?= $labelsGraphiqueJson ?>"
                    data-values="<?= $valeursGraphiqueJson ?>"
                >
                    <?= htmlspecialchars(traduire('chart_not_supported'), ENT_QUOTES, 'UTF-8') ?>
                </canvas>
                <figcaption class="titre-cache">
                    <?= htmlspecialchars(traduire('chart_top_cities_caption'), ENT_QUOTES, 'UTF-8') ?>
                </figcaption>
            </figure>
            <ol class="liste-villes-consultees">
                <?php foreach ($stats['villes_top'] as $ville => $nombre): ?>
                    <li class="ligne-ville-consultee">
                        <strong>
                            <?= htmlspecialchars((string) $ville, ENT_QUOTES, 'UTF-8') ?>
                        </strong>
                        <span>
                            <?= htmlspecialchars((string) $nombre, ENT_QUOTES, 'UTF-8') ?>
                            <?= htmlspecialchars(traduire('consultation_s'), ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    </li>
                <?php endforeach; ?>
            </ol>
        <?php endif; ?>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.inc.php'; ?>
