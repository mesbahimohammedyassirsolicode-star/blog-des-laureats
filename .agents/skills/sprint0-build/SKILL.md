---
name: sprint0-build
description: >-
  Construit les livrables manquants du Sprint 0 du Blog des Lauréats
  uniquement à partir des sources réelles des interviews et du backlog.
  À utiliser quand Yaasir demande de corriger ou de compléter le Sprint 0,
  ou quand la skill sprint0-audit a trouvé des livrables manquants. Elle lit
  d'abord les sources, construit les 13 fichiers en staging, vérifie chaque
  fichier, et demande avant de pousser quoi que ce soit sur GitHub.
version: 1.0.0
---

# Skill Construction Sprint 0 : /sprint0-build

## 1. Mission

Prendre en charge la construction des livrables manquants du Sprint 0 du Blog des Lauréats :

1. Lire toutes les sources réelles avant d'écrire quoi que ce soit.
2. Construire les 13 fichiers du Sprint 0 dans un dossier de staging, jamais directement dans le dépôt.
3. Vérifier chaque fichier, puis demander l'approbation de Yaasir avant tout push sur GitHub.

## 2. Déclenchement

- **Quand l'activer :**
  - Yaasir demande de corriger ou de compléter le Sprint 0.
  - La skill `sprint0-audit` a trouvé des livrables manquants.
  - Commande `/sprint0-build` pour construire les livrables manquants du Sprint 0.
- **Quand NE PAS l'activer :**
  - Audit de l'état du Sprint 0 sans construction (utiliser `sprint0-audit`).
  - Construction ou test de la maquette seule (utiliser `sprint0-maquette`).
  - Préparation ou consignation de la Review 0 (utiliser `review0`).
  - Développement Laravel (utiliser `sprint1-laravel`).

## 3. Missions Disponibles

L'agent identifie le travail demandé et exécute la mission correspondante située dans `missions/` :

- missions/lire-sources.md : Lit les 8 interviews du 13/11/2026, la synthèse d'empathie, le diagramme de contexte et le backlog local avant toute écriture.
- missions/construire-livrables.md : Construit les 13 fichiers du Sprint 0 en staging, dans l'ordre, en respectant le format.
- missions/verifier-avant-push.md : Vérifie chaque fichier avec la checklist, montre le résultat à Yaasir, et ne pousse sur `sprint-0n1` qu'après son approbation explicite.

## 4. Règles Obligatoires

- Sources réelles uniquement : 8 interviews du 13/11/2026 (Zindine Hayani, Amzian Yasmine, Siham, Mestapha, Rajae, Mouad, Yasmine, Mariam), synthèse d'empathie, diagramme de contexte (Administrateur / Lauréat / Visiteur), backlog local (16 US, 63 pts), note de cadrage et stack technique du dépôt.
- Exemples de sortie attendue : `.agents/skills/sprint0-build/resources/examples/` — lire chaque exemple avant de rédiger le fichier correspondant.
- Format : français niveau A2, UTF-8, moins de 150 lignes, zéro tableau Markdown, zéro case à cocher, liens relatifs obligatoires.
- Aucune chaîne interdite : « Youssef », « Sara Benjelloun », « Karim Mansouri », « 30+ Lauréats », « 10 entretiens », « GO! » comme résultat affirmé.
- Le PV et la rétrospective sont des BROUILLONS uniquement : aucun résultat ni aucune décision avant la Review 0.
- US-05 « filter by age » : sens non confirmé. Écrire l'interprétation « filtrer par date / ancienneté » et préciser qu'elle doit être confirmée avec Yasmine avant développement.
- Un seul livrable officiel par mission.
