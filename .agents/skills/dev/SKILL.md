---
name: dev
description: >-
  Orchestre l'implémentation complète d'un incrément Laravel 13 du Blog des
  Lauréats sous TDD. À utiliser quand Yaasir demande d'implémenter une User
  Story ou une tranche verticale. Elle délègue dans l'ordre à db-migration,
  puis dev-back-end et dev-front-end, et ne déclare une tâche terminée que si
  php artisan test et npm run build passent réellement.
version: 1.0.0
---

# Skill Master Développement : /dev

## 1. Mission

Orchestrer l'implémentation complète d'un incrément applicatif Laravel 13 + MySQL 8.0, sous discipline **TDD (Red-Green-Refactor)** :

1. **Couche Données :** déléguer à `db-migration` (migrations, modèles Eloquent, Enums, factories, seeders).
2. **Couche Backend et API :** déléguer à `dev-back-end` (contrôleurs minces, services, validation, sécurité, API REST, PHPUnit).
3. **Couche Frontend :** déléguer à `dev-front-end` (vues Blade, Tailwind CSS v4, Preline UI, Alpine.js).
4. **Validation :** ne déclarer une tâche terminée que si `php artisan test` et `npm run build` passent réellement.

## 2. Déclenchement

- **Quand l'activer :**
  - Yaasir demande d'implémenter une User Story ou une tranche verticale Laravel 13.
  - Yaasir demande de démarrer le développement du Sprint 1 après un GO.
  - Commande `/dev` pour implémenter un incrément complet.
- **Quand NE PAS l'activer :**
  - Cérémonies Scrum (`scrum-sprint-planning`, `review0`, `scrum-sprint-retrospective`).
  - Conception UML ou architecture amont (`modelisation-uml`, `architecture-logicielle`).
  - Audit du Sprint 0 (utiliser `sprint0-audit`).

## 3. Missions Disponibles

L'agent identifie le travail demandé et exécute la mission correspondante située dans `missions/` :

- missions/orchestrer-increment-tdd.md : Exécute l'incrément dans l'ordre — `db-migration`, puis tests `dev-back-end` (Red), puis code `dev-back-end` et `dev-front-end` (Green), puis refactoring.
- missions/valider-increment.md : Valide l'incrément avec `php artisan migrate:fresh --seed`, `php artisan test` et `npm run build`, et ne le déclare terminé que si tout passe.

## 4. Règles Obligatoires

- Garde-fou GO : sans GO consigné dans `sprints/pv-review-0.md` après une vraie Review 0 avec le PO Fouad, ne pas démarrer le Sprint 1.
- Environnement PHP 8.5 isolé par session de terminal, sans modifier Apache.
- Dossier de tests natif : tous les tests PHPUnit dans `src/tests/` (`Unit/` et `Feature/`) avec `RefreshDatabase`.
- Discipline TDD : écrire le test (Red), implémenter le code minimal (Green), refactoriser sans régression (Refactor).
- Validation systématique : exécuter `php artisan test` et `npm run build` avant de déclarer une tâche terminée.
- US-05 non développée tant que Yasmine n'a pas confirmé son sens (« filter by age »).
- Stack : Laravel 13, PHP 8.5, MySQL 8.0, Tailwind v4, Preline UI, Alpine.js, Spatie RBAC, Sanctum, PHPUnit 12.
- Format : français niveau A2, listes à puces directes (`- `), zéro tableau Markdown, liens relatifs obligatoires.
