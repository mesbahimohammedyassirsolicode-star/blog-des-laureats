# Mission : rapporter-ecarts

## But

Comparer les affirmations du rapport avec les fichiers réels, puis rédiger le rapport d'audit final.

## Entrées

- Résultat de la mission `auditer-branche.md`.
- Rapport du dépôt : `rapport/chapitres/05-validation-et-cloture-sprint0.md`, chapitres 03 et 04.

## Étapes

1. Lire `rapport/chapitres/05-validation-et-cloture-sprint0.md` et les chapitres 03 et 04.
2. Comparer chaque affirmation (nombre d'entretiens, nombre de stories et de points, tests utilisateurs, décision GO) avec les fichiers qui existent réellement. Noter chaque affirmation sans fichier correspondant.
3. Vérifier que `sprints/pv-review-0.md` contient bien un statut de brouillon et aucune décision GO. Si une décision GO y figure sans Review 0 tenue, le signaler comme une affirmation non prouvée.
4. Vérifier l'absence des chaînes du dépôt enseignant dans les faits : Youssef, Sara, Karim, « 10 entretiens », « 30+ lauréats ».
5. Rédiger le rapport final, en français, en liste (pas de tableau Markdown) :
   - État par branche (dernier commit, date).
   - Présence des 13 livrables (présent, absent, incomplet).
   - Écarts entre le rapport et la réalité.
   - Conclusion : Sprint 0 fini ou non, et ce qu'il manque exactement.

## Vérification

- Les compteurs sont exacts : 8 interviews, 16 US, 63 pts (Must 40, Should 15, Could 8).
- Aucun GO n'est affirmé sans une Review 0 tenue avec le PO Fouad.
- Le rapport donne les nombres, pas des impressions. Exemple : « 11 livrables sur 13 présents, 2 manquants ».
- Si un fichier est absent, proposer la skill `sprint0-build` pour le construire.
