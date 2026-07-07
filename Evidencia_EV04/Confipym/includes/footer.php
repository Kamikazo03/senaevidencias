<footer class="footer">
    <span>
        © <?= date("Y"); ?> Confipym · Sistema de Gestión Financiera
    </span>
    <span>
        Versión 1.0
    </span>
</footer>

<!-- JavaScript común del sistema -->
<script src="assets/js/api.js?v=<?= filemtime('assets/js/api.js'); ?>"></script>
<script src="assets/js/notifications.js?v=<?= filemtime('assets/js/notifications.js'); ?>"></script>
<script src="assets/js/main.js?v=<?= filemtime('assets/js/main.js'); ?>"></script>
<script src="assets/js/preferences.js?v=<?= filemtime('assets/js/preferences.js'); ?>"></script>
<?php if(isset($jsPagina)): ?>
<script src="<?= $jsPagina; ?>?v=<?= filemtime($jsPagina); ?>"></script>
<?php endif; ?>