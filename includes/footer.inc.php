<footer class="site-footer bas-page">
    <section class="footer-contenu" aria-labelledby="titre-pied-page">
        <h2 id="titre-pied-page" class="titre-cache"><?= htmlspecialchars(traduire('footer_title'), ENT_QUOTES, 'UTF-8') ?></h2>
        <p class="footer-gauche">
            <strong><?= htmlspecialchars(traduire('footer_supervised_by'), ENT_QUOTES, 'UTF-8') ?></strong><br />
            Pr Lemaire Marc
        </p>
        <nav class="footer-centre" aria-label="<?= htmlspecialchars(traduire('footer_links'), ENT_QUOTES, 'UTF-8') ?>">
            <p>
                <a href="<?= htmlspecialchars(lien_avec_lang('plan.php'), ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars(traduire('nav_plan'), ENT_QUOTES, 'UTF-8') ?>
                </a>
                |
                <a href="<?= htmlspecialchars(lien_avec_lang('tech.php'), ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars(traduire('tech_page'), ENT_QUOTES, 'UTF-8') ?>
                </a>
            </p>
        </nav>
        <p class="footer-droite">
            <strong><?= htmlspecialchars(traduire('footer_presented_by'), ENT_QUOTES, 'UTF-8') ?></strong>
            Ammari Menaouer
            Saddar Adam
        </p>
    </section>
</footer>
<script src="./includes/scripts.js"></script>
</body>
</html>