# Spécification de la Maquette d'Accueil : Blog des Lauréats

## 1. Prototype en HTML et CSS
- La maquette interactive de la page d'accueil est un prototype autonome, testable dans un navigateur web.
- Accès direct au prototype : [Consulter la Maquette HTML (maquettes/index.html)](./maquettes/index.html).
- Stack de la maquette :
  - Balisage : HTML5 sémantique.
  - Styles : classes Tailwind CSS.
  - Composants : style Preline UI, sans dépendance JavaScript externe autre qu'Alpine.js.
  - Dynamisme client : Alpine.js pour le filtrage en temps réel, la recherche, le menu mobile, la modale et le mode sombre.
- Données de la maquette : les 6 articles affichés sont des exemples écrits pour tester le prototype, pas des articles publiés.
- Auteurs de la maquette : des prénoms issus des interviews sont utilisés comme auteurs d'exemple, avec la mention visible « Exemple — Lauréat ».

## 2. Découpage en 6 zones
- Zone 1, en-tête de navigation : fixe en haut (sticky top-0, z-40), fond semi-transparent flouté.
- Zone 1, contenu : logo « BL » et intitulé « Blog des Lauréats — Solicode Tanger », liens Accueil et Articles, champ de recherche en temps réel, bouton « Espace Lauréat », bouton mode sombre, bouton hamburger sur mobile (moins de 768px).
- Zone 2, Hero Section et proposition de valeur : badge d'identification de la communauté, titre d'accroche, paragraphe d'orientation court, deux boutons d'action (« Explorer les articles », « Découvrir la démarche »).
- Zone 2, chiffres : aucun compteur d'articles ou de lauréats n'est affiché, car aucun chiffre réel n'est vérifié à ce jour ; les objectifs (50 articles au premier trimestre, moins de 300 ms) figurent dans la [Vision Produit](../produit/vision-produit.md) comme des objectifs, pas comme des résultats.
- Zone 3, barre de filtrage : filtres par catégorie (Tous, Carrière & Tests techniques, Laravel & Développement, Organisation & Méthodologie, Insertion & Parcours) et filtres par niveau (Tous les niveaux, Débutant, Intermédiaire, Avancé).
- Zone 3, comportement : le clic met à jour l'état réactif Alpine.js et masque instantanément les articles non concernés, sans rechargement.
- Zone 4, grille d'articles responsive : 6 cartes d'exemple, chacune avec un bloc visuel coloré, un badge catégorie, un badge niveau, un titre, un extrait court, un auteur d'exemple et une date d'exemple.
- Zone 5, modale de lecture rapide : ouverture au clic sur une carte, avec le titre complet, l'auteur d'exemple, le contenu d'exemple structuré et un bouton de fermeture.
- Zone 6, pied de page : fond sombre slate-900, 3 colonnes (présentation, thématiques, cadre institutionnel et encadrement).

## 3. Grille responsive et breakpoints
- Mobile (moins de 640px) : grille à 1 colonne, menu replié sous bouton hamburger, filtres défilables horizontalement.
- Tablette (640px à 1024px) : grille à 2 colonnes, barre de recherche condensée.
- Desktop (plus de 1024px) : grille à 3 colonnes, navigation complète avec champ de recherche élargi.

## 4. Protocole de test utilisateur pour la Review 0
- Le protocole ci-dessous sera appliqué sur le fichier [maquettes/index.html](./maquettes/index.html) lors de la Review 0.
- Test 1, navigation et découverte : ouvrir la maquette dans un navigateur, constater l'affichage immédiat de la Hero Section et de la proposition de valeur.
- Test 2, filtrage réactif : cliquer successivement sur « Carrière & Tests techniques », « Laravel & Développement » et « Tous », puis sur un niveau ; vérifier que la grille se met à jour instantanément sans rechargement.
- Test 3, recherche textuelle : taper « test technique » puis « Laravel » dans le champ de recherche ; vérifier le filtrage instantané des cartes correspondantes.
- Test 4, lecture rapide (modale) : cliquer sur la première carte pour afficher la modale complète ; vérifier la fermeture par le bouton « Fermer » et par le clic à l'extérieur.
- Test 5, responsive : réduire la largeur de la fenêtre à 375px (format smartphone) ; constater le passage en 1 colonne et tester l'ouverture du menu hamburger.
- Résultats : aucun résultat de test n'est consigné avant la Review 0 ; les résultats seront notés dans le [procès-verbal de Review 0](../../sprints/pv-review-0.md).

## Documents associés
- [Maquette interactive](./maquettes/index.html)
- [UI Kit](./ui-kit.md)
- [User Flow](./user-flow.md)
- [Product Backlog](../../scrum/product-backlog.md)
