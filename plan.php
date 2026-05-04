<?php
require_once __DIR__ . '/includes/header.inc.php';
?>
<main class="page-principale">
    <section class="cadre-doux" aria-labelledby="titre-plan-site">
        <h1 id="titre-plan-site">
            <?= htmlspecialchars(traduire('site_map_title'), ENT_QUOTES, 'UTF-8') ?>
        </h1>
        <p>
            <?= htmlspecialchars(traduire('site_map_intro_1'), ENT_QUOTES, 'UTF-8') ?>
            <strong><?= htmlspecialchars(traduire('site_name'), ENT_QUOTES, 'UTF-8') ?></strong>,
            <?= htmlspecialchars(traduire('site_map_intro_2'), ENT_QUOTES, 'UTF-8') ?>
        </p>
        <p>
            <?= htmlspecialchars(traduire('site_map_intro_3'), ENT_QUOTES, 'UTF-8') ?>
        </p>
    </section>
    <section class="rangee-cartes" aria-labelledby="titre-pages-principales">
        <h2 id="titre-pages-principales" class="titre-cache">
            <?= htmlspecialchars(traduire('main_pages_title'), ENT_QUOTES, 'UTF-8') ?>
        </h2>
        <article class="cadre-doux">
            <h3><?= htmlspecialchars(traduire('nav_home'), ENT_QUOTES, 'UTF-8') ?></h3>
            <p>
                <?= htmlspecialchars(traduire('home_desc'), ENT_QUOTES, 'UTF-8') ?>
            </p>
            <p>
                <a href="<?= htmlspecialchars(lien_avec_lang('index.php'), ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars(traduire('go_home'), ENT_QUOTES, 'UTF-8') ?>
                </a>
            </p>
        </article>
        <article class="cadre-doux">
            <h3><?= htmlspecialchars(traduire('nav_results'), ENT_QUOTES, 'UTF-8') ?></h3>
            <p>
                <?= htmlspecialchars(traduire('results_desc'), ENT_QUOTES, 'UTF-8') ?>
            </p>
            <p>
                <a href="<?= htmlspecialchars(lien_avec_lang('resulta.php'), ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars(traduire('see_results'), ENT_QUOTES, 'UTF-8') ?>
                </a>
            </p>
        </article>
        <article class="cadre-doux">
            <h3><?= htmlspecialchars(traduire('nav_stats'), ENT_QUOTES, 'UTF-8') ?></h3>
            <p>
                <?= htmlspecialchars(traduire('stats_desc'), ENT_QUOTES, 'UTF-8') ?>
            </p>
            <p>
                <a href="<?= htmlspecialchars(lien_avec_lang('statistique.php'), ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars(traduire('go_stats'), ENT_QUOTES, 'UTF-8') ?>
                </a>
            </p>
        </article>
        <article class="cadre-doux">
            <h3><?= htmlspecialchars(traduire('nav_tech'), ENT_QUOTES, 'UTF-8') ?></h3>
            <p>
                <?= htmlspecialchars(traduire('tech_desc'), ENT_QUOTES, 'UTF-8') ?>
            </p>
            <p>
                <a href="<?= htmlspecialchars(lien_avec_lang('tech.php'), ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars(traduire('see_tech'), ENT_QUOTES, 'UTF-8') ?>
                </a>
            </p>
        </article>
        <article class="cadre-doux">
            <h3><?= htmlspecialchars(traduire('nav_contact'), ENT_QUOTES, 'UTF-8') ?></h3>
            <p>
                <?= htmlspecialchars(traduire('contact_desc'), ENT_QUOTES, 'UTF-8') ?>
            </p>
            <p>
                <a href="<?= htmlspecialchars(lien_avec_lang('contact.php'), ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars(traduire('go_contact'), ENT_QUOTES, 'UTF-8') ?>
                </a>
            </p>
        </article>
    </section>
    <section class="cadre-doux" aria-labelledby="titre-acces-rapide">
        <h2 id="titre-acces-rapide">
            <?= htmlspecialchars(traduire('quick_access'), ENT_QUOTES, 'UTF-8') ?>
        </h2>
        <ul>
            <li>
                <a href="<?= htmlspecialchars(lien_avec_lang('index.php'), ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars(traduire('nav_home'), ENT_QUOTES, 'UTF-8') ?>
                </a>
            </li>
            <li>
                <a href="<?= htmlspecialchars(lien_avec_lang('resulta.php'), ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars(traduire('nav_results'), ENT_QUOTES, 'UTF-8') ?>
                </a>
            </li>
            <li>
                <a href="<?= htmlspecialchars(lien_avec_lang('statistique.php'), ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars(traduire('nav_stats'), ENT_QUOTES, 'UTF-8') ?>
                </a>
            </li>
            <li>
                <a href="<?= htmlspecialchars(lien_avec_lang('tech.php'), ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars(traduire('nav_tech'), ENT_QUOTES, 'UTF-8') ?>
                </a>
            </li>
            <li>
                <a href="<?= htmlspecialchars(lien_avec_lang('contact.php'), ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars(traduire('nav_contact'), ENT_QUOTES, 'UTF-8') ?>
                </a>
            </li>
        </ul>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.inc.php'; ?>