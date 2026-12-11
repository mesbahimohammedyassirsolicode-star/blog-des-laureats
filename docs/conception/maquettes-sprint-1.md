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
- Identité visuelle : fond papier stone #FAF7F2, teal-700 primaire, orange-600 pour les appels à l'action, titres en serif. Aucune couleur indigo, aucun pied de page sombre.

## 2. Découpage en 6 zones
- Zone 1, en-tête de navigation : fixe en haut (sticky top-0, z-40), fond papier semi-transparent flouté.
- Zone 1, contenu : bloc logo carré teal avec un « B » serif et intitulé « Blog des Lauréats — Solicode Tanger », liens Accueil et Articles, bouton mode sombre, bouton « Espace Lauréat » orange aux coins droits, bouton hamburger sur mobile (moins de 768px). La recherche n'est pas dans la barre de navigation.
- Zone 2, Hero Section et proposition de valeur : alignée à gauche, deux colonnes sur desktop.
- Zone 2, colonne gauche : sur-titre en petites capitales teal, titre serif, paragraphe d'orientation court, un seul bouton d'action orange (« Explorer les articles ») et un lien texte « Découvrir la démarche ».
- Zone 2, colonne droite : carte bordée « Comment ça marche » avec 3 étapes numérotées (1 Explorer, 2 Lire, 3 Partager son expérience), tirées du user flow.
- Zone 2, chiffres : aucun compteur d'articles ou de lauréats n'est affiché, car aucun chiffre réel n'est vérifié à ce jour ; les objectifs (50 articles au premier trimestre, moins de 300 ms, 100 % responsive) figurent dans la carte « Comment ça marche » comme des objectifs, pas comme des résultats.
- Zone 3, recherche et filtrage : barre de recherche pleine largeur avec icône loupe, puis onglets de catégorie soulignés (Tous, Carrière & Tests techniques, Laravel & Développement, Organisation & Méthodologie, Insertion & Parcours), puis contrôle segmenté de niveau (Tous les niveaux, Débutant, Intermédiaire, Avancé).
- Zone 3, comportement : le clic met à jour l'état réactif Alpine.js et masque instantanément les articles non concernés, sans rechargement. Les deux filtres peuvent se combiner.
- Zone 4, grille d'articles responsive : 6 cartes d'exemple, horizontales à partir de 640px (bloc de couleur à gauche avec grand numéro serif 01 à 06 et libellé de catégorie) et empilées verticalement sur mobile (bloc de couleur en bandeau en haut) ; à droite des libellés catégorie et niveau en petites capitales, un titre serif, un extrait court, une marque d'auteur carrée teal avec initiale, une date d'exemple et une flèche orange.
- Zone 5, modale de lecture rapide : ouverture au clic sur une carte, avec le titre complet en serif, l'auteur d'exemple, l'extrait dans un encadré stone, le contenu d'exemple structuré et un bouton de fermeture. La modale a une bordure gauche teal de 4px.
- Zone 6, pied de page : fond clair stone-100, bordure supérieure teal de 4px, 3 colonnes dans cet ordre (démarche, thématiques, cadre institutionnel et encadrement).

## 3. Grille responsive et breakpoints
- Mobile (moins de 640px) : grille à 1 colonne, cartes empilées verticalement (bloc de couleur en bandeau en haut, contenu en dessous en pleine largeur), menu replié sous bouton hamburger, onglets défilables horizontalement, contrôle de niveau replié sur plusieurs lignes.
- Tablette (640px à 1024px) : grille à 1 colonne, cartes horizontales avec bloc de couleur élargi, barre de recherche pleine largeur.
- Desktop (plus de 1024px) : grille à 2 colonnes de cartes horizontales, navigation complète.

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
