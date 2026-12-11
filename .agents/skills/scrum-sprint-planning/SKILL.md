---
name: scrum-sprint-planning
description: >-
  Planifie un sprint Scrum du Blog des Lauréats. À utiliser quand Yaasir
  demande de planifier le Sprint 1 ou un sprint suivant. Elle vérifie
  d'abord qu'un GO existe dans sprints/pv-review-0.md, puis sélectionne les
  stories, découpe les tâches en moins de 8 heures et fixe la Definition of
  Ready et la Definition of Done.
version: 1.0.0
---

# Skill Sprint Planning Scrum : /scrum-sprint-planning

## 1. Mission

Prendre en charge la planification des sprints du Blog des Lauréats :

1. Vérifier qu'un GO existe dans `sprints/pv-review-0.md` après une vraie Review 0 avec le PO Fouad. Sinon, s'arrêter et demander.
2. Sélectionner les User Stories du sprint à partir du backlog `scrum/product-backlog.md`.
3. Découper le travail en tâches techniques de moins de 8 heures.
4. Produire la feuille d'engagement `sprints/sprint-N.md` avec objectif, DoR et DoD.

## 2. Déclenchement

- **Quand l'activer :**
  - Yaasir demande de planifier le Sprint 1 ou un sprint suivant.
  - Yaasir demande de revoir l'objectif ou le périmètre d'un sprint planifié.
  - Commande `/scrum-sprint-planning` pour planifier un sprint.
- **Quand NE PAS l'activer :**
  - Aucun GO n'est consigné dans `sprints/pv-review-0.md` : s'arrêter et utiliser `review0` pour tenir la Review 0.
  - Backlog global et priorisation MoSCoW (utiliser `sprint0-build`).
  - Développement des stories planifiées (utiliser `dev`).
  - Bilan du sprint terminé (utiliser `scrum-sprint-retrospective`).

## 3. Missions Disponibles

L'agent identifie le travail demandé et exécute la mission correspondante située dans `missions/` :

- missions/planifier-sprint-1.md : Planifie le Sprint 1 proposé (23 pts : US-01 5, US-02 5, US-09 8, US-12 5), avec objectif, tâches de moins de 8 heures et DoD (`sprints/sprint-1.md`).
- missions/preparer-definition-of-ready.md : Prépare la Definition of Ready des stories du sprint suivant, avec critères d'acceptation vérifiés avant le démarrage.

## 4. Règles Obligatoires

- Garde-fou GO : lire `sprints/pv-review-0.md` en premier. Sans GO prononcé lors d'une Review 0 tenue avec le PO Fouad, ne pas planifier le Sprint 1.
- Sprint 1 proposé : 23 points, US-01 (5), US-02 (5), US-09 (8), US-12 (5). Must restants 17 pts au Sprint 2.
- US-05 non planifiée tant que Yasmine n'a pas confirmé son sens (« filter by age »).
- Tâches techniques de moins de 8 heures chacune.
- Points : estimations relatives à confirmer en Sprint Planning, pas des heures.
- Format : français niveau A2, listes à puces directes (`- `), zéro tableau Markdown, liens relatifs obligatoires, moins de 150 lignes.
- Un seul livrable officiel par mission.
