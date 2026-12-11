# Mission : tester-maquette

## But

Exécuter le protocole de 5 tests dans un navigateur, noter les résultats réels, corriger les échecs, puis refaire les 5 tests.

## Entrées

- Maquette construite dans la mission `construire-maquette.md`.
- Protocole : `docs/conception/maquettes-sprint-1.md` §4.

## Les 5 tests, dans l'ordre

1. Test 1, navigation et Hero : ouvrir la maquette dans un navigateur, constater l'affichage immédiat de la Hero Section et de la proposition de valeur.
2. Test 2, filtrage réactif : cliquer successivement sur « Carrière & Tests techniques », « Laravel & Développement » puis « Tous », puis sur un niveau. Vérifier que la grille se met à jour instantanément sans rechargement.
3. Test 3, recherche textuelle : taper « test technique » puis « Laravel » dans le champ de recherche. Vérifier le filtrage instantané des cartes correspondantes.
4. Test 4, modale : cliquer sur la première carte, vérifier l'ouverture, puis la fermeture par le bouton « Fermer » et par le clic à l'extérieur.
5. Test 5, responsive : réduire la largeur de la fenêtre à 375 px, vérifier le passage en 1 colonne et l'ouverture du menu hamburger.

## Étapes

1. Ouvrir la maquette dans un navigateur et exécuter les 5 tests, un par un.
2. Noter le résultat réel de chaque test (réussi, échoué, non testé) avec ce qui a été observé. Ne jamais écrire un résultat non observé.
3. Vérifier la checklist :
   - Tailwind et Alpine.js chargent. La page n'est pas du HTML brut sans style.
   - 6 cartes visibles au chargement, filtres et recherche mettent à jour la grille sans rechargement.
   - Modale : ouverture et deux modes de fermeture fonctionnent.
   - Mode sombre : bascule claire / sombre visible sur toute la page.
   - Largeur 375 px : 1 colonne, hamburger fonctionnel.
   - Aucune erreur console. Aucune image externe. Bandeau d'exemple visible.
4. Si un test échoue : noter l'échec exact (quel test, quel comportement observé, quel message console), corriger, puis refaire tout le protocole.
5. Montrer la maquette à Yaasir et attendre son retour avant de pousser.

## Si un test échoue

- Si la correction demande un choix de design, demander à Yaasir avant de changer la maquette.
- Ne jamais déclarer un test réussi sans l'avoir exécuté.
