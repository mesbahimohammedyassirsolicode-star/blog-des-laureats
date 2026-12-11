---
name: dev-back-end
description: >-
  Implémente le backend Laravel 13 du Blog des Lauréats. À utiliser quand
  Yaasir demande un contrôleur, un service, une validation, une policy ou une
  API REST. Elle impose des contrôleurs minces, la validation FormRequest,
  les Services, les Policies et Gates, et l'API Sanctum sous /api/v1/*.
version: 1.0.0
---

# Skill Développement Backend : /dev-back-end

## 1. Mission

Prendre en charge le backend du Blog des Lauréats, en Laravel 13 + MySQL 8.0 :

1. Écrire des contrôleurs minces qui délèguent la logique métier aux Services.
2. Valider chaque entrée avec des FormRequest.
3. Sécuriser l'accès avec Policies, Gates et RBAC.
4. Exposer l'API REST versionnée `/api/v1/*` avec Sanctum et des API Resources JSON.

## 2. Déclenchement

- **Quand l'activer :**
  - Yaasir demande un contrôleur, un service, une validation, une policy ou une API.
  - Yaasir demande de sécuriser une route ou une action.
  - Commande `/dev-back-end` pour implémenter ou auditer le backend.
- **Quand NE PAS l'activer :**
  - Migrations et modèles (utiliser `db-migration`).
  - Vues Blade et interface (utiliser `dev-front-end`).
  - Orchestration complète d'un incrément (utiliser `dev`).

## 3. Missions Disponibles

L'agent identifie le travail demandé et exécute la mission correspondante située dans `missions/` :

- missions/implementer-backend.md : Implémente la route, le FormRequest, le contrôleur mince et le Service, en Test-First, avec un test fonctionnel PHPUnit par route.
- missions/securiser-api.md : Sécurise les routes et l'API `/api/v1/*` avec Policies, Gates, RBAC et Sanctum, et vérifie chaque règle d'accès par un test.

## 4. Règles Obligatoires

- Zéro logique métier dans les contrôleurs : toute requête Eloquent ou règle métier va dans un Service injecté dans le contrôleur.
- Validation systématique par FormRequest, protection CSRF et XSS.
- [À CONFIRMER avec l'encadrant] : le dépôt enseignant impose un RBAC 100 % Laravel natif, sans package externe. La stack de Yaasir prévoit Spatie RBAC. Garder Spatie jusqu'à décision explicite, ne jamais basculer en silence.
- API RESTful normalisée sous `/api/v1/*`, réponses JSON via API Resources, authentification Sanctum.
- Test-First : un test fonctionnel PHPUnit par route créée. Exécuter `php artisan test` avant de valider.
- US-09 et US-10 : un lauréat ne modifie ou ne supprime que ses propres articles. US-12 : un visiteur ne voit jamais un article non validé.
- Format : français niveau A2, listes à puces directes (`- `), zéro tableau Markdown, liens relatifs obligatoires.
- Un seul livrable officiel par mission.
