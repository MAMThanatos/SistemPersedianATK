    </main>

    <footer class="bg-white border-top px-4 py-2 text-muted small d-flex justify-content-between">
        <span><?= e(appConfig('name')) ?> &mdash; <?= e(appConfig('full_name')) ?></span>
        <span>PHP <?= e(PHP_VERSION) ?></span>
    </footer>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(assetUrl('js/app.js')) ?>"></script>
</body>
</html>
