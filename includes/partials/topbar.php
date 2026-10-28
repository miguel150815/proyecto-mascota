<?php
/** @var array $site */
?>
<div class="top-bar">
    <div class="container top-bar-inner">
        <div class="top-bar-contact">
            <span>
                🚑 <strong>Emergencias 24 Horas:</strong>
                <a href="tel:<?= e($site['contact']['emergency_phone_link']) ?>"><?= e($site['contact']['emergency_phone']) ?></a>
                / <?= e($site['contact']['emergency_phone_alt']) ?>
            </span>
            <span>📍 <strong>Sedes:</strong> Baruta (Piedra Azul) &amp; La Trinidad</span>
        </div>
        <div>
            <span>🕒 <?= e($site['contact']['schedule']) ?></span>
        </div>
    </div>
</div>
