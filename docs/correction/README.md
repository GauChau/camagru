# Guide du correcteur

Ces documents expliquent l’implémentation actuelle en suivant le sujet Camagru
version 4.1. Les références de pages ci-dessous désignent les pages du PDF,
couverture comprise ; la pagination imprimée est inférieure de un.

## Le projet en une minute — chapitres I à III

Un utilisateur crée un compte, l’active par email puis se connecte. Il peut
capturer une photo ou importer une image, lui ajouter des calques et enregistrer
le montage. PHP fabrique le fichier final. Les montages apparaissent dans une
galerie publique où les utilisateurs connectés peuvent aimer et commenter.

Les chapitres I à III présentent le contexte et l’objectif ; les sections
fonctionnelles commencent avec les consignes générales et la partie obligatoire.

```text
Navigateur → public/*.php → service métier → repository → PostgreSQL
                   ↓             ↓
              Page::render   fichiers PNG / emails
                   ↓
               templates
```

Un **service** applique les règles d’une fonctionnalité. Un **repository**
regroupe ses requêtes SQL. Un **template** affiche les données préparées par
la page PHP. Le navigateur fournit l’aperçu ; le serveur valide et enregistre.

## Lecture par section

| Sujet | README | Ce qu’il permet de suivre |
| --- | --- | --- |
| IV, PDF p. 6 | [Consignes générales](01-consignes-generales/README.md) | Choix techniques, secrets et points de compatibilité |
| V.1, PDF p. 7 | [Fonctionnalités communes](02-fonctionnalites-communes/README.md) | Rendu, sessions, CSRF, SQL et échappement |
| V.2, PDF p. 8 | [Utilisateurs](03-utilisateurs/README.md) | Compte, activation, connexion, récupération et paramètres |
| V.3, PDF p. 8 | [Galerie](04-galerie/README.md) | Tri, pagination, likes, commentaires et notifications |
| V.4, PDF p. 9 | [Édition](05-edition/README.md) | Capture, import, composition serveur et suppression |
| V.5, PDF p. 10 | [Contraintes](06-contraintes/README.md) | Conteneurs, configuration, SQL et stockage |
| VI, PDF p. 11–12 | [Bonus](07-bonus/README.md) | Aperçu des calques et enregistrement asynchrone |
| VII, PDF p. 13 | [Évaluation](08-rendu-evaluation/README.md) | Démonstration complète et commandes de test |

Chaque section décrit le code présent et distingue les règles du projet des
exigences du sujet. La documentation ne constitue pas une validation automatique
de tous les critères : la webcam, le rendu mobile et la compatibilité des
navigateurs demandent aussi une vérification dans le navigateur.

Pour démarrer, suivre le [README principal](../../README.md#lancer-le-projet).
Le sujet local de référence est `en.subject.pdf` ; il est ignoré par Git.
