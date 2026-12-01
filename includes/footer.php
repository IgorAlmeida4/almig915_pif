</main>

<footer class="footer">
    <div class="footer-content">
        <div>
            <a href="index.php" class="logo">
                <span class="logo-icon">⚡</span>
                <span>PIF<span class="green">.</span></span>
            </a>

            <p>Power your devices. Wherever you are.</p>
        </div>

        <div class="footer-links">
            <a href="index.php">Home</a>
            <a href="locations.php">Locations</a>
            <a href="status.php">Live Status</a>
            <?php if (isLoggedIn()): ?>
                <a href="dashboard.php">Dashboard</a>
            <?php else: ?>
                <a href="login.php">Login</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="footer-bottom">
        © 2026 Power In the Field: Reloaded
    </div>
</footer>

<script src="assets/js/script.js"></script>

</body>

</html>