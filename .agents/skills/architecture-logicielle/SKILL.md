---
name: architecture-logicielle
description: >-
  Conçoit l'architecture logicielle du Blog des Lauréats. À utiliser quand
  Yaasir demande l'architecture, le schéma relationnel ou un ADR. Elle définit
  une architecture en 2 couches (Routes, FormRequest, contrôleur mince,
  Service, modèle Eloquent), sans couche Repository inutile, et formalise
  chaque choix structurant dans un ADR.
version: 1.0.0
---

# Skill Architecture Logicielle : /architecture-logicielle

## 1. Mission

Concevoir et documenter l'architecture du Blog des Lauréats avant l'écriture du code :

1. Définir la séparation en 2 couches : Routes, FormRequest, contrôleur mince, Service métier, modèle Eloquent.
2. Modéliser le schéma relationnel initial en Mermaid `erDiagram` dans `docs/architecture/architecture-initiale.md`.
3. Formaliser chaque choix technique structurant dans un ADR (`docs/architecture/adr-XX-*.md`).

## 2. Déclenchement

- **Quand l'activer :**
  - Yaasir demande l'architecture du projet ou d'un sprint.
  - Yaasir demande un schéma relationnel ou un ADR.
  - Commande `/architecture-logicielle` pour concevoir l'architecture ou rédiger un ADR.
- **Quand NE PAS l'activer :**
  - Cadrage In-Scope / Out-of-Scope (utiliser `sprint0-build` pour ce projet).
  - Modélisation UML métier, cas d'usage et classes (utiliser `modelisation-uml`).
  - Codage direct d'une fonctionnalité (utiliser `dev`).

## 3. Missions Disponibles

L'agent identifie le travail demandé et exécute la mission correspondante située dans `missions/` :

- missions/concevoir-architecture-2-couches.md : Définit l'architecture en 2 couches et le schéma `erDiagram` du projet (`docs/architecture/architecture-initiale.md`).
- missions/rediger-adr.md : Rédige un ADR standard (titre, statut, contexte, décision, conséquences) pour chaque choix structurant (`docs/architecture/adr-XX-*.md`).

## 4. Règles Obligatoires

- Zéro logique métier dans les contrôleurs : toute requête Eloquent ou règle métier est déléguée aux Services métier injectés dans le contrôleur.
- Pas de couche Repository sous Laravel / MySQL : elle est inutile ici.
- Format ADR standard : titre, statut (Proposé / Accepté / Remplacé), contexte, décision, conséquences.
- [À CONFIRMER avec l'encadrant] : le dépôt enseignant impose un RBAC 100 % Laravel natif, sans package externe. La stack de Yaasir prévoit Spatie RBAC. Garder Spatie jusqu'à décision explicite.
- Stack : Laravel 13, PHP 8.5, MySQL 8.0, Tailwind v4, Preline UI, Alpine.js, Spatie RBAC, Sanctum, PHPUnit 12.
- Format : français niveau A2, listes à puces directes (`- `), zéro tableau Markdown, liens relatifs obligatoires, moins de 150 lignes.
- Un seul livrable officiel par mission.
