# Cas d'utilisation : Visiteur (Itération 1)

## But

- Cette vue groupe les actions du seul acteur Visiteur.
- Elle montre son périmètre à l'itération 1.
- Quand le Visiteur gagne une nouvelle action dans un sprint, une nouvelle itération sera créée sans supprimer celle-ci.

## Sources

- Périmètre du Sprint 1 : [Sprint 1](../../sprints/sprint-1.md)
- Backlog : [Product Backlog](../../scrum/product-backlog.md)
- Diagramme de contexte de l'itération 1 : [Contexte (Itération 1)](./uml-contexte-iteration-1.md)
- Vue par sprint : [Cas d'utilisation Sprint 1 (Itération 1)](./uml-cas-sprint-1-iteration-1.md)

## Diagramme

```mermaid
usecase-beta
direction LR
actor Visiteur("Visiteur")
systemBoundary "Blog des Lauréats"
  UC1_1("UC1.1 : Consulter la liste des articles publiés")
  UC1_2("UC1.2 : Lire un article publié complet")
end
Visiteur --> UC1_1
Visiteur --> UC1_2
UC1_2 ..> : extend UC1_1
```

## Lecture du diagramme

- UC1.1 — Consulter la liste des articles publiés : le Visiteur voit les articles publiés sur la page d'accueil.
  - Traçabilité : liste simple du Sprint 1, point d'entrée vers US-01 ; la liste complète relève de US-02 dans le backlog.
  - Voir la note de périmètre dans le Sprint 1.
- UC1.2 — Lire un article publié complet : le Visiteur ouvre un article de la liste et lit son contenu complet.
  - Traçabilité : US-01, story principale du Sprint 1.
- Relation `extend` : choisir et lire un article prolonge le parcours commencé par la consultation de la liste.
  - L'extension reste un choix du Visiteur : il peut consulter la liste sans lire un article.
- Règle du Sprint 1 : seuls les articles publiés sont accessibles au Visiteur.
  - Un article non publié ou inexistant renvoie une page 404.
  - La page 404 n'est pas un cas d'usage distinct du Visiteur dans cette itération.

## Hors périmètre de cette vue

- Aucune action du Lauréat ou de l'Administrateur n'est modélisée ici.
- Ces acteurs auront leur propre vue par acteur, dans une itération séparée.
