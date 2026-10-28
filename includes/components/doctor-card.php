<?php
/** @var array $doctor */
?>
<article class="doctor-card">
    <div class="doctor-avatar-wrapper">
        <img
            src="<?= e($doctor['image']) ?>"
            alt="<?= e($doctor['name'] . ' - ' . $doctor['specialty']) ?>"
            class="doctor-avatar"
            loading="lazy"
            decoding="async"
            width="110"
            height="110"
        >
        <span class="doctor-badge-status" title="<?= e($doctor['status']) ?>"></span>
    </div>
    <h3><?= e($doctor['name']) ?></h3>
    <div class="doctor-specialty"><?= e($doctor['specialty']) ?></div>
    <p><?= e($doctor['description']) ?></p>
    <div class="doctor-tags">
        <?php foreach ($doctor['tags'] as $tag): ?>
            <span class="doctor-tag-item"><?= e($tag) ?></span>
        <?php endforeach; ?>
    </div>
    <button
        type="button"
        class="btn btn-secondary btn-block"
        data-modal-target="bookingModal"
        data-book-doctor="<?= e($doctor['name']) ?>"
    >
        Agendar con Especialista
    </button>
</article>
