# V.1 — Fonctionnalités communes

[Retour au guide](../README.md) · Sujet : PDF p. 7.

## Comment une page est construite

Une requête arrive dans `public/`. La page charge le bootstrap, prépare sa session
et ses données, appelle si nécessaire un service, puis choisit une réponse.
Pour une page HTML, `Page::render()` affiche le header, le contenu et le footer.

Exemple de lecture : [public/login.php](../../../public/login.php) prépare le
formulaire et ses erreurs ; [templates/login.php](../../../templates/login.php)
les affiche. Le template reçoit explicitement ses données : il ne dépend plus
des variables locales du point d’entrée.

| Code commun | Rôle |
| --- | --- |
| [bootstrap.php](../../../src/bootstrap.php) | Associe les classes `Camagru` aux fichiers de `src/` |
| [Page.php](../../../src/View/Page.php) | Prépare titre, CSS/JS, état connecté et jeton de déconnexion |
| [header.php](../../../templates/partials/header.php) et [footer.php](../../../templates/partials/footer.php) | Cadre HTML commun à toutes les pages |
| [Session.php](../../../src/Http/Session.php) | Session, identité, renouvellement et messages affichés une fois |
| [Response.php](../../../src/Http/Response.php) | Méthodes HTTP autorisées, redirections et réponses JSON |

Le bouton de déconnexion apparaît dans le header lorsque l’utilisateur est
connecté. Les templates contiennent un `<main>`. Les feuilles
[layout.css](../../../public/assets/css/layout.css),
[gallery.css](../../../public/assets/css/gallery.css) et
[camedit.css](../../../public/assets/css/camedit.css) adaptent l’affichage aux
petits écrans avec des media queries.

## Sécurité : où se font les contrôles

| Risque | Contrôle dans le code |
| --- | --- |
| Mot de passe lisible en base | `password_hash(..., PASSWORD_ARGON2ID)` à l’écriture et `password_verify()` à la connexion |
| SQL injecté dans un champ | Requêtes préparées dans les [repositories](../../../src/Repositories/) ; paramètres envoyés séparément du SQL |
| HTML ou script dans une donnée | [escape()](../../../src/View/functions.php) applique `htmlspecialchars()` avant affichage, accessible sous `$escape` dans les vues |
| Formulaire envoyé depuis un autre site | [Csrf.php](../../../src/Http/Csrf.php) compare un jeton du formulaire à celui de la session |
| Action sur les données d’un autre compte | Identité issue de la session et vérification du propriétaire avant suppression |
| Faux fichier image ou chemin arbitraire | Décodage et limites dans [CamEditService](../../../src/Services/CamEditService.php), catalogue contrôlé dans [OverlayCatalog](../../../src/Services/OverlayCatalog.php) |

Les contrôles HTML et JavaScript aident à remplir les formulaires. PHP vérifie
à nouveau les données : désactiver JavaScript ou modifier la requête ne doit pas
permettre de contourner les règles.

## Exemple simple : le CSRF

1. `Csrf::token('login')` prépare un jeton aléatoire dans la session.
2. Le formulaire l’envoie dans le champ caché `csrf_token`.
3. Au `POST`, `Csrf::isValid()` refuse un jeton absent, non textuel ou différent.
4. La page poursuit le traitement ou renvoie une réponse `403`.

Les jetons sont distincts par action. La comparaison utilise `hash_equals()`.
La vérification ne crée pas de jeton. Les cookies de session sont configurés
`HttpOnly` et `SameSite=Lax` dans `docker/php.ini`, et la connexion renouvelle
l’identifiant de session. Les jetons CSRF et les liens d’activation/récupération
ont des usages différents.

## Vérifier

Depuis la racine, après `make` :

```sh
docker compose exec -T web php tests/http.php
docker compose exec -T web php tests/register.php
```

Ces tests vérifient notamment le cadre HTML, les méthodes HTTP, les jetons
invalides ou issus d’une autre action/session, les champs échappés et les
contraintes SQL. Pour l’affichage mobile, réduire la fenêtre et contrôler la
galerie, l’éditeur et le header dans le navigateur.
