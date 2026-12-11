# Mission : modeliser-contexte-cas-usage

## But

Modéliser le diagramme de contexte et les cas d'usage du Blog des Lauréats, tracés vers le backlog réel.

## Garde-fou — à vérifier en premier

1. Lire le diagramme de contexte local (`lab/lab-product-backlog/diagramdecontext.mmd`) avant de modéliser.
2. Ne pas inventer d'acteur ni de cas d'usage. Les acteurs sont Administrateur, Lauréat et Visiteur uniquement.

## Entrées

- Diagramme de contexte local : acteurs Administrateur, Lauréat, Visiteur.
- Backlog `scrum/product-backlog.md` : 16 US, 63 pts, Épiques A, B, C, D.

## Étapes

1. Reprendre le diagramme de contexte : les 3 acteurs et leurs relations avec le système.
2. Pour chaque acteur, lister ses cas d'usage à partir des US du backlog : Visiteur (consulter, lire, filtrer, rechercher, commenter), Lauréat (publier, modifier, supprimer, gérer son profil), Administrateur (modérer, gérer les utilisateurs).
3. Tracer chaque cas d'usage vers son US : par exemple consulter la liste vers US-01, modérer vers US-12.
4. Rédiger `docs/modelisation/contexte-cas-usage.md`, en français niveau A2, moins de 150 lignes, sans tableau ni case à cocher, liens relatifs uniquement.
5. Marquer [À CONFIRMER] tout cas d'usage dont la US n'est pas confirmée, comme US-05.

## Vérification

- Chaque cas d'usage est tracé vers une US du backlog.
- Aucun acteur ou cas d'usage inventé.
