# Camagru

Application de photomontage en PHP : création et activation de compte, connexion,
capture webcam ou import PNG/JPEG, superposition de calques côté serveur,
galerie publique, likes, commentaires et notifications par email.

## Lire le code pendant la correction

Le [guide du correcteur](docs/correction/README.md) suit les sections du sujet
Camagru 4.1. Chaque README présente le fonctionnement, les fichiers à lire et
les vérifications à effectuer.

| Section du sujet | Explication du code |
| --- | --- |
| IV — General instructions | [Consignes générales](docs/correction/01-consignes-generales/README.md) |
| V.1 — Common features | [Architecture, affichage et sécurité](docs/correction/02-fonctionnalites-communes/README.md) |
| V.2 — User features | [Inscription, activation, connexion et paramètres](docs/correction/03-utilisateurs/README.md) |
| V.3 — Gallery features | [Galerie, likes, commentaires et emails](docs/correction/04-galerie/README.md) |
| V.4 — Editing features | [Webcam, import, calques et suppression](docs/correction/05-edition/README.md) |
| V.5 — Constraints and Mandatory things | [Docker, configuration et base de données](docs/correction/06-contraintes/README.md) |
| VI — Bonus part | [Fonctionnalités supplémentaires présentes](docs/correction/07-bonus/README.md) |
| VII — Submission and peer-evaluation | [Parcours de démonstration et tests](docs/correction/08-rendu-evaluation/README.md) |

## Lancer le projet

Prérequis : Make et Docker Compose, avec un moteur Docker démarré.
Depuis une nouvelle copie du dépôt :

```sh
cp .env.example .env
```

Renseigner `DB_PASSWORD` (vide dans le modèle) dans `.env`, puis lancer :

```sh
make
```

Cette commande construit l’image PHP, démarre Apache, PostgreSQL et Mailpit,
puis attend que les services soient prêts.

| Accès par défaut | Adresse |
| --- | --- |
| Application | http://localhost:8080 |
| Emails locaux dans Mailpit | http://localhost:8025 |

Les ports sont configurables dans `.env`. Si `APP_PORT` change, adapter aussi
`APP_URL`, utilisée dans les liens envoyés par email. Mailpit permet de suivre
les parcours avec une adresse fictive ; cette configuration ne livre pas les
messages à une boîte externe.

## Organisation

```text
public/*.php         Requêtes HTTP et choix des réponses
public/assets/       CSS, JavaScript et polices
src/Http/            Sessions, CSRF et réponses communes
src/View/            Rendu des pages et échappement HTML
src/Services/        Règles métier
src/Repositories/    Requêtes SQL avec PDO
templates/           Affichage HTML
database/            Schéma et migrations
storage/calcs/       Calques PNG/JPEG disponibles
storage/cam_images/  Montages enregistrés en PNG
tests/               Scénarios PHP et HTTP
```

Seul `public/` est exposé par Apache. Les calques viennent du dossier local
`storage/calcs/` monté dans le conteneur ; les montages sont dans le volume
`cam_images`, écrit par `www-data` quel que soit le propriétaire du dossier
local ; les données PostgreSQL sont dans le volume `postgres_data`. Les fichiers SQL sont exécutés automatiquement à la première
initialisation d’une base vide. Pour une base existante, consulter les
[instructions de migration](docs/correction/06-contraintes/README.md#migrations-et-persistance).

## Vérifier

Avec les services démarrés, depuis la racine du dépôt :

```sh
docker compose exec -T web sh -c 'for test in tests/*.php; do php "$test" || exit; done'
```

Les tests isolent leurs comptes et montages temporaires et les nettoient à la fin.
Le [README d’évaluation](docs/correction/08-rendu-evaluation/README.md) détaille
leur périmètre et les vérifications à faire dans le navigateur.

Commandes utiles : `make ps`, `make logs`, `make stop`, `make up`, `make restart`
et `make down`. `make down` conserve les données. `make delete-volumes`
supprime la base PostgreSQL et les montages ; il ne nettoie pas le dossier
local `storage/calcs/` monté par Compose.

Pour approfondir : [architecture PHP](docs/php-architecture.md),
[JavaScript](docs/javascript/README.md), [calques](docs/webcam-overlays.md)
et [Mailpit](docs/mailpit.md).
