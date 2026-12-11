---
name: sprint1-laravel
description: >-
  Livre le socle Laravel 13 du Blog des Lauréats puis le Sprint 1.
  À utiliser quand Yaasir demande le socle Hello World ou de démarrer le
  Sprint 1. Elle vérifie d'abord qu'un GO existe dans sprints/pv-review-0.md
  après une vraie Review 0, s'arrête et demande si ce n'est pas le cas, puis
  construit le socle Laravel 13 et MySQL avec des tests qui passent, et
  seulement ensuite implémente les 23 points du Sprint 1 (US-01, US-02,
  US-09, US-12).
version: 1.0.0
---

# Skill Socle Laravel et Sprint 1 : /sprint1-laravel

## 1. Mission

Prendre en charge le socle technique Laravel 13 puis le Sprint 1 du Blog des Lauréats :

1. Vérifier d'abord qu'un GO existe dans `sprints/pv-review-0.md` après une vraie Review 0. Sinon, s'arrêter et demander.
2. Construire le socle Hello World Laravel 13 connecté à MySQL, avec des tests qui passent réellement.
3. Implémenter ensuite les 23 points du Sprint 1, en Test-First, une story à la fois.

## 2. Déclenchement

- **Quand l'activer :**
  - Yaasir demande le socle Hello World Laravel 13.
  - Yaasir demande de démarrer le Sprint 1 après un GO en Review 0.
  - Commande `/sprint1-laravel` pour livrer le socle puis le Sprint 1.
- **Quand NE PAS l'activer :**
  - Aucun GO n'est consigné dans `sprints/pv-review-0.md` : s'arrêter et utiliser `review0` pour tenir la Review 0.
  - Construction des livrables documentaires du Sprint 0 (utiliser `sprint0-build`).
  - Construction ou test de la maquette HTML (utiliser `sprint0-maquette`).
  - Audit de l'état du Sprint 0 (utiliser `sprint0-audit`).

## 3. Missions Disponibles

L'agent identifie le travail demandé et exécute la mission correspondante située dans `missions/` :

- missions/socle-hello-world.md : Crée l'application Laravel 13 dans `src/`, la page Hello World, le test fonctionnel, et valide `php artisan test` et `npm run build`.
- missions/developper-sprint1.md : Implémente les 23 points du Sprint 1 (US-01 5 pts, US-02 5 pts, US-09 8 pts, US-12 5 pts), en Test-First, après GO uniquement.

## 4. Règles Obligatoires

- Garde-fou GO : lire `sprints/pv-review-0.md` en premier. Sans GO prononcé lors d'une Review 0 tenue avec le PO Fouad, ne pas démarrer le Sprint 1.
- Stack : Laravel 13, PHP 8.5, MySQL 8.0, Tailwind v4, Preline UI, Alpine.js, Spatie RBAC, Sanctum, PHPUnit 12.
- [À CONFIRMER avec l'encadrant] : le dépôt enseignant impose un RBAC 100 % Laravel natif, sans package externe. La stack de Yaasir prévoit Spatie RBAC. Garder Spatie jusqu'à décision explicite.
- Architecture 2 couches : logique métier dans des classes Service, contrôleurs courts.
- Test-First : un test fonctionnel Laravel par route créée. Exécuter `php artisan test` et `npm run build` avant de valider une story.
- US-05 non développé tant que Yasmine n'a pas confirmé son sens (« filter by age »).
- Aucune donnée inventée : les articles affichés sont des articles réels de la base, pas des exemples déguisés.
- Format : français niveau A2, listes à puces directes (`- `), zéro tableau Markdown, liens relatifs obligatoires.
- Un seul livrable officiel par mission.
