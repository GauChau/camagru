# V.2 — Fonctionnalités utilisateur

[Retour au guide](../README.md) · Sujet : PDF p. 8.

## Fichiers à lire dans l’ordre

| Parcours | Entrée HTTP | Logique métier |
| --- | --- | --- |
| Inscription | [register.php](../../../public/register.php) | [RegistrationService](../../../src/Services/RegistrationService.php) |
| Activation et renvoi du lien | [activate.php](../../../public/activate.php) | [ActivationService](../../../src/Services/ActivationService.php) |
| Connexion | [login.php](../../../public/login.php) | [LoginService](../../../src/Services/LoginService.php) |
| Déconnexion | [logout.php](../../../public/logout.php) | [Session](../../../src/Http/Session.php) |
| Demande de récupération | [pwdchange.php](../../../public/pwdchange.php) | [PasswordRecoveryService](../../../src/Services/PasswordRecoveryService.php) |
| Nouveau mot de passe | [recovery.php](../../../public/recovery.php) | `PasswordRecoveryService` |
| Paramètres du compte | [settings.php](../../../public/settings.php) | [UserSettingsService](../../../src/Services/UserSettingsService.php) |

Les requêtes SQL de ces parcours sont dans
[UserRepository.php](../../../src/Repositories/UserRepository.php).
Les formulaires sont dans les fichiers de même nom sous
[templates/](../../../templates/).

## Inscription et activation

1. Le formulaire envoie le login, l’email, le mot de passe et sa confirmation.
2. La page vérifie le jeton CSRF, puis `RegistrationService::register()` valide
   les champs et cherche les doublons.
3. Le mot de passe est haché avec Argon2id. `ActivationService` crée le compte
   inactif et envoie un lien contenant un jeton aléatoire.
4. Le lien ouvre `/activate.php?token=...`. Son empreinte SHA-256 est recherchée
   en base ; le compte devient actif et le jeton est supprimé.

Le jeton envoyé par email n’est pas conservé en clair en base. Un lien utilisé
ne fonctionne plus. Un renvoi remplace le jeton précédent. Si le premier email
échoue, le compte inactif est conservé et la page propose de demander un renvoi.

Règles choisies pour ce projet : mot de passe d’au moins **10 caractères avec
un chiffre**, confirmation identique, email valide, login non vide et login/email
uniques sans distinction de casse. Les contraintes SQL bloquent aussi deux
inscriptions concurrentes avec les mêmes identifiants.

Le lien d’activation reste valable jusqu’à son utilisation ou son remplacement ;
aucune expiration temporelle n’est actuellement vérifiée pour ce lien.

## Connexion et déconnexion

`LoginService::log()` vérifie le mot de passe avec `password_verify()` et refuse
un compte inactif. Après succès, la page renouvelle l’identifiant de session,
y associe `user_id` puis redirige vers `/camedit.php`.

Le header contient un bouton **Déconnexion** sur les pages HTML quand le compte est
connecté. Il envoie un `POST` protégé par CSRF. `Session::logout()` vide la session,
la détruit côté serveur et fait expirer son cookie, puis la page revient à l’accueil.

## Mot de passe oublié

Le nom des deux pages correspond à deux étapes différentes :

```text
/pwdchange.php : saisir son email → recevoir un lien
/recovery.php?token=... : ouvrir le lien → choisir un nouveau mot de passe
```

Le jeton de récupération est aléatoire, enregistré sous forme d’empreinte et
valable **30 minutes**. Une nouvelle demande remplace l’ancien lien. La requête
SQL qui change le mot de passe vérifie aussi l’expiration et supprime le jeton,
ce qui empêche sa réutilisation. La réponse à une demande reste générique pour
une adresse inconnue comme pour une adresse connue.

## Paramètres

`/settings.php` utilise exclusivement l’identité de la session. Le mot de passe
actuel est demandé pour enregistrer les changements. Laisser les deux champs
de nouveau mot de passe vides conserve le mot de passe existant.

Le login et l’email restent uniques. L’email est modifié directement, sans nouvelle
étape d’activation. La case des notifications de commentaires modifie
`users.comment_notifications`, activée par défaut en base.

## Montrer au correcteur

1. S’inscrire avec une adresse fictive, puis lire le message dans Mailpit.
2. Essayer la connexion avant activation, activer le compte, puis se connecter.
3. Modifier le login ou le mot de passe et se reconnecter avec les nouvelles valeurs.
4. Demander une récupération, utiliser le lien, puis tenter de le réutiliser.
5. Se déconnecter et vérifier que l’éditeur redirige vers la connexion.

Depuis la racine du dépôt, avec les services démarrés :

```sh
docker compose exec -T web php tests/register.php
docker compose exec -T web php tests/activation.php
docker compose exec -T web php tests/login.php
docker compose exec -T web php tests/recovery.php
docker compose exec -T web php tests/settings.php
```
