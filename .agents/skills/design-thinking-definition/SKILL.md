---
name: design-thinking-definition
description: >-
  Formule la vision produit et le Point of View du Blog des Lauréats.
  À utiliser quand Yaasir demande la vision, le POV ou les objectifs SMART
  du produit. Elle travaille uniquement à partir des 8 interviews réelles du
  13/11/2026 : aucun persona, âge, citation ou chiffre inventé.
version: 1.0.0
---

# Skill Vision Produit et Point of View : /design-thinking-definition

## 1. Mission

Prendre en charge la définition du produit du Blog des Lauréats :

1. Formuler la vision produit et le Point of View (POV) à partir des 8 interviews du 13/11/2026.
2. Cadrer les objectifs SMART de la note de cadrage comme des objectifs, jamais comme des résultats.
3. Produire `docs/produit/vision-produit.md`.

## 2. Déclenchement

- **Quand l'activer :**
  - Yaasir demande la vision produit ou le POV.
  - Yaasir demande de revoir les objectifs SMART du produit.
  - Commande `/design-thinking-definition` pour formuler ou auditer la vision.
- **Quand NE PAS l'activer :**
  - Carte d'empathie ou fiches personas (utiliser `sprint0-build`, qui couvre l'empathie du Sprint 0).
  - Backlog et User Stories (utiliser `sprint0-build` pour le Sprint 0, `scrum-sprint-planning` pour les sprints suivants).
  - Maquette ou UI Kit (utiliser `sprint0-maquette`).

## 3. Missions Disponibles

L'agent identifie le travail demandé et exécute la mission correspondante située dans `missions/` :

- missions/formuler-vision-pov.md : Formule la vision et le POV à partir des besoins réels exprimés en interview (`docs/produit/vision-produit.md`).
- missions/cadrer-objectifs-smart.md : Cadre les objectifs SMART de la note de cadrage et les relie à la vision, sans les présenter comme des résultats.

## 4. Règles Obligatoires

- Sources uniques : les 8 interviews du 13/11/2026 (Zindine Hayani, Amzian Yasmine, Siham, Mestapha, Rajae, Mouad, Yasmine, Mariam).
- Ne jamais inventer de persona, d'âge, de métier, de citation, de chiffre ou de compteur. Les objectifs SMART sont des objectifs, pas des résultats.
- Contenu du dépôt enseignant interdit : les personas Youssef, Sara et Karim, « 10 entretiens » et « 30+ lauréats » ne sont PAS les faits de Yaasir.
- Périmètre : plateforme web ET application mobile de lecture seule, selon la note de cadrage.
- Format : français niveau A2, listes à puces directes (`- `), zéro tableau Markdown, liens relatifs obligatoires, moins de 150 lignes.
- Un seul livrable officiel par mission.
