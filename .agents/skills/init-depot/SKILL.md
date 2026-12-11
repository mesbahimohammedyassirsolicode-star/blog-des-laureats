---
name: init-depot
description: >-
  Initialise ou met en conformité le dépôt Git d'un projet web Laravel 13.
  À utiliser quand Yaasir crée un nouveau projet ou quand un dépôt existant
  doit être vérifié et aligné : .gitignore, arborescence standard
  docs/sprints/scrum/src, README d'accueil. Elle ne pousse jamais sur GitHub
  sans l'approbation explicite de Yaasir.
version: 1.0.0
---

# Skill Initialisation du Dépôt : /init-depot

## 1. Mission

Prendre en charge l'infrastructure physique du dépôt du Blog des Lauréats :

1. Vérifier ou initialiser le dépôt Git local et distant.
2. Configurer le `.gitignore` de référence pour Laravel 13, Composer, NPM et les IDE.
3. Structurer l'arborescence standard : `docs/`, `sprints/`, `scrum/`, `src/`, `.agents/`.
4. Rédiger ou vérifier le README d'accueil du dépôt.

## 2. Déclenchement

- **Quand l'activer :**
  - Yaasir crée un nouveau projet web.
  - Le dépôt existant doit être vérifié ou aligné sur l'arborescence standard.
  - Commande `/init-depot` pour initialiser, contrôler ou réaligner le dépôt et le README.
- **Quand NE PAS l'activer :**
  - Cadrage du périmètre ou de la stack (utiliser `cadrage-produit` via `sprint0-build` pour ce projet).
  - Construction des livrables du Sprint 0 (utiliser `sprint0-build`).
  - Développement d'une fonctionnalité (utiliser `dev`).

## 3. Missions Disponibles

L'agent identifie le travail demandé et exécute la mission correspondante située dans `missions/` :

- missions/initialiser-depot-existant.md : Vérifie le dépôt `blog-des-laureats` et la branche `sprint-0n1`, ou initialise un nouveau dépôt, avec `.gitignore` et arborescence standard.
- missions/rediger-readme-accueil.md : Rédige le README d'accueil vitrine du dépôt (identité, vision, stack, démarrage rapide).

## 4. Règles Obligatoires

- Souveraineté de Yaasir : interdiction formelle de `git commit` ou de `git push` sans son approbation explicite (règle 02).
- Dépôt de référence : `mesbahimohammedyassirsolicode-star/blog-des-laureats`, branche Sprint 0 `sprint-0n1`.
- Arborescence standard : `docs/`, `sprints/`, `scrum/`, `src/`, `.agents/`.
- Stack : Laravel 13, PHP 8.5, MySQL 8.0, Tailwind v4, Preline UI, Alpine.js, Spatie RBAC, Sanctum, PHPUnit 12.
- Format : français niveau A2, listes à puces directes (`- `), zéro tableau Markdown, liens relatifs obligatoires.
- Un seul livrable officiel par mission.
