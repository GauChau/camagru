# V.5 — Contraintes et éléments obligatoires

[Retour au guide](../README.md) · Sujet : PDF p. 10.

## Déploiement en une commande

Après la préparation du `.env`, `make` exécute `docker compose up --build -d --wait`.
Il construit l’image web, démarre les services et attend leur disponibilité.
Les commandes doivent être lancées depuis la racine du dépôt.

| Service dans [compose.yaml](../../../compose.yaml) | Fonction |
| --- | --- |
| `web` | Apache et PHP ; expose le site sur le port local 8080 par défaut |
| `db` | PostgreSQL ; accessible par le nom `db` sur le réseau Docker |
| `mailpit` | Réception SMTP sur 1025 et consultation locale sur 8025 |

Les versions sont fixées dans le Dockerfile et Compose : PHP
`8.5.11-apache-trixie`, PostgreSQL `18.6-trixie` et Mailpit `v1.31.5`.
Ce sont les versions configurées dans le dépôt ; cette liste ne certifie pas
qu’il s’agit des derniers correctifs disponibles.

## Code et dépendances

Le serveur utilise la bibliothèque PHP et les extensions installées dans le
[Dockerfile](../../../Dockerfile). Le client utilise HTML, CSS et JavaScript
avec les fonctions du navigateur. Les modules partagés dans `src/Http/` et
`src/View/` sont écrits dans le projet.

[Apache](../../../docker/apache.conf) expose seulement `public/`. Les fichiers
PHP internes, le stockage et la configuration restent hors de cette racine.
Les images enregistrées sont accessibles par un identifiant contrôlé dans
`image.php`.

## Base de données

| Table | Contenu et règle principale |
| --- | --- |
| `users` | Login, email, hash du mot de passe, activation, récupération et préférence de notification |
| `images` | Propriétaire, clé du fichier et date de création |
| `image_likes` | Un like maximum par couple montage/utilisateur |
| `image_comments` | Auteur, montage, texte de 1 à 2 000 caractères et date |

Les clés étrangères relient les réactions aux comptes et aux montages. Les
index uniques de `users` comparent le login et l’email en minuscules, après
retrait des espaces aux extrémités. PDO ouvre la connexion à partir des
variables d’environnement dans [Database.php](../../../src/Database.php).

## Migrations et persistance

Pour une **base vide**, PostgreSQL exécute les fichiers de
[database/](../../../database/) dans l’ordre au premier démarrage :

| Fichier | Effet |
| --- | --- |
| [001_schema.sql](../../../database/001_schema.sql) | Crée les comptes, leurs jetons et les index d’unicité |
| [002_users_registration.sql](../../../database/002_users_registration.sql) | Adapte une ancienne table des comptes aux identifiants automatiques et à l’unicité |
| [003_images.sql](../../../database/003_images.sql) | Crée la table des montages |
| [004_gallery.sql](../../../database/004_gallery.sql) | Ajoute les notifications, likes, commentaires et index de galerie |

Pour une **base existante**, redémarrer les conteneurs ne rejoue pas les fichiers
SQL. Appliquer les migrations qui manquent. Par exemple, pour une base qui
possède déjà `users` et `images`, mais pas encore la galerie :

```sh
docker compose exec -T db sh -c 'psql -v ON_ERROR_STOP=1 -U "$POSTGRES_USER" -d "$POSTGRES_DB"' < database/004_gallery.sql
```

Pour l’ancien schéma des comptes, utiliser la même commande avec
`database/002_users_registration.sql`. Le fichier `003_images.sql` est à
appliquer uniquement si la table `images` n’existe pas ; il contient un
`CREATE TABLE` sans `IF NOT EXISTS`.

| Données | Stockage effectif |
| --- | --- |
| Base PostgreSQL | Volume Docker nommé `postgres_data` |
| Calques | Dossier local `./storage` monté dans `/var/www/html/storage` |
| Montages | Volume Docker nommé `cam_images`, monté dans `/var/www/html/storage/cam_images` |
| Emails Mailpit | Stockage temporaire du conteneur ; aucun volume persistant configuré |

`make down` conserve la base et les montages.
`make delete-volumes` supprime les volumes Docker, PostgreSQL et montages
compris ; il ne supprime pas le dossier `./storage` de la machine. Les montages
sont dans un volume nommé plutôt que dans le dossier local : l’image crée
`storage/cam_images` pour `www-data`, et Docker reprend ce propriétaire à la
création du volume. Un dossier monté depuis Linux garderait celui de l’hôte, et
Apache ne pourrait pas y écrire.

## Vérifier

```sh
make ps
docker compose exec -T web php -m
docker compose exec -T db sh -c 'psql -U "$POSTGRES_USER" -d "$POSTGRES_DB" -c "\dt"'
```

La première commande montre l’état des services ; les suivantes montrent les
extensions PHP et les tables présentes. Pour appliquer un changement du
Dockerfile ou de la configuration PHP/Apache, relancer `make`. Les modifications
de `public/`, `src/`, `templates/` et `tests/` sont montées directement.
