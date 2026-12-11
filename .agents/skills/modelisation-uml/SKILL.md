---
name: modelisation-uml
description: >-
  Modélise le Blog des Lauréats en UML. À utiliser quand Yaasir demande le
  diagramme de contexte, les cas d'usage ou le diagramme de classes. Elle
  travaille uniquement à partir des sources réelles : diagramme de contexte
  local et backlog de 16 User Stories. Tout élément non confirmé est marqué
  [À CONFIRMER].
version: 1.0.0
---

# Skill Modélisation UML : /modelisation-uml

## 1. Mission

Modéliser le Blog des Lauréats en UML, à partir des sources réelles uniquement :

1. Modéliser le diagramme de contexte avec les 3 acteurs : Administrateur, Lauréat, Visiteur.
2. Modéliser les cas d'usage, tracés vers les 16 User Stories du backlog.
3. Modéliser le diagramme de classes (Article, User et autres) uniquement à partir des éléments confirmés du backlog.

## 2. Déclenchement

- **Quand l'activer :**
  - Yaasir demande un diagramme de contexte, des cas d'usage ou un diagramme de classes.
  - Yaasir demande de vérifier la cohérence entre les diagrammes et le backlog.
  - Commande `/modelisation-uml` pour modéliser ou auditer les diagrammes.
- **Quand NE PAS l'activer :**
  - Architecture en couches et ADR (utiliser `architecture-logicielle`).
  - Schéma relationnel de base de données (utiliser `architecture-logicielle` puis `db-migration`).
  - Codage direct (utiliser `dev`).

## 3. Missions Disponibles

L'agent identifie le travail demandé et exécute la mission correspondante située dans `missions/` :

- missions/modeliser-contexte-cas-usage.md : Modélise le diagramme de contexte et les cas d'usage, tracés vers le backlog (`docs/modelisation/contexte-cas-usage.md`).
- missions/modeliser-classes.md : Modélise le diagramme de classes à partir des éléments confirmés du backlog (`docs/modelisation/diagramme-classes.md`).

## 4. Règles Obligatoires

- Sources uniques : diagramme de contexte local (`lab/lab-product-backlog/diagramdecontext.mmd`) et backlog `scrum/product-backlog.md` (16 US, 63 pts).
- Acteurs : Administrateur, Lauréat, Visiteur uniquement. Ne pas inventer d'acteur, de cas d'usage ou de classe.
- Tout élément non confirmé est marqué [À CONFIRMER] et ne compte pas comme un livrable validé.
- US-05 non modélisée comme filtre par âge tant que Yasmine n'a pas confirmé son sens.
- Format : français niveau A2, listes à puces directes (`- `), zéro tableau Markdown, liens relatifs obligatoires, moins de 150 lignes.
- Un seul livrable officiel par mission.
