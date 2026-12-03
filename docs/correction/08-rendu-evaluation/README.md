# VII — Rendu et évaluation

[Retour au guide](../README.md) · Sujet : PDF p. 13.

## Préparer la démonstration

Suivre le [README principal](../../../README.md#lancer-le-projet). Le dépôt
contient le code, le schéma SQL, la configuration Docker et des calques PNG
transparents dans [storage/calcs/](../../../storage/calcs/).
Les montages créés et le `.env` restent locaux.

Utiliser deux comptes de démonstration, A et B, avec des adresses fictives
différentes. Les liens d’activation et les autres messages se consultent dans
Mailpit, sur le port 8025 par défaut. Utiliser un navigateur récent pour cette
démonstration ; les limites de compatibilité sont précisées dans les
[consignes générales](../01-consignes-generales/README.md).

## Parcours proposé

| Étape | Démonstration | Où suivre le code |
| --- | --- | --- |
| 1 | Consulter la galerie sans session | [Galerie](../04-galerie/README.md) |
| 2 | Créer A, tenter une connexion avant activation, activer A via Mailpit | [Utilisateurs](../03-utilisateurs/README.md) |
| 3 | Se connecter, choisir un calque transparent, capturer ou importer | [Édition](../05-edition/README.md) |
| 4 | Recharger et retrouver le montage dans « Mes créations » et la galerie | [Édition](../05-edition/README.md) |
| 5 | Créer B, aimer et commenter le montage de A ; lire l’email reçu par A | [Galerie](../04-galerie/README.md) |
| 6 | Désactiver les notifications de A, puis commenter de nouveau avec B | [Paramètres](../03-utilisateurs/README.md#paramètres) |
| 7 | Refuser la suppression du montage de A avec B, puis le supprimer avec A | [Suppression](../05-edition/README.md#suppression-des-montages) |
| 8 | Modifier les identifiants, récupérer le mot de passe et se reconnecter | [Utilisateurs](../03-utilisateurs/README.md) |
| 9 | Se déconnecter, tenter l’éditeur, puis contrôler le rendu mobile | [Fonctionnalités communes](../02-fonctionnalites-communes/README.md) |

Pour la pagination, disposer de plus de six montages ou lancer le scénario
`tests/gallery.php`, qui crée les données nécessaires à sa vérification.
Pour démontrer un refus de suppression avec une requête modifiée et un autre
compte, ce scénario automatisé évite de devoir fabriquer la requête à la main.

## Tests disponibles

Toutes les commandes partent de la racine, avec les services démarrés :

```sh
docker compose exec -T web sh -c 'for test in tests/*.php; do php "$test" || exit; done'
```

| Script | Ce qu’il vérifie principalement |
| --- | --- |
| [register.php](../../../tests/register.php) | Validation, doublons, hachage, SQL, CSRF et échappement |
| [activation.php](../../../tests/activation.php) | Compte inactif, lien unique, renvoi et reprise après échec d’email |
| [login.php](../../../tests/login.php) | Refus des comptes inactifs, connexion et renouvellement/isolation de session |
| [recovery.php](../../../tests/recovery.php) | Expiration, usage unique du lien et changement du mot de passe |
| [settings.php](../../../tests/settings.php) | Droits, mot de passe actuel, changements et reconnexion |
| [gallery.php](../../../tests/gallery.php) | Pagination, likes, commentaires, notifications, suppression et permissions |
| [overlays.php](../../../tests/overlays.php) | PNG/JPEG, pixels composés, transparence, orientation, stock et limites |
| [http.php](../../../tests/http.php) | Rendu commun, méthodes, CSRF entre formulaires/sessions et réponses JSON |

Ces tests utilisent la base et les services locaux. Leurs comptes et montages
temporaires sont isolés par des identifiants aléatoires, puis retirés par
suppression ou annulation de transaction. Certains simulent l’envoi d’email ;
les tests de galerie vérifient le transport réel vers Mailpit. Les emails du
test d’inscription peuvent rester dans Mailpit après suppression des comptes.
Un test de récupération provoque un échec d’envoi et peut afficher une ligne
de log attendue pour ce scénario.

Pour vérifier seulement la syntaxe PHP :

```sh
docker compose exec -T web sh -c 'find src public templates tests -name "*.php" -exec php -l {} \;'
```

## Vérifications manuelles complémentaires

- Accorder puis refuser la permission webcam, et tester l’alternative par import.
- Réduire la largeur de fenêtre : header, formulaires, galerie et éditeur.
- Consulter les consoles client et serveur pendant le parcours.
- Tester les navigateurs ciblés : les tests PHP n’exécutent pas le JavaScript.
- Distinguer un email reçu dans Mailpit d’une livraison à une boîte externe,
  qui n’est pas configurée ici.

Le [guide d’architecture PHP](../../php-architecture.md) explique plus en détail
les modules partagés et la manière d’ajouter une page.
