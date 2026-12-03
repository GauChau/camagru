    <main class="welcome" aria-labelledby="welcome-title">
        <h1 class="wordmark" id="welcome-title">Camagru</h1>
        <div class="welcome-actions" role="group" aria-label="Accès au compte">
            <?php if ($isLoggedIn): ?>
                <a class="button button-outline" href="/gallery.php">Galerie</a>
                <a class="button button-solid" href="/camedit.php">Créer un montage</a>
            <?php else: ?>
                <a class="button button-outline" href="/gallery.php">Galerie</a>
                <a class="button button-outline" href="/login.php">Connexion</a>
                <a class="button button-solid" href="/register.php">Inscription</a>
            <?php endif; ?>
        </div>
    </main>
