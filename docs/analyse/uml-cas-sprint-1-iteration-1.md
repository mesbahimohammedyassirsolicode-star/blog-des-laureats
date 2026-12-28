# Cas d'utilisation : Sprint 1 (Itération 1)

## But

- Cette vue groupe uniquement les cas d'utilisation à développer dans le Sprint 1.
- Elle ne montre pas tout le système final du Blog des Lauréats.
- Quand un nouveau sprint démarre, une nouvelle vue sera créée pour son propre périmètre.

## Sources

- Périmètre du Sprint 1 : [Sprint 1](../../sprints/sprint-1.md)
- Backlog : [Product Backlog](../../scrum/product-backlog.md)
- Diagramme de contexte de l'itération 1 : [Contexte (Itération 1)](./uml-contexte-iteration-1.md)
- Vue par acteur : [Cas d'utilisation Visiteur (Itération 1)](./uml-cas-visiteur-iteration-1.md)

## Diagramme

```mermaid
usecase-beta
direction LR
actor Visiteur("Visiteur")
systemBoundary "Périmètre : Sprint 1"
  UC1_1("UC1.1 : Consulter la liste des articles publiés")
  UC1_2("UC1.2 : Lire un article publié complet")
end
Visiteur --> UC1_1
Visiteur --> UC1_2
UC1_2 ..> : extend UC1_1
```

## Lecture du diagramme

- Le seul acteur du Sprint 1 est le Visiteur.
- UC1.1 — Consulter la liste des articles publiés : la page d'accueil affiche les articles publiés.
  - Traçabilité : liste simple du Sprint 1, point d'entrée vers US-01 ; la liste complète relève de US-02 dans le backlog.
- UC1.2 — Lire un article publié complet : le Visiteur lit le titre, l'auteur, la date et le contenu complet d'un article publié.
  - Traçabilité : US-01, story principale du Sprint 1.
- Relation `extend` : lire un article prolonge le parcours commencé par la consultation de la liste, quand le Visiteur choisit un article.
- Règle du Sprint 1 : un article non publié ou inexistant renvoie une page 404.
  - Ce refus n'est pas un cas d'usage distinct dans cette itération.

## Hors périmètre du Sprint 1

- Aucun cas d'usage du Lauréat ou de l'Administrateur n'est inclus dans cette vue.
- Ces cas seront modélisés dans les sprints qui les prévoient.
