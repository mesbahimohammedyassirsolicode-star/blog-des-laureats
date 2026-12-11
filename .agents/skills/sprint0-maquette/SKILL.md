---
name: sprint0-maquette
description: >-
  Construit, vérifie et corrige la maquette interactive de la page d'accueil
  du Blog des Lauréats. À utiliser quand Yaasir demande de construire,
  montrer, tester ou corriger la maquette. Elle suit exactement
  docs/conception/maquettes-sprint-1.md : Tailwind et Alpine.js uniquement,
  6 zones, 6 cartes d'exemple, filtres par catégorie et niveau, recherche en
  temps réel, modale de lecture et mode sombre, puis elle exécute le
  protocole de 5 tests et rend compte des résultats réels.
version: 1.0.0
---

# Skill Maquette Interactive : /sprint0-maquette

## 1. Mission

Prendre en charge la maquette interactive de la page d'accueil du Blog des Lauréats :

1. Construire ou corriger le prototype autonome `docs/conception/maquettes/index.html` selon sa spécification.
2. Exécuter le protocole de 5 tests dans un navigateur et noter les résultats réels.
3. Corriger les échecs, puis refaire les 5 tests avant de montrer la maquette à Yaasir.

## 2. Déclenchement

- **Quand l'activer :**
  - Yaasir demande de construire, montrer, tester ou corriger la maquette.
  - La maquette ne s'affiche pas bien, ou un filtre, la recherche, la modale ou le mode sombre ne fonctionne pas.
  - Commande `/sprint0-maquette` pour construire ou tester la maquette d'accueil.
- **Quand NE PAS l'activer :**
  - Construction des autres livrables du Sprint 0 (utiliser `sprint0-build`).
  - Audit de l'état du Sprint 0 (utiliser `sprint0-audit`).
  - Développement de la page d'article réelle en Laravel (utiliser `sprint1-laravel`).
  - Consignation des résultats de test en Review 0 (utiliser `review0`).

## 3. Missions Disponibles

L'agent identifie le travail demandé et exécute la mission correspondante située dans `missions/` :

- missions/construire-maquette.md : Construit ou corrige `docs/conception/maquettes/index.html` en staging selon la spécification des 6 zones.
- missions/tester-maquette.md : Exécute le protocole de 5 tests dans un navigateur, note les résultats réels, et corrige puis reteste en cas d'échec.

## 4. Règles Obligatoires

- Prototype autonome, HTML5 sémantique, Tailwind CDN + Alpine.js uniquement. Preline : style et classes uniquement, jamais de JavaScript Preline.
- 6 zones, 6 cartes d'exemple, filtres catégorie ET niveau combinables, recherche en temps réel, état vide avec bouton de réinitialisation, modale avec deux modes de fermeture, mode sombre (US-16).
- Bandeau visible : « Maquette — contenu d'exemple, pas des articles publiés ». Auteurs d'exemple avec la mention « Exemple — Lauréat ».
- Aucune image externe, aucun compteur inventé, aucune erreur console.
- Ne jamais déclarer un test réussi sans l'avoir exécuté.
- Exemple de référence : `.agents/skills/sprint0-build/resources/examples/docs/conception/maquettes/index.html`.
- Format : français niveau A2, listes à puces directes (`- `), zéro tableau Markdown, liens relatifs obligatoires.
- Un seul livrable officiel par mission.
