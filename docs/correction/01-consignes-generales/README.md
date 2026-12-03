# IV — Consignes générales

[Retour au guide](../README.md) · Sujet : PDF p. 6.

## Choix du projet

Le serveur utilise PHP avec Apache. PostgreSQL conserve les comptes, les
références des montages, les likes et les commentaires. L’interface utilise
HTML, CSS et JavaScript natifs. Le code applicatif n’ajoute pas de framework,
d’ORM ou de paquet Composer/npm.

| Fichier | Ce qu’il explique |
| --- | --- |
| [Dockerfile](../../../Dockerfile) | Image PHP et extensions PDO PostgreSQL, GD et EXIF |
| [compose.yaml](../../../compose.yaml) | Conteneurs web, base et Mailpit |
| [src/bootstrap.php](../../../src/bootstrap.php) | Chargement des classes écrites pour le projet |
| [.env.example](../../../.env.example) | Modèle de configuration à copier localement |
| [.gitignore](../../../.gitignore) | Exclusion du `.env` et des images générées |
| [docker/apache.conf](../../../docker/apache.conf) | Racine web limitée à `public/` |

Les extensions servent à des tâches précises : PDO exécute les requêtes SQL,
GD décode et compose les images, EXIF remet les JPEG dans leur orientation.
Mailpit est le transport et la boîte de consultation des emails locaux.

## Configuration et erreurs

Compose lit le `.env` local et transmet les variables nécessaires au conteneur.
[Database::connect()](../../../src/Database.php) vérifie leur présence avant
d’ouvrir une connexion PDO. Les liens des emails utilisent `APP_URL`.

[docker/php.ini](../../../docker/php.ini) désactive l’affichage des erreurs PHP
dans les réponses. Les pages interceptent les exceptions et renvoient un message
adapté, avec un code HTTP. Le code journalise cependant les erreurs techniques
avec `error_log()` : masquer une erreur à l’écran ne prouve pas l’absence de
messages dans les logs, critère à contrôler pendant la correction.

## Points à connaître pour la démonstration

- Le `.env.example` ne contient aucun mot de passe : `DB_PASSWORD` y est vide et `make` refuse de démarrer tant qu’il n’est pas renseigné dans le `.env` local.
- Les emails sont consultables dans Mailpit. La livraison à une boîte externe
  n’est pas configurée dans cette version.
- La webcam est prévue sur `localhost` ou dans un contexte HTTPS, et l’import
  permet de démontrer le montage sans caméra.
- La compatibilité avec Firefox 41 et Chrome 46 indiquée par le sujet n’est pas
  validée. Le JavaScript utilise notamment `async/await` et l’opérateur `?.` ;
  ces versions anciennes ne doivent pas être présentées comme prises en charge.

## Vérifier

Depuis la racine du dépôt :

```sh
make
make ps
docker compose logs --tail=50 web
git ls-files .env
```

La dernière commande ne doit afficher aucun fichier. Ouvrir ensuite le site,
effectuer le parcours fonctionnel et consulter les consoles du navigateur et
du serveur. Les détails de sécurité sont dans la
[section V.1](../02-fonctionnalites-communes/README.md).
