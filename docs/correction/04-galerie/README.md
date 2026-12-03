# V.3 — Galerie

[Retour au guide](../README.md) · Sujet : PDF p. 8.

## Ce que voit l’utilisateur

`/gallery.php` est publique. Elle montre les montages de tous les comptes, du plus
récent au plus ancien, par pages de **6 montages**. Les visiteurs peuvent voir
les images et lire les commentaires. Il faut être connecté pour aimer, retirer
son like, commenter ou supprimer son propre montage.

La capacité de six montages répond au minimum de cinq du sujet ; la dernière
page peut naturellement en contenir moins. Les commentaires sont eux-mêmes
paginés par groupes de dix.

## Fichiers à lire

| Fichier | Rôle |
| --- | --- |
| [public/gallery.php](../../../public/gallery.php) | Pagination, session, CSRF, choix de l’action et réponse HTTP |
| [GalleryService.php](../../../src/Services/GalleryService.php) | Validation des actions, commentaires, propriétaire et notifications |
| [ImageRepository.php](../../../src/Repositories/ImageRepository.php) | Lecture des pages, likes, commentaires et suppression |
| [templates/gallery.php](../../../templates/gallery.php) | Cartes, formulaires et navigation entre les pages |
| [public/image.php](../../../public/image.php) | Lecture d’un montage par son identifiant public |
| [004_gallery.sql](../../../database/004_gallery.sql) | Tables des réactions, contraintes et préférence de notification |

## Afficher une page

`countImages()` compte les montages. La page calcule le nombre de pages, puis
`getPage()` charge le groupe demandé avec `LIMIT` et `OFFSET`. Le tri SQL utilise
la date puis l’identifiant décroissants pour stabiliser l’ordre.

Chaque carte reçoit son auteur, ses compteurs, l’état du like du visiteur et
les commentaires de la page demandée. `/image.php?id=...` retrouve la clé du
fichier en base avant de lire le PNG dans `storage/cam_images/`.

## Aimer et commenter

1. Un formulaire envoie `action`, `image_id` et le jeton CSRF à `gallery.php`.
2. La page exige une session connectée, vérifie le jeton et valide l’identifiant.
3. `GalleryService::react()` accepte `like`, `unlike`, `comment` ou `delete`.
4. Le repository réalise l’écriture, puis une redirection évite de republier
   l’action au rafraîchissement.

Un couple `(image_id, user_id)` est unique dans `image_likes`. Répéter un like
n’ajoute donc pas plusieurs votes du même compte. Un commentaire doit contenir
entre 1 et 2 000 caractères et reste du texte lors de son affichage grâce à
l’échappement HTML.

## Notification des commentaires

Après l’enregistrement du commentaire, le service consulte la préférence du
propriétaire du montage. Si elle est active, il appelle `mail()` avec son adresse.
Cette préférence vaut `true` par défaut et se désactive dans `/settings.php`.
Un échec d’envoi ne supprime pas le commentaire déjà publié.

Les emails de cette configuration sont visibles dans Mailpit. Pour la
suppression et le contrôle de propriété, voir la
[section édition](../05-edition/README.md#suppression-des-montages).

## Montrer au correcteur

1. Ouvrir la galerie sans session : les montages et commentaires sont visibles.
2. Avec deux comptes A et B, publier un montage avec A et le commenter avec B.
3. Vérifier le destinataire du message dans Mailpit.
4. Désactiver les notifications dans A, puis publier un autre commentaire avec B.
5. Avec plus de six montages, vérifier le tri et la navigation entre les pages.

Depuis la racine, avec les services démarrés :

```sh
docker compose exec -T web php tests/gallery.php
```

Le scénario vérifie notamment l’accès public, les refus anonymes, la pagination,
les likes sans doublon, l’échappement des commentaires, les notifications et les
permissions de suppression.
