---
trigger: always_on
---

# Règle 07 — Stack technique : Laravel 13 du Blog des Lauréats

## 1. Stack technique obligatoire

- Framework et runtime : PHP 8.5, Laravel 13.
- Architecture : 2 couches strictes (contrôleurs minces, Form Requests, Services). Logique métier dans des classes Service, jamais dans les contrôleurs.
- Frontend : gabarits Blade, Alpine.js, Tailwind CSS v4, Preline UI.
- Persistance : MySQL 8.0 exclusivement (dev et tests via `.env.testing`), ORM Eloquent, migrations déclaratives versionnées.
- APIs : RESTful normalisées, API Resources JSON, authentification Sanctum.
- Contrôle d'accès : Spatie RBAC, selon `docs/cadrage/stack-technique.md` du dépôt.
- Qualité et tests : TDD strict (Red-Green-Refactor), PHPUnit 12 (tests unitaires et feature).
- Décisions techniques : formalisation obligatoire par ADR (Architecture Decision Records).

## 2. Point à confirmer avec l'encadrant — ne pas trancher seul

- [À CONFIRMER avec l'encadrant] : le dépôt enseignant impose un contrôle d'accès 100 % Laravel natif (Policies, Gates, Enum `UserRole`, middleware `role`), sans package RBAC externe. La stack technique de Yaasir (`docs/cadrage/stack-technique.md`) prévoit Spatie RBAC.
- L'agent garde Spatie RBAC, car c'est la stack décidée dans le dépôt de Yaasir. Il ne bascule pas vers le RBAC natif sans une décision explicite de Yaasir et de l'encadrant ES-SARRAJ Fouad.
- Ce point reste marqué [À CONFIRMER] jusqu'à la décision. Il ne bloque pas le Sprint 0, car le Sprint 0 ne livre pas de code de contrôle d'accès.

## 3. Maquette (exception HTML)

- La maquette `docs/conception/maquettes/index.html` est un prototype autonome : HTML5 + Tailwind CDN + Alpine.js uniquement.
- Preline sert de style et de classes uniquement, jamais de JavaScript Preline dans la maquette.
- Aucune image externe, aucun compteur inventé, aucune erreur console.

## 4. Références partagées

- Carte des livrables : [organisation-livrables.md](../resources/organisation-livrables.md).
- Stratégie de branches : [gitflow-sprint-0n1.md](../resources/gitflow-sprint-0n1.md).
- Exécuter `php artisan test` et `npm run build` avant de valider une User Story. Un test non lancé est un test non passé.
- Ne jamais démarrer le Sprint 1 sans un GO consigné dans `sprints/pv-review-0.md` après une vraie Review 0 avec le PO Fouad.
- Ne jamais affirmer que le socle Hello World Laravel est livré tant que `php artisan test` n'a pas réellement passé.
