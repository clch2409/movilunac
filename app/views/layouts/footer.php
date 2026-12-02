    </div>
        </main>

    <?php if (isset($_SESSION['idrol'])): ?>
        <footer class="footer">
            <div class="contenedor">
                <p style="margin: 0;">MovilUnac &copy; <?= date('Y') ?> - Sistema de Gestión de Terrapuertos</p>
            </div>
        </footer>
    <?php endif; ?>
</div>

<?php if (!empty($usarLeaflet)): ?>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<?php endif; ?>

<?php if (!empty($scriptsExtra) && is_array($scriptsExtra)): ?>
    <?php foreach ($scriptsExtra as $js): ?>
        <script src="<?= BASE_URL ?>assets/js/<?= htmlspecialchars($js) ?>"></script>
    <?php endforeach; ?>
<?php endif; ?>
</body>
</html>
