# Mission : construire-maquette

## But

Construire ou corriger `docs/conception/maquettes/index.html` en staging, selon la spécification des 6 zones.

## Entrées

- Spécification : `docs/conception/maquettes-sprint-1.md` (6 zones, breakpoints, protocole de 5 tests).
- UI Kit : `docs/conception/ui-kit.md` (palette indigo-600 primaire, badges par catégorie, typographie, rayons et ombres).
- User Flow : `docs/conception/user-flow.md`.
- Exemple de référence : `.agents/skills/sprint0-build/resources/examples/docs/conception/maquettes/index.html`.
- Fichier à produire ou corriger : `docs/conception/maquettes/index.html`, dans le dossier de staging. Jamais directement dans le dépôt.

## Spécification à respecter

- Prototype autonome, HTML5 sémantique, Tailwind CDN + Alpine.js uniquement. Preline : style et classes uniquement, jamais de JavaScript Preline.
- 6 zones :
  - Zone 1, en-tête sticky avec logo « BL », liens Accueil et Articles, recherche en temps réel, bouton « Espace Lauréat », bouton mode sombre, hamburger mobile sous 768 px.
  - Zone 2, Hero Section avec badge, titre, paragraphe court, deux boutons d'action, sans aucun compteur d'articles ou de lauréats.
  - Zone 3, barre de filtres par catégorie (Tous, Carrière & Tests techniques, Laravel & Développement, Organisation & Méthodologie, Insertion & Parcours) et par niveau (Tous les niveaux, Débutant, Intermédiaire, Avancé).
  - Zone 4, grille de 6 cartes d'exemple.
  - Zone 5, modale de lecture rapide.
  - Zone 6, pied de page sombre slate-900 en 3 colonnes.
- 6 cartes d'exemple : bloc visuel coloré, badge catégorie, badge niveau, titre, extrait court, auteur d'exemple et date d'exemple. Auteurs : prénoms issus des interviews, avec la mention visible « Exemple — Lauréat ».
- Bandeau visible : « Maquette — contenu d'exemple, pas des articles publiés ».
- Filtres catégorie ET niveau combinables, recherche textuelle en temps réel, état vide avec bouton « Réinitialiser les filtres », modale qui s'ouvre au clic sur une carte et se ferme par le bouton « Fermer » et par le clic à l'extérieur, mode sombre (US-16) qui change fond et texte de toute la page.
- Breakpoints : mobile moins de 640 px = 1 colonne, menu hamburger. Tablette 640 à 1024 px = 2 colonnes. Desktop plus de 1024 px = 3 colonnes.
- Aucune image externe, aucun compteur inventé, aucune erreur console.

## Étapes

1. Lire la spécification, l'UI Kit, le User Flow et l'exemple de référence.
2. Écrire ou corriger le fichier dans le dossier de staging.
3. Vérifier le fichier : structure des 6 zones, 6 cartes, filtres, recherche, modale, mode sombre, bandeau d'exemple, zéro image externe, zéro compteur.
4. Passer à la mission `tester-maquette.md`.
