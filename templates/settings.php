    <main class="auth-page settings-page" aria-labelledby="settings-title">
        <div class="auth-panel settings-panel">
            <h1 id="settings-title">Paramètres du compte</h1>
            <?php if ($success): ?>
                <p class="form-status settings-status" role="status">Tes modifications ont été enregistrées.</p>
            <?php endif; ?>
            <?php if ($errors !== []): ?>
                <ul class="form-status settings-status" role="alert">
                    <?php foreach ($errors as $error): ?>
                        <li><?= $escape($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
            <form class="auth-form" method="post" action="/settings.php" data-auth-form="settings">
                <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
                <div class="form-field">
                    <label for="login">Nom d’utilisateur</label>
                    <input id="login" name="login" type="text" value="<?= $escape($values['login']) ?>" autocomplete="username" autocapitalize="none" spellcheck="false" minlength="3" maxlength="40" pattern="\S{3,40}" aria-describedby="login-help" required>
                    <small id="login-help">3 à 40 caractères, sans espace.</small>
                </div>
                <div class="form-field">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="<?= $escape($values['email']) ?>" autocomplete="email" autocapitalize="none" spellcheck="false" required>
                </div>
                <label class="settings-notifications">
                    <input type="checkbox" name="comment_notifications" value="1"<?= $values['comment_notifications'] ? ' checked' : '' ?>>
                    <span>Me prévenir par email quand quelqu’un commente mes montages.</span>
                </label>
                <fieldset class="settings-password">
                    <legend>Changer de mot de passe</legend>
                    <p class="settings-help" id="password-help">Laisse ces champs vides pour garder ton mot de passe actuel. Un nouveau mot de passe doit contenir au moins 10 caractères et un chiffre.</p>
                    <div class="form-field">
                        <label for="password">Nouveau mot de passe</label>
                        <input id="password" name="password" type="password" autocomplete="new-password" minlength="10" pattern="(?=.*[0-9])[\s\S]{10,}" aria-describedby="password-help">
                    </div>
                    <div class="form-field">
                        <label for="confirm-password">Confirme le nouveau mot de passe</label>
                        <input id="confirm-password" name="confirm_password" type="password" autocomplete="new-password">
                    </div>
                </fieldset>
                <div class="form-field">
                    <label for="current-password">Mot de passe actuel</label>
                    <input id="current-password" name="current_password" type="password" autocomplete="current-password" aria-describedby="current-password-help" required>
                    <small class="settings-help" id="current-password-help">Saisis ton mot de passe actuel pour enregistrer tes modifications.</small>
                </div>
                <button class="button button-solid auth-submit" type="submit">Enregistrer</button>
            </form>
            <p class="auth-switch"><a href="/gallery.php">Retour à la galerie</a></p>
        </div>
    </main>
