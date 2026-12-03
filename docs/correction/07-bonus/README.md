# VI — Bonus

[Retour au guide](../README.md) · Sujet : PDF p. 11–12.

Le sujet conditionne l’évaluation des bonus au bon fonctionnement de toute la
partie obligatoire. Cette section présente les fonctions supplémentaires
observables dans le code, sans présumer des points attribués.

## Enregistrement sans recharger la page

[camedit.js](../../../public/assets/js/camedit.js) envoie la capture ou l’import
avec `fetch()` et `FormData`. [camedit.php](../../../public/camedit.php) répond
en JSON, via [Response::json()](../../../src/Http/Response.php).

Après succès, le navigateur remplace l’aperçu par le montage du serveur et ajoute
sa miniature en tête de la liste. Il affiche les erreurs dans la page et bloque
les captures concurrentes pendant l’envoi. Cela correspond à un échange
asynchrone pour l’éditeur. Les formulaires de compte et les réactions de galerie
utilisent des soumissions classiques avec redirection.

## Aperçu des calques sur la webcam

`updateOverlayPreview()` affiche les calques sélectionnés dans un SVG au-dessus
de la vidéo ou de l’image importée. Les images de cet aperçu proviennent de
[overlay.php](../../../public/overlay.php).

Les calques sont redimensionnés sur la surface de l’aperçu. Plusieurs peuvent
être sélectionnés, avec une limite de vingt. Après enregistrement, l’aperçu
additionnel est masqué : l’image retournée contient déjà les calques composés
par PHP.

## Fonctions à ne pas annoncer comme présentes

La galerie possède une pagination classique. Le code actuel ne fournit pas de
pagination infinie, de publication vers les réseaux sociaux ou d’export GIF animé.
L’import d’image et la suppression de ses propres montages appartiennent à la
partie obligatoire du sujet.

## Montrer au correcteur

1. Dans l’éditeur connecté, activer la webcam et sélectionner plusieurs calques.
2. Vérifier que leur aperçu apparaît avant la capture.
3. Ouvrir l’onglet Réseau et capturer : le `POST` reçoit du JSON, sans navigation
   vers une nouvelle page.
4. Vérifier que le résultat apparaît et que sa miniature reste présente après
   rechargement.

Le [test des calques](../../../tests/overlays.php) vérifie la composition serveur,
le cumul et l’ordre des calques. La fluidité de l’aperçu et l’absence de
rechargement se vérifient dans le navigateur.
