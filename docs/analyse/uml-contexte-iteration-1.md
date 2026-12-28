# Diagramme de contexte : Blog des Lauréats (Itération 1)

## En-tête

- Phase : Analyse
- Itération : 1
- Sprint : 1

## But

- Ce diagramme montre le Blog des Lauréats comme une boîte noire, au centre.
- Il montre uniquement les acteurs externes et leurs échanges avec le système.
- Il ne montre pas le code interne du système.
- Règle des itérations : le numéro d'itération suit le numéro du sprint.
  - Si le diagramme ne change pas au sprint suivant, aucune nouvelle itération n'est créée.
  - Si un nouvel acteur externe arrive plus tard, l'itération de ce sprint sera créée.

## Sources

- Fiches personas : [Personas](./personas.md)
  - Ces fiches sont des archétypes de travail fournis par la consigne.
  - Seuls les rôles sont repris dans ce diagramme.
  - Les détails personnels des fiches restent [À CONFIRMER] et ne sont pas repris ici.
- Backlog : [Product Backlog](../../scrum/product-backlog.md)
- Périmètre du Sprint 1 : [Sprint 1](../../sprints/sprint-1.md)
- Cas d'utilisation du Visiteur : [Visiteur (Itération 1)](./uml-cas-visiteur-iteration-1.md)
- Cas d'utilisation du Sprint 1 : [Sprint 1 (Itération 1)](./uml-cas-sprint-1-iteration-1.md)

## Diagramme

```mermaid
usecase-beta
direction LR
actor Visiteur("Visiteur")
actor Laureat("Lauréat")
actor Administrateur("Administrateur")
Blog[Blog des Lauréats]
Visiteur -- Consulte les articles -- Blog
Laureat -- Rédige et suit ses articles -- Blog
Administrateur -- Modère les articles et catégories -- Blog
```

## Lecture du diagramme

- Le système est séparé des acteurs externes : c'est la boîte noire `Blog[Blog des Lauréats]`.
- Acteur Visiteur :
  - Échange : consulte les articles.
  - Traçabilité : US-01 (lire un article) et US-02 (voir les derniers articles) du backlog.
- Acteur Lauréat :
  - Échange : rédige et suit ses articles.
  - Traçabilité : US-05 (rédiger un article) et US-06 (suivre le cycle de validation) du backlog.
- Acteur Administrateur :
  - Échange : modère les articles et les catégories.
  - Traçabilité : US-03B (gérer les catégories) et US-08A (modérer les articles) du backlog.
- Les trois acteurs sont des rôles confirmés par les fiches personas et par le backlog.
  - Aucun autre acteur externe n'est confirmé à l'itération 1.

## Vérification du rendu

- Ouvrir l'aperçu Markdown dans VS Code.
- Vérifier que chaque acteur est bien séparé du système `Blog[Blog des Lauréats]`.
- Vérifier qu'aucune erreur de syntaxe Mermaid n'est affichée.
