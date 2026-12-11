# Mission : orchestrer-increment-tdd

## But

Exécuter un incrément Laravel 13 complet sous TDD, en déléguant dans l'ordre aux skills spécialisées.

## Garde-fou — à vérifier en premier

1. Lire `sprints/pv-review-0.md` : sans GO consigné après une vraie Review 0 avec le PO Fouad, ne pas démarrer le Sprint 1.
2. Lire la feuille du sprint (`sprints/sprint-N.md`) et les critères d'acceptation de la story à implémenter.
3. US-05 n'est pas développée tant que Yasmine n'a pas confirmé son sens.

## Entrées

- Story à implémenter, avec ses critères d'acceptation (Given / When / Then).
- Skills déléguées : `db-migration`, `dev-back-end`, `dev-front-end`.
- Stack : Laravel 13, PHP 8.5 isolé par session, MySQL 8.0, Tailwind v4, Preline UI, Alpine.js, Spatie RBAC, Sanctum, PHPUnit 12.

## Étapes

1. Déléguer à `db-migration` : migrations, modèles, Enums, factories, seeders de la story.
2. Déléguer à `dev-back-end` en mode Red : écrire le test fonctionnel PHPUnit de la story avant le code. Le test doit échouer.
3. Déléguer à `dev-back-end` et `dev-front-end` en mode Green : implémenter le code minimal qui fait passer le test.
4. Refactoriser sans régression : simplifier le code, sans changer son comportement.
5. Vérifier la story une par une, jamais plusieurs stories à la fois.
6. Passer à la mission `valider-increment.md` avant de déclarer l'incrément terminé.

## Vérification

- Le test a été écrit avant le code (Red), puis il passe (Green).
- Une seule story est traitée à la fois.
