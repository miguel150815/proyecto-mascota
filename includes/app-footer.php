        </main>
    </div>
</div>

<script type="module" src="<?= e(asset('js/main.js')) ?>?v=<?= e(APP_VERSION) ?>"></script>
<?php foreach ($pageScripts ?? [] as $script): ?>
    <script type="module" src="<?= e(asset($script)) ?>?v=<?= e(APP_VERSION) ?>"></script>
<?php endforeach; ?>
</body>
</html>
