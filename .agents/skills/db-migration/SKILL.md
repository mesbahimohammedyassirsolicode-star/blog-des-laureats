---
name: db-migration
description: >-
  Crée les migrations, modèles Eloquent et données de test du Blog des
  Lauréats. À utiliser quand Yaasir demande la base MySQL 8.0, une migration,
  un modèle, une factory ou un seeder. Elle travaille en Test-First, avec
  RefreshDatabase dans src/tests/.
version: 1.0.0
---

# Skill Migrations et Base de Données : /db-migration

## 1. Mission

Prendre en charge la couche données du Blog des Lauréats, sous MySQL 8.0 :

1. Créer les migrations déclaratives versionnées pour chaque table.
2. Créer les modèles Eloquent, les Enums et les relations.
3. Créer les factories et les seeders pour les données de test et de démonstration.

## 2. Déclenchement

- **Quand l'activer :**
  - Yaasir demande une migration, un modèle, une factory ou un seeder.
  - Yaasir demande de créer ou de modifier la structure de la base.
  - Commande `/db-migration` pour créer ou auditer la couche données.
- **Quand NE PAS l'activer :**
  - Architecture et schéma relationnel amont (utiliser `architecture-logicielle`).
  - Contrôleurs, services et API (utiliser `dev-back-end`).
  - Vues Blade et interface (utiliser `dev-front-end`).

## 3. Missions Disponibles

L'agent identifie le travail demandé et exécute la mission correspondante située dans `missions/` :

- missions/creer-migrations-modeles.md : Crée les migrations versionnées, les modèles Eloquent, les Enums et les relations, à partir du schéma validé.
- missions/creer-factories-seeders.md : Crée les factories et les seeders, avec des données de test réalistes, sans contenu inventé présenté comme réel.

## 4. Règles Obligatoires

- MySQL 8.0 exclusivement, en développement et en tests (base de test séparée, `.env.testing`).
- Migrations déclaratives et versionnées, jamais de modification directe de la base sans migration.
- Modèles Eloquent uniquement à partir des éléments confirmés du backlog et du schéma validé.
- Tests avec `RefreshDatabase` dans `src/tests/` (Unit et Feature).
- Données de démonstration étiquetées comme exemples, jamais présentées comme des articles publiés réels.
- Format : français niveau A2, listes à puces directes (`- `), zéro tableau Markdown, liens relatifs obligatoires.
- Un seul livrable officiel par mission.
