<?php
require_once __DIR__ . '/functions.inc.php';

enregistrer_visiteur();

$langueCourante = obtenir_langue();
$themeCourant = obtenir_theme();
$pageCourante = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="<?= htmlspecialchars(traduire('meta_description'), ENT_QUOTES, 'UTF-8') ?>" />
    <link rel="icon" href="images/favicon_carburant.svg" type="image/svg+xml" />
    <title><?= htmlspecialchars(traduire('site_name'), ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="includes/styles/style.css" />
</head>
<body class="mode-<?= htmlspecialchars($themeCourant, ENT_QUOTES, 'UTF-8') ?>">
<header>
    <section class="ligne-header" aria-label="<?= htmlspecialchars(traduire('site_name'), ENT_QUOTES, 'UTF-8') ?>">
        <h1 class="titre-cache">
            <?= htmlspecialchars(traduire('site_name'), ENT_QUOTES, 'UTF-8') ?>
        </h1>

        <a href="<?= htmlspecialchars(lien_avec_lang('index.php'), ENT_QUOTES, 'UTF-8') ?>" class="bloc-logo">
            <img src="images/logo.svg" alt="<?= htmlspecialchars(traduire('site_name'), ENT_QUOTES, 'UTF-8') ?>" />
        </a>

        <nav class="choix-langue" aria-label="<?= htmlspecialchars(traduire('language_choice'), ENT_QUOTES, 'UTF-8') ?>">
            <ul>
                <li>
                    <a
                        class="bouton-icone-header <?= $langueCourante === 'fr' ? 'actif' : '' ?>"
                        href="<?= htmlspecialchars(lien_avec_langue_et_theme($pageCourante, ['lang' => 'fr']), ENT_QUOTES, 'UTF-8') ?>"
                        title="<?= htmlspecialchars(traduire('lang_fr'), ENT_QUOTES, 'UTF-8') ?>"
                        aria-label="<?= htmlspecialchars(traduire('lang_fr'), ENT_QUOTES, 'UTF-8') ?>"
                        <?= $langueCourante === 'fr' ? 'aria-current="true"' : '' ?>
                    >
                        <img src="images/drapeau-fr-header.svg" alt="<?= htmlspecialchars(traduire('lang_fr'), ENT_QUOTES, 'UTF-8') ?>" />
                    </a>
                </li>
                <li>
                    <a
                        class="bouton-icone-header <?= $langueCourante === 'en' ? 'actif' : '' ?>"
                        href="<?= htmlspecialchars(lien_avec_langue_et_theme($pageCourante, ['lang' => 'en']), ENT_QUOTES, 'UTF-8') ?>"
                        title="<?= htmlspecialchars(traduire('lang_en'), ENT_QUOTES, 'UTF-8') ?>"
                        aria-label="<?= htmlspecialchars(traduire('lang_en'), ENT_QUOTES, 'UTF-8') ?>"
                        <?= $langueCourante === 'en' ? 'aria-current="true"' : '' ?>
                    >
                        <img src="images/drapeau-en-header.svg" alt="<?= htmlspecialchars(traduire('lang_en'), ENT_QUOTES, 'UTF-8') ?>" />
                    </a>
                </li>
            </ul>
        </nav>

        <section class="centre-header" aria-label="<?= htmlspecialchars(traduire('main_navigation'), ENT_QUOTES, 'UTF-8') ?>">
            <p class="titre-marque">
                <?= htmlspecialchars(traduire('site_name'), ENT_QUOTES, 'UTF-8') ?>
            </p>

            <nav aria-label="<?= htmlspecialchars(traduire('main_navigation'), ENT_QUOTES, 'UTF-8') ?>" class="menu_de_navigation">
                <ul class="liens-menu">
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
                        <a href="<?= htmlspecialchars(lien_avec_lang('contact.php'), ENT_QUOTES, 'UTF-8') ?>">
                            <?= htmlspecialchars(traduire('nav_contact'), ENT_QUOTES, 'UTF-8') ?>
                        </a>
                    </li>
                </ul>
            </nav>
        </section>

        <aside class="outils-header" aria-label="<?= htmlspecialchars(traduire('display_mode_choice'), ENT_QUOTES, 'UTF-8') ?>">
            <nav class="choix-style" aria-label="<?= htmlspecialchars(traduire('display_mode_choice'), ENT_QUOTES, 'UTF-8') ?>">
                <ul>
                    <li>
                        <a
                            class="bouton-icone-header <?= $themeCourant === 'jour' ? 'actif' : '' ?>"
                            href="<?= htmlspecialchars(lien_avec_langue_et_theme($pageCourante, ['theme' => 'jour']), ENT_QUOTES, 'UTF-8') ?>"
                            title="<?= htmlspecialchars(traduire('day_mode'), ENT_QUOTES, 'UTF-8') ?>"
                            aria-label="<?= htmlspecialchars(traduire('day_mode'), ENT_QUOTES, 'UTF-8') ?>"
                            <?= $themeCourant === 'jour' ? 'aria-current="true"' : '' ?>
                        >
                            <img src="images/jour.svg" alt="<?= htmlspecialchars(traduire('day_mode'), ENT_QUOTES, 'UTF-8') ?>" />
                        </a>
                    </li>
                    <li>
                        <a
                            class="bouton-icone-header <?= $themeCourant === 'nuit' ? 'actif' : '' ?>"
                            href="<?= htmlspecialchars(lien_avec_langue_et_theme($pageCourante, ['theme' => 'nuit']), ENT_QUOTES, 'UTF-8') ?>"
                            title="<?= htmlspecialchars(traduire('night_mode'), ENT_QUOTES, 'UTF-8') ?>"
                            aria-label="<?= htmlspecialchars(traduire('night_mode'), ENT_QUOTES, 'UTF-8') ?>"
                            <?= $themeCourant === 'nuit' ? 'aria-current="true"' : '' ?>
                        >
                            <img src="images/nuit.svg" alt="<?= htmlspecialchars(traduire('night_mode'), ENT_QUOTES, 'UTF-8') ?>" />
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>
    </section>
</header>