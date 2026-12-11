---
name: scrum-sprint-retrospective
description: >-
  Anime la rétrospective d'un sprint du Blog des Lauréats. À utiliser quand
  Yaasir demande le bilan d'un sprint terminé. Elle consigne uniquement les
  résultats réels de la cérémonie dans sprints/retrospective-N.md, avec des
  actions d'amélioration portées par un responsable et un critère mesurable.
version: 1.0.0
---

# Skill Rétrospective Scrum : /scrum-sprint-retrospective

## 1. Mission

Prendre en charge le bilan réflexif des sprints du Blog des Lauréats :

1. Animer la rétrospective du sprint terminé, avec l'équipe et le Scrum Master.
2. Consigner ce qui a bien fonctionné, ce qui a ralenti, ce qui a été appris et les opportunités d'amélioration.
3. Produire `sprints/retrospective-N.md` avec un plan d'actions : chaque action a un responsable et un critère mesurable.

## 2. Déclenchement

- **Quand l'activer :**
  - Yaasir demande la rétrospective d'un sprint terminé.
  - Yaasir demande de préparer ou de consigner la rétrospective 0.
  - Commande `/scrum-sprint-retrospective` pour animer ou consigner une rétrospective.
- **Quand NE PAS l'activer :**
  - Démonstration de l'incrément devant le PO et décision GO / No-GO (utiliser `review0`).
  - Planification du sprint suivant (utiliser `scrum-sprint-planning`).
  - Audit de l'état du Sprint 0 (utiliser `sprint0-audit`).

## 3. Missions Disponibles

L'agent identifie le travail demandé et exécute la mission correspondante située dans `missions/` :

- missions/animer-retrospective.md : Anime la rétrospective avec les 4 piliers (bien fonctionné, ralenti, appris, opportunités) et recueille les faits réels de l'équipe.
- missions/consigner-actions.md : Consigne le plan d'actions d'amélioration continue dans `sprints/retrospective-N.md`, avec responsable et critère mesurable par action.

## 4. Règles Obligatoires

- Remplir uniquement avec les résultats réels de la cérémonie tenue. Ne jamais pré-remplir un bilan, un GO ou une action avant la rétrospective.
- Pour la rétrospective 0 : `sprints/retrospective-0.md` est un BROUILLON tant que la cérémonie n'a pas eu lieu.
- Chaque action d'amélioration a un responsable nommé et un critère mesurable, sinon elle n'est pas consignée.
- Aucune donnée inventée : pas de résultat de test, pas de validation, pas de chiffre non vérifié.
- Format : français niveau A2, listes à puces directes (`- `), zéro tableau Markdown, liens relatifs obligatoires, moins de 150 lignes.
- Un seul livrable officiel par mission.
