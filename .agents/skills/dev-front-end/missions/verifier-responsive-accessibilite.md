# Mission : verifier-responsive-accessibilite

## But

Vérifier le responsive, le mode sombre et l'absence d'erreur console sur toutes les pages du Blog des Lauréats.

## Garde-fou — à vérifier en premier

1. Utiliser le protocole de 5 tests de la maquette (`docs/conception/maquettes-sprint-1.md`) comme base de vérification.
2. Ne jamais déclarer une page validée sans l'avoir ouverte dans le navigateur.

## Entrées

- Pages à vérifier : accueil, lecture d'un article, publication, modération.
- Breakpoints : mobile sous 640 px (1 colonne), tablette 640 à 1024 px (2 colonnes), desktop au-dessus de 1024 px (3 colonnes).
- Menu hamburger sous 768 px, mode sombre (US-16).

## Étapes

1. Ouvrir chaque page dans le navigateur et vérifier l'affichage immédiat, sans erreur console.
2. Tester les filtres par catégorie et niveau, puis la recherche avec « test technique » et « Laravel » : la grille se met à jour sans rechargement.
3. Tester la modale de lecture : ouverture au clic sur une carte, fermeture par le bouton et par le clic à l'extérieur.
4. Réduire la fenêtre à 375 px : vérifier le passage en 1 colonne et l'ouverture du menu hamburger.
5. Tester le mode sombre : vérifier la lisibilité de toutes les pages en mode sombre.
6. Noter chaque résultat réellement observé, avec la largeur d'écran testée. Ne rien affirmer sans l'avoir vu.

## Vérification

- Les 5 tests du protocole passent sur les pages réelles, pas seulement sur la maquette.
- Aucune erreur console sur mobile, tablette et desktop.
- Les résultats notés sont des observations réelles.
