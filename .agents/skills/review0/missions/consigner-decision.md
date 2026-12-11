# Mission : consigner-decision

## But

Tenir la Review 0 et la rétrospective 0, puis consigner uniquement les résultats réels dans les deux documents.

## Étapes pendant la séance

1. Faire la démonstration de la maquette devant le PO et exécuter les 5 tests, un par un :
   - Test 1, navigation et Hero : affichage immédiat de la proposition de valeur.
   - Test 2, filtrage réactif par catégorie et par niveau, sans rechargement.
   - Test 3, recherche textuelle : « test technique » puis « Laravel ».
   - Test 4, modale de lecture rapide : ouverture et fermeture (bouton « Fermer » et clic à l'extérieur).
   - Test 5, responsive 375 px : grille 1 colonne et menu hamburger.
2. Noter pour chaque test : réussi ou échoué, ce qui a été observé, et les remarques du PO. Noter le nombre réel de testeurs, sans inventer de chiffre.
3. Passer en revue chaque critère de la Definition of Done et noter son statut réel :
   - Format UTF-8, moins de 150 lignes, pas de tableau ni de case à cocher, liens relatifs.
   - Maquette sans erreur console.
   - Socle Hello World [À VÉRIFIER tant que `php artisan test` n'a pas passé].
   - Backlog validé par le PO.
4. Demander au PO de prononcer la décision : GO ou No-GO, avec ses raisons. Noter la décision mot pour mot.
5. Tenir la rétrospective 0 : ce qui a bien fonctionné, ce qui a ralenti, ce qu'on a appris, opportunités d'amélioration, puis 3 actions maximum avec un responsable et un critère de mesure pour chacune.

## Étapes après la séance

6. Remplir `sprints/pv-review-0.md` UNIQUEMENT avec les résultats réels de la séance : date, participants, résultats des 5 tests, statut de chaque critère de la DoD, décision GO / No-GO prononcée.
7. Remplir `sprints/retrospective-0.md` UNIQUEMENT avec le bilan et les actions décidés pendant la séance.
8. Retirer le statut « BROUILLON » des deux documents seulement après les avoir complétés avec les résultats réels.
9. Si la décision est GO : le Sprint 1 peut démarrer (voir skill `sprint1-laravel`). Si la décision est No-GO : lister les corrections demandées par le PO et ne pas démarrer le Sprint 1.

## Vérification

- Chaque résultat du PV correspond à quelque chose qui s'est réellement passé pendant la séance.
- Le nombre de testeurs est le nombre réel, pas un chiffre inventé.
- La décision GO / No-GO est celle prononcée par le PO, pas une décision anticipée.
- Aucun critère de la DoD n'est marqué conforme sans vérification pendant la séance.
- Les deux documents respectent le format : français, UTF-8, moins de 150 lignes, pas de tableau, pas de case à cocher, liens relatifs.
