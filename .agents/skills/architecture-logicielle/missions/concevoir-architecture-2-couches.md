# Mission : concevoir-architecture-2-couches

## But

Définir l'architecture du Blog des Lauréats en 2 couches et modéliser le schéma relationnel initial en Mermaid `erDiagram`.

## Garde-fou — à vérifier en premier

1. Lire le backlog `scrum/product-backlog.md` et la feuille du sprint actif avant de dessiner l'architecture.
2. Ne pas ajouter de couche Repository : elle est inutile sous Laravel / MySQL.

## Entrées

- Backlog : 16 US, 63 pts. Sprint 1 : US-01, US-02, US-09, US-12.
- Entités confirmées par le backlog : Article (US-01, US-02, US-09, US-10, US-12), User / Lauréat / Administrateur (US-08, US-09, US-13).
- Stack : Laravel 13, PHP 8.5, MySQL 8.0, Spatie RBAC, Sanctum.

## Étapes

1. Dessiner le flux en 2 couches : Routes, FormRequest, contrôleur mince, Service métier, modèle Eloquent.
2. Pour chaque entité, lister ses attributs uniquement à partir des critères d'acceptation du backlog. Tout attribut non confirmé est marqué [À CONFIRMER].
3. Modéliser le schéma relationnel en Mermaid `erDiagram` : Article, User, relations auteur et modération.
4. Rédiger `docs/architecture/architecture-initiale.md`, en français niveau A2, moins de 150 lignes, sans tableau ni case à cocher, liens relatifs uniquement.
5. Noter les décisions structurantes à formaliser en ADR (voir mission `rediger-adr.md`).

## Vérification

- Zéro logique métier dans les contrôleurs du schéma.
- Aucune entité ou relation inventée : chaque élément est tracé vers une US.
- Le fichier fait moins de 150 lignes.
