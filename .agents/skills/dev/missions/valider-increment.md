# Mission : valider-increment

## But

Valider un incrément Laravel 13 avec les commandes réelles, et ne le déclarer terminé que si tout passe.

## Garde-fou — à vérifier en premier

1. Ne jamais déclarer un test passé sans l'avoir lancé. Un `php artisan test` non lancé est un test non passé.
2. Ne jamais valider un incrément avec des tests en échec.

## Entrées

- Incrément implémenté (voir mission `orchestrer-increment-tdd.md`).
- Commandes de validation : `php artisan migrate:fresh --seed`, `php artisan test`, `npm run build`.

## Étapes

1. Lancer `php artisan migrate:fresh --seed` : la base de démonstration doit se recréer sans erreur.
2. Lancer `php artisan test` : tous les tests doivent passer. Noter la sortie réelle (nombre de tests, nombre d'assertions).
3. Lancer `npm run build` : le build frontend doit passer sans erreur.
4. Vérifier la story dans le navigateur : la fonctionnalité demandée fonctionne, avec les critères d'acceptation vérifiés un par un.
5. Mettre à jour la feuille du sprint (`sprints/sprint-N.md`) avec le statut réel de la story.
6. Si un test échoue : corriger le code, pas le test, sauf si le test est faux. Dans ce cas, expliquer pourquoi avant de le modifier.

## Vérification

- Les trois commandes passent réellement, avec leur sortie notée.
- Chaque critère d'acceptation de la story est vérifié.
- Aucune story n'est déclarée terminée avec un test en échec.
