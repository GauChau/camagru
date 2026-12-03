    <main class="auth-page" aria-labelledby="auth-title">
        <div class="auth-panel">
            <h1 id="auth-title">Inscription</h1>
            <form class="auth-form" method="post" action="/register.php" data-auth-form="register">
                <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
                <?php if ($success): ?>
                    <p class="form-status" role="status">Ton compte a bien été créé. Clique sur le lien reçu par email pour l’activer.</p>
                <?php endif; ?>
                <?php if ($errors !== []): ?>
                    <ul class="form-status" role="alert">
                        <?php foreach ($errors as $error): ?>
                            <li><?= $escape($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
                <?php if (isset($errors['activation_email'])): ?>
                    <p class="form-status"><a href="/activate.php">Renvoyer l’email d’activation</a></p>
                <?php endif; ?>
                <div class="form-field">
                    <label for="login">Nom d’utilisateur</label>
                    <input id="login" name="login" type="text" value="<?= $escape($values['login']) ?>" autocomplete="username" autocapitalize="none" spellcheck="false" minlength="3" maxlength="40" pattern="\S{3,40}" aria-describedby="login-help" required>
                    <small id="login-help">3 à 40 caractères, sans espace.</small>
                </div>
                <div class="form-field">
                    <label for="password">Mot de passe</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" minlength="10" pattern="(?=.*[0-9])[\s\S]{10,}" aria-describedby="password-help" required>
                    <small id="password-help">Au moins 10 caractères et au moins un chiffre.</small>
                </div>
                <div class="form-field">
                    <label for="confirm-password">Confirme le mot de passe</label>
                    <input id="confirm-password" name="confirm_password" type="password" autocomplete="new-password" required>
                </div>
                <div class="form-field">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="<?= $escape($values['email']) ?>" autocomplete="email" autocapitalize="none" spellcheck="false" required>
                </div>
                <button class="button button-solid auth-submit" type="submit">Créer mon compte</button>
            </form>
            <p class="auth-switch">Déjà un compte ? <a href="/login.php">Connecte-toi</a></p>
        </div>
    </main>
