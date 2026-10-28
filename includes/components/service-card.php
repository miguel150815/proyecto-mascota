<?php
/** @var array $service */
?>
<article class="service-card">
    <div class="service-img-wrapper">
        <span class="service-tag"><?= e($service['tag']) ?></span>
        <img
            src="<?= e($service['image']) ?>"
            alt="<?= e($service['alt']) ?>"
            loading="lazy"
            decoding="async"
            width="480"
            height="190"
        >
    </div>
    <div class="service-card-body">
        <h4><?= e($service['title']) ?></h4>
        <p><?= e($service['description']) ?></p>
        <div class="service-footer">
            <span class="badge badge-<?= e($service['badge_variant']) ?>"><?= e($service['badge']) ?></span>
            <button
                type="button"
                class="service-link"
                data-modal-target="bookingModal"
                data-book-service="<?= e($service['title']) ?>"
            >
                <?= e($service['link_label']) ?> →
            </button>
        </div>
    </div>
</article>
