    <main class="auth-page" aria-labelledby="auth-title">
        <div class="auth-panel">
            <h1 id="auth-title">Connexion</h1>
            <?php if ($recoverySuccess): ?>
                <p class="form-status" role="status">Ton mot de passe a été modifié. Tu peux te connecter.</p>
            <?php endif; ?>
            <form class="auth-form" method="post" action="/login.php" data-auth-form="login">
                <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
                <?php foreach ($errors as $error): ?>
                    <p class="form-status" role="alert">
                        <?= $escape($error) ?>
                    </p>
                <?php endforeach; ?>
                <div class="form-field">
                    <label for="login">Nom d’utilisateur</label>
                    <input id="login" name="login" type="text" autocomplete="username" autocapitalize="none" spellcheck="false" required>
                </div>
                <div class="form-field">
                    <label for="password">Mot de passe</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required>
                </div>
                <button class="button button-solid auth-submit" type="submit">Se connecter</button>
                <p class="form-status" role="status" hidden></p>
            </form>
            <p class="auth-switch">Mot de passe oublié ? <a href="/pwdchange.php">Changer mon mot de passe</a></p>
            <p class="auth-switch">Pas encore de compte ? <a href="/register.php">Inscris-toi</a></p>
        </div>
    </main>
