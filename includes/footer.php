<?php
/** @var array $site */
?>
<footer class="footer" id="sedes">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-col">
                <div class="footer-brand">
                    <img
                        src="<?= e($site['brand']['logo']) ?>"
                        alt="Logo <?= e($site['brand']['subtitle']) ?>"
                        class="footer-brand-logo"
                        loading="lazy"
                        width="40"
                        height="40"
                    >
                    <div>
                        <h5><?= e($site['brand']['name']) ?></h5>
                        <span><?= e(APP_LEGAL_NAME) ?></span>
                    </div>
                </div>
                <p class="footer-about">
                    Comprometidos con la salud y bienestar animal en Caracas. Diagnóstico de avanzada, atención de emergencias ininterrumpida y trato con empatía.
                </p>
                <span class="footer-rif">Rif: <?= e($site['contact']['rif']) ?></span>
            </div>

            <div class="footer-col">
                <h5>Nuestras Sedes</h5>
                <ul>
                    <?php foreach ($site['contact']['sedes'] as $sede): ?>
                        <li>
                            <strong>📍 <?= e($sede['name']) ?>:</strong><br>
                            <span class="footer-sede-address"><?= e($sede['address']) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="footer-col">
                <h5>Contacto Inmediato</h5>
                <ul>
                    <li>📱 <strong>Móvil / WhatsApp:</strong> <?= e($site['contact']['emergency_phone']) ?></li>
                    <li>☎️ <strong>Teléfono Baruta:</strong> <?= e($site['contact']['baruta_phone']) ?></li>
                    <li>☎️ <strong>Teléfono La Trinidad:</strong> <?= e($site['contact']['trinidad_phone']) ?></li>
                    <li>📸 <strong>Instagram:</strong> <?= e($site['contact']['instagram']) ?></li>
                    <li>🩺 <strong>Especialidades:</strong> <?= e($site['contact']['specialties_instagram']) ?></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <div>© <?= e(date('Y')) ?> <?= e(APP_LEGAL_NAME) ?> Todos los derechos reservados.</div>
            <div>Diseño de Interfaz Frontend • Sistema Clínico Integrado</div>
        </div>
    </div>
</footer>

<?php
render('partials/login-modal.php');

foreach ($pageModals ?? [] as $modal) {
    render($modal, ['serviceOptions' => $serviceOptions ?? []]);
}
?>

<script type="module" src="<?= e(asset('js/main.js')) ?>?v=<?= e(APP_VERSION) ?>"></script>
<?php foreach ($pageScripts ?? [] as $script): ?>
    <script type="module" src="<?= e(asset($script)) ?>?v=<?= e(APP_VERSION) ?>"></script>
<?php endforeach; ?>
</body>
</html>
