    <main class="auth-page" aria-labelledby="auth-title">
        <div class="auth-panel">
            <h1 id="auth-title">Activation du compte</h1>
            <?php if ($success): ?>
                <p class="form-status" role="status">Ton compte est activé. Tu peux maintenant te connecter.</p>
            <?php else: ?>
                <?php if ($resendSuccess): ?>
                    <p class="form-status" role="status">Si un compte en attente d’activation correspond à cette adresse, un nouvel email d’activation a été envoyé.</p>
                <?php elseif ($token !== '' || $errors !== []): ?>
                    <p class="form-status" role="alert">Ce lien d’activation est invalide ou a déjà été utilisé.</p>
                <?php else: ?>
                    <p class="form-status">Renseigne ton adresse email pour recevoir un nouveau lien d’activation.</p>
                <?php endif; ?>
                <form class="auth-form" method="post" action="/activate.php">
                    <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
                    <?php foreach ($errors as $error): ?>
                        <p class="form-status" role="alert"><?= $escape($error) ?></p>
                    <?php endforeach; ?>
                    <div class="form-field">
                        <label for="email">Email</label>
                        <input id="email" name="email" type="email" value="<?= $escape($email) ?>" autocomplete="email" autocapitalize="none" spellcheck="false" required>
                    </div>
                    <button class="button button-solid auth-submit" type="submit">Renvoyer l’email d’activation</button>
                </form>
            <?php endif; ?>
            <p class="auth-switch"><a href="/login.php">Connexion</a></p>
        </div>
    </main>
