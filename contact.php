<?php
require_once __DIR__ . '/includes/functions.inc.php';
$lang = obtenir_langue();
$theme = obtenir_theme();
require_once __DIR__ . '/includes/header.inc.php';
?>
<main class="page-contenu contact-page">
    <section class="texte-introductif">
        <p class="petit-surtitre">
            <?php echo htmlspecialchars(traduire('site_name'), ENT_QUOTES, 'UTF-8'); ?>
        </p>
        <h1>
            <?php echo htmlspecialchars(traduire('contact_title'), ENT_QUOTES, 'UTF-8'); ?>
        </h1>
        <p class="texte-introductif">
            <?php echo htmlspecialchars(traduire('contact_text_1'), ENT_QUOTES, 'UTF-8'); ?>
        </p>
    </section>
    <section class="section-carte">
        <h2>
            <?php echo htmlspecialchars(traduire('contact_info_title'), ENT_QUOTES, 'UTF-8'); ?>
        </h2>
        <p>
            <?php echo htmlspecialchars(traduire('contact_text_2'), ENT_QUOTES, 'UTF-8'); ?>
        </p>
        <section class="cart-contact">
            <h2 class="titre-cache">
                <?php echo htmlspecialchars(traduire('contact_info_title'), ENT_QUOTES, 'UTF-8'); ?>
            </h2>
            <article class="carte-contact">
                <h3>
                    <?php echo htmlspecialchars(traduire('contact_project_title'), ENT_QUOTES, 'UTF-8'); ?>
                </h3>
                <p>
                    <strong><?php echo htmlspecialchars(traduire('contact_project_name'), ENT_QUOTES, 'UTF-8'); ?> :</strong>
                    <?php echo htmlspecialchars(traduire('site_name'), ENT_QUOTES, 'UTF-8'); ?>
                </p>
                <p>
                    <strong><?php echo htmlspecialchars(traduire('contact_project_type'), ENT_QUOTES, 'UTF-8'); ?> :</strong>
                    <?php echo htmlspecialchars(traduire('contact_project_type_value'), ENT_QUOTES, 'UTF-8'); ?>
                </p>
                <p>
                    <strong><?php echo htmlspecialchars(traduire('contact_project_year'), ENT_QUOTES, 'UTF-8'); ?> :</strong>
                    <?php echo htmlspecialchars(traduire('contact_project_year_value'), ENT_QUOTES, 'UTF-8'); ?>
                </p>
            </article>
            <article class="carte-contact">
                <h3>
                    <?php echo htmlspecialchars(traduire('contact_team_title'), ENT_QUOTES, 'UTF-8'); ?>
                </h3>
                <p>
                    <strong><?php echo htmlspecialchars(traduire('contact_presented_by'), ENT_QUOTES, 'UTF-8'); ?> :</strong>
                    <?php echo htmlspecialchars(traduire('contact_students_names'), ENT_QUOTES, 'UTF-8'); ?>
                </p>
                <p>
                    <strong><?php echo htmlspecialchars(traduire('contact_group'), ENT_QUOTES, 'UTF-8'); ?> :</strong>
                    <?php echo htmlspecialchars(traduire('contact_group_value'), ENT_QUOTES, 'UTF-8'); ?>
                </p>
                <p>
                    <strong><?php echo htmlspecialchars(traduire('contact_university'), ENT_QUOTES, 'UTF-8'); ?> :</strong>
                    <?php echo htmlspecialchars(traduire('contact_university_value'), ENT_QUOTES, 'UTF-8'); ?>
                </p>
            </article>
            <article class="carte-contact">
                <h3>
                    <?php echo htmlspecialchars(traduire('contact_supervision_title'), ENT_QUOTES, 'UTF-8'); ?>
                </h3>
                <p>
                    <strong><?php echo htmlspecialchars(traduire('contact_teacher'), ENT_QUOTES, 'UTF-8'); ?> :</strong>
                    <?php echo htmlspecialchars(traduire('contact_teacher_value'), ENT_QUOTES, 'UTF-8'); ?>
                </p>
                <p>
                    <strong><?php echo htmlspecialchars(traduire('contact_course'), ENT_QUOTES, 'UTF-8'); ?> :</strong>
                    <?php echo htmlspecialchars(traduire('contact_course_value'), ENT_QUOTES, 'UTF-8'); ?>
                </p>
                <p>
                    <strong><?php echo htmlspecialchars(traduire('contact_level'), ENT_QUOTES, 'UTF-8'); ?> :</strong>
                    <?php echo htmlspecialchars(traduire('contact_level_value'), ENT_QUOTES, 'UTF-8'); ?>
                </p>
            </article>
        </section>
    </section>
    <section class="section-carte">
        <h2>
            <?php echo htmlspecialchars(traduire('contact_goal_title'), ENT_QUOTES, 'UTF-8'); ?>
        </h2>
        <p>
            <?php echo htmlspecialchars(traduire('contact_goal_text_1'), ENT_QUOTES, 'UTF-8'); ?>
        </p>
        <p>
            <?php echo htmlspecialchars(traduire('contact_goal_text_2'), ENT_QUOTES, 'UTF-8'); ?>
        </p>
    </section>
    <section class="section-carte">
        <h2>
            <?php echo htmlspecialchars(traduire('contact_technologies_title'), ENT_QUOTES, 'UTF-8'); ?>
        </h2>
        <ul class="liste-contact">
            <li><?php echo htmlspecialchars(traduire('contact_html'), ENT_QUOTES, 'UTF-8'); ?></li>
            <li><?php echo htmlspecialchars(traduire('contact_css'), ENT_QUOTES, 'UTF-8'); ?></li>
            <li><?php echo htmlspecialchars(traduire('contact_php'), ENT_QUOTES, 'UTF-8'); ?></li>
            <li><?php echo htmlspecialchars(traduire('contact_csv'), ENT_QUOTES, 'UTF-8'); ?></li>
            <li><?php echo htmlspecialchars(traduire('contact_js'), ENT_QUOTES, 'UTF-8'); ?></li>
            <li><?php echo htmlspecialchars(traduire('contact_json_xml'), ENT_QUOTES, 'UTF-8'); ?></li>
            <li><?php echo htmlspecialchars(traduire('contact_cookies'), ENT_QUOTES, 'UTF-8'); ?></li>
        </ul>
    </section>
    <section class="section-carte">
        <h2>
            <?php echo htmlspecialchars(traduire('contact_limits_title'), ENT_QUOTES, 'UTF-8'); ?>
        </h2>
        <p>
            <?php echo htmlspecialchars(traduire('contact_limits_text_1'), ENT_QUOTES, 'UTF-8'); ?>
        </p>
        <p>
            <?php echo htmlspecialchars(traduire('contact_limits_text_2'), ENT_QUOTES, 'UTF-8'); ?>
        </p>
    </section>
    <section class="section-carte">
        <h2>
            <?php echo htmlspecialchars(traduire('contact_pedagogic_title'), ENT_QUOTES, 'UTF-8'); ?>
        </h2>
        <p>
            <?php echo htmlspecialchars(traduire('contact_pedagogic_text'), ENT_QUOTES, 'UTF-8'); ?>
        </p>
        <p>
            <strong><?php echo htmlspecialchars(traduire('contact_email_label'), ENT_QUOTES, 'UTF-8'); ?> :</strong>
            <a href="mailto:ammarimenaouer@gmail.com">ammarimenaouer@gmail.com</a>
            —
            <a href="mailto:adamsaddar@gmail.com">adamsaddar@gmail.com</a>
        </p>
    </section>
    <section class="section-carte">
        <h2>
            <?php echo htmlspecialchars(traduire('navigation'), ENT_QUOTES, 'UTF-8'); ?>
        </h2>
        <p>
            <?php echo htmlspecialchars(traduire('contact_navigation_text'), ENT_QUOTES, 'UTF-8'); ?>
        </p>
        <p>
            <a class="bouton-principal" href="<?php echo htmlspecialchars(lien_avec_langue_et_theme('index.php'), ENT_QUOTES, 'UTF-8'); ?>">
                <?php echo htmlspecialchars(traduire('back_home'), ENT_QUOTES, 'UTF-8'); ?>
            </a>
        </p>
    </section>
</main>
<?php
require_once __DIR__ . '/includes/footer.inc.php';
?>