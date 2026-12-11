---
name: dev-front-end
description: >-
  Implémente le frontend du Blog des Lauréats en Blade, Tailwind v4, Preline
  UI et Alpine.js. À utiliser quand Yaasir demande une vue, un composant ou
  une page. Elle suit la maquette validée du Sprint 0 : grille responsive
  1/2/3 colonnes, filtres, recherche, modale de lecture et mode sombre.
version: 1.0.0
---

# Skill Développement Frontend : /dev-front-end

## 1. Mission

Prendre en charge le frontend du Blog des Lauréats, en Blade + Tailwind v4 + Preline UI + Alpine.js :

1. Créer les vues Blade à partir de la maquette validée du Sprint 0.
2. Appliquer le design system : tokens Tailwind, composants Preline UI, dynamisme Alpine.js.
3. Garantir le responsive (1 colonne mobile, 2 tablette, 3 desktop) et le mode sombre (US-16).

## 2. Déclenchement

- **Quand l'activer :**
  - Yaasir demande une vue Blade, un composant ou une page.
  - Yaasir demande de corriger l'interface, le responsive ou le mode sombre.
  - Commande `/dev-front-end` pour implémenter ou auditer le frontend.
- **Quand NE PAS l'activer :**
  - Maquette HTML autonome du Sprint 0 (utiliser `sprint0-maquette`).
  - Contrôleurs, services et API (utiliser `dev-back-end`).
  - Orchestration complète d'un incrément (utiliser `dev`).

## 3. Missions Disponibles

L'agent identifie le travail demandé et exécute la mission correspondante située dans `missions/` :

- missions/implementer-vues-blade.md : Implémente les vues Blade à partir de la maquette, avec filtres par catégorie et niveau, recherche, modale de lecture et mode sombre.
- missions/verifier-responsive-accessibilite.md : Vérifie le responsive sur mobile, tablette et desktop, le menu hamburger, le mode sombre et l'absence d'erreur console.

## 4. Règles Obligatoires

- Référence visuelle : la maquette `docs/conception/maquettes/index.html` et sa spécification `docs/conception/maquettes-sprint-1.md` (6 zones, filtres, recherche, modale, responsive 375 px).
- Interface simple et minimaliste, descriptions courtes, langue simple pour débutants, articles avec images (exigences transversales du backlog).
- Grille responsive : 1 colonne sous 640 px, 2 colonnes de 640 à 1024 px, 3 colonnes au-dessus de 1024 px.
- Mode sombre (US-16) et menu hamburger sous 768 px.
- Aucun article d'exemple affiché comme un article publié réel : les données affichées viennent de la base, avec un état vide clair s'il n'y a aucun article.
- Validation : exécuter `npm run build` et vérifier la page dans le navigateur avant de valider.
- Format : français niveau A2, listes à puces directes (`- `), zéro tableau Markdown, liens relatifs obligatoires.
- Un seul livrable officiel par mission.
