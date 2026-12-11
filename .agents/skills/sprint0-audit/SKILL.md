---
name: sprint0-audit
description: >-
  Audite le dépôt Blog des Lauréats pour vérifier l'exhaustivité du Sprint 0.
  À utiliser quand Yaasir demande si le Sprint 0 est terminé, ce qui manque,
  ou si un GO a été prononcé. Elle vérifie les branches main, sprint1 et
  sprint-0n1, liste lesquels des 13 livrables existent ou manquent, compare
  les affirmations du rapport avec les fichiers qui existent réellement, et
  rend compte honnêtement avec des nombres, sans jamais affirmer un GO.
version: 1.0.0
---

# Skill Audit Sprint 0 : /sprint0-audit

## 1. Mission

Prendre en charge l'audit de l'état réel du Sprint 0 du Blog des Lauréats :

1. Lister les branches du dépôt et relever le dernier commit de `main`, `sprint1` et `sprint-0n1`.
2. Vérifier la présence des 13 livrables du Sprint 0 sur la branche `sprint-0n1`.
3. Comparer chaque affirmation du rapport avec les fichiers qui existent réellement.
4. Produire un rapport d'audit court, avec des nombres, sans jamais affirmer un GO.

## 2. Déclenchement

- **Quand l'activer :**
  - Yaasir demande si le Sprint 0 est terminé ou ce qui manque.
  - Yaasir demande si un GO a été prononcé.
  - Avant de construire des livrables, pour savoir ce qui manque vraiment.
  - Commande `/sprint0-audit` pour auditer l'état du Sprint 0.
- **Quand NE PAS l'activer :**
  - Construction de livrables manquants (utiliser `sprint0-build`).
  - Test de la maquette (utiliser `sprint0-maquette`).
  - Préparation ou consignation de la Review 0 (utiliser `review0`).
  - Développement Laravel (utiliser `sprint1-laravel`).

## 3. Missions Disponibles

L'agent identifie le travail demandé et exécute la mission correspondante située dans `missions/` :

- missions/auditer-branche.md : Vérifie les branches et la présence des 13 livrables sur `sprint-0n1`, avec tailles et nombres de lignes.
- missions/rapporter-ecarts.md : Compare les affirmations du rapport (chapitres 03, 04, 05) avec les fichiers réels, et rédige le rapport d'audit final.

## 4. Règles Obligatoires

- Dépôt : `mesbahimohammedyassirsolicode-star/blog-des-laureats`, branche prioritaire `sprint-0n1` (avec un zéro).
- Compteurs exacts : 8 interviews du 13/11/2026, 16 US, 63 pts (Must 40, Should 15, Could 8).
- Aucune chaîne du dépôt enseignant n'apparaît dans les faits : Youssef, Sara, Karim, « 10 entretiens », « 30+ lauréats ».
- Aucun GO n'est affirmé sans une Review 0 tenue avec le PO Fouad.
- Une absence est un résultat d'audit. Ne jamais combler une absence par une affirmation.
- Format : français niveau A2, listes à puces directes (`- `), zéro tableau Markdown, liens relatifs obligatoires.
- Un seul livrable officiel par mission.
