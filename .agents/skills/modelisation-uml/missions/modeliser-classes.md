# Mission : modeliser-classes

## But

Modéliser le diagramme de classes du Blog des Lauréats, uniquement à partir des éléments confirmés du backlog.

## Garde-fou — à vérifier en premier

1. Lire le backlog `scrum/product-backlog.md` et le schéma `docs/architecture/architecture-initiale.md` s'il existe.
2. Ne modéliser que les classes confirmées par les critères d'acceptation. Tout le reste est marqué [À CONFIRMER].

## Entrées

- Entités confirmées : Article (titre, image, contenu, statut de modération), User avec rôles (Visiteur, Lauréat, Administrateur).
- Critères d'acceptation : US-09 (titre et contenu obligatoires), US-10 (auteur seul modifie son article), US-12 (article validé visible, refusé invisible), US-13 (rôles et comptes).

## Étapes

1. Lister les classes confirmées : Article, User, avec leurs attributs tirés des critères d'acceptation.
2. Modéliser les relations : un Lauréat rédige plusieurs Articles, un Administrateur modère les Articles.
3. Noter les attributs non confirmés (par exemple les tags Many-to-Many, les commentaires US-14, les recommandations US-15) comme [À CONFIRMER], sans les dessiner comme des faits.
4. Rédiger `docs/modelisation/diagramme-classes.md`, en français niveau A2, moins de 150 lignes, sans tableau ni case à cocher, liens relatifs uniquement.
5. Vérifier la cohérence avec le schéma `erDiagram` de l'architecture.

## Vérification

- Chaque classe et chaque attribut est tracé vers une US ou marqué [À CONFIRMER].
- Aucune classe inventée.
