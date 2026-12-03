# V.4 — Édition des montages

[Retour au guide](../README.md) · Sujet : PDF p. 9.

## Accès et disposition

`/camedit.php` est réservée aux utilisateurs connectés. Sans session, un `GET`
redirige vers la connexion ; un `POST` d’enregistrement reçoit une erreur JSON
`401`. Une session connectée doit aussi fournir le jeton CSRF de l’éditeur.

La page possède une zone principale avec webcam, import et calques, ainsi qu’une
zone « Mes créations » avec les miniatures du compte connecté. Sur petit écran,
les créations passent sous l’éditeur.

## Fichiers à lire dans l’ordre

| Fichier | Rôle |
| --- | --- |
| [templates/camedit.php](../../../templates/camedit.php) | Vidéo, aperçu, boutons, sélection des calques et miniatures |
| [camedit.js](../../../public/assets/js/camedit.js) | Webcam, import, aperçu et envoi de l’image brute |
| [public/camedit.php](../../../public/camedit.php) | Contrôles HTTP, identité, CSRF et appel du traitement |
| [CamEditService.php](../../../src/Services/CamEditService.php) | Validation, orientation JPEG, composition GD et enregistrement |
| [OverlayCatalog.php](../../../src/Services/OverlayCatalog.php) | Liste et lecture des calques autorisés |
| [ImageRepository.php](../../../src/Repositories/ImageRepository.php) | Référence SQL du fichier et historique du compte |

## Capture avec la webcam

1. Le navigateur demande l’accès à la caméra avec `getUserMedia()` et affiche
   le flux dans `<video>`.
2. Le bouton de capture est actif lorsque la caméra est prête et qu’au moins
   un calque est sélectionné. PHP impose aussi cette sélection.
3. `captureImage()` dessine une image de la vidéo sur un canvas et l’encode en PNG.
4. Le navigateur envoie cette capture brute, les noms des calques et le jeton
   à `/camedit.php` avec `fetch()` et `FormData`.

L’aperçu des calques est affiché au-dessus de la vidéo par des images SVG.
Il n’est pas intégré au canvas envoyé : le serveur réalise lui-même la composition.

## Import sans webcam

L’import utilise un vrai fichier PNG ou JPEG envoyé dans le champ `photo`.
`uploadFile()` vérifie notamment l’état du transfert et l’origine du fichier
avec `is_uploaded_file()`. Le traitement commun décode ensuite son contenu.

Dans le comportement actuel, une capture webcam exige un calque ; un import
accepte **zéro à vingt calques**. Chaque calque est sélectionnable une seule fois.
Le JavaScript envoie les calques dans l’ordre du catalogue ; le serveur les
applique dans l’ordre reçu après validation.

## Comment PHP fabrique le résultat

```text
Capture PNG ou fichier importé
        → contrôler taille, format et dimensions
        → décoder l’image avec GD
        → corriger l’orientation EXIF des JPEG
        → charger et superposer les calques avec imagecopyresampled()
        → encoder le montage en PNG
        → écrire le fichier et sa référence SQL
```

Le fichier source et chaque calque sont limités à **5 Mio** et
**4096 × 4096 pixels**. Le service vérifie aussi le budget mémoire disponible
avant de décoder les images. Les calques sont chargés un par un, redimensionnés
à toute la surface du montage ; la transparence PNG est conservée.

Le fichier final reçoit une clé aléatoire et est écrit dans
`storage/cam_images/<clé>.png`. Si l’insertion SQL échoue après l’écriture,
le service retire le fichier. La réponse `201` fournit l’image et son URL ;
le navigateur met à jour l’aperçu et ajoute la miniature à « Mes créations ».

## À quoi servent overlay.php et image.php ?

- [overlay.php?name=...](../../../public/overlay.php) sert un calque PNG/JPEG
  du catalogue pour les miniatures et l’aperçu.
- [image.php?id=...](../../../public/image.php) sert un montage PNG enregistré.

Ces deux endpoints renvoient les octets de l’image avec leur type de contenu,
sans header/footer HTML. Le catalogue refuse les chemins arbitraires et les
liens symboliques. Les calques fournis sont dans
[storage/calcs/](../../../storage/calcs/), dont plusieurs PNG transparents versionnés.
Un calque JPEG est accepté mais opaque : il peut masquer la photo sous-jacente.

## Suppression des montages

Le bouton de suppression se trouve sur les cartes de ses propres montages dans
la galerie. Masquer le bouton ne suffit pas : `GalleryService::react()` compare
le propriétaire à l’identité de session. `deleteImage()` vérifie aussi le
propriétaire dans sa requête SQL.

La suppression retire le fichier et la ligne SQL ; les likes et commentaires
associés sont supprimés par les clés étrangères `ON DELETE CASCADE`.
Si la suppression du fichier échoue, la transaction SQL est annulée.

## Montrer au correcteur

1. Sans connexion, tenter d’ouvrir l’éditeur.
2. Connecté, activer la webcam et vérifier que la capture reste bloquée sans calque.
3. Choisir un calque transparent, capturer et recharger : le montage est conservé.
4. Importer un PNG puis un JPEG ; essayer aussi un fichier texte renommé en `.png`.
5. Avec un autre compte, vérifier qu’il ne peut pas supprimer le montage précédent.

Depuis la racine, avec les services démarrés :

```sh
docker compose exec -T web php tests/overlays.php
docker compose exec -T web php tests/gallery.php
```

Les tests contrôlent les pixels du résultat calculé côté serveur, les formats,
la transparence, l’orientation EXIF, les limites et les permissions. L’accès
réel à la caméra reste à vérifier dans le navigateur.
