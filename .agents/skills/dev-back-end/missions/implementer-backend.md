# Mission : implementer-backend

## But

Implémenter une route backend Laravel 13 : FormRequest, contrôleur mince et Service, en Test-First.

## Garde-fou — à vérifier en premier

1. Lire les critères d'acceptation de la story dans le backlog `scrum/product-backlog.md`.
2. Écrire le test fonctionnel avant le code. Le test doit échouer avant l'implémentation (Red).

## Entrées

- Story à implémenter, avec ses critères d'acceptation.
- Stack : Laravel 13, PHP 8.5, MySQL 8.0, PHPUnit 12.
- Dossier de tests : `src/tests/Feature/` avec `RefreshDatabase`.

## Étapes

1. Écrire le test fonctionnel PHPUnit de la route : statut attendu, contenu attendu, cas d'erreur (par exemple titre manquant pour US-09).
2. Créer le FormRequest avec les règles de validation (titre et contenu obligatoires pour US-09).
3. Créer le contrôleur mince : il reçoit la requête validée et appelle le Service.
4. Créer le Service : il contient la logique métier et les requêtes Eloquent.
5. Lancer `php artisan test` : le test doit passer.
6. Vérifier les règles métier de la story : US-09 (article soumis à modération), US-10 (auteur seul modifie son article), US-12 (visiteur ne voit jamais un article non validé), US-13 (admin seul gère les rôles).

## Vérification

- Un test fonctionnel par route créée, et il passe.
- Zéro logique métier dans le contrôleur.
- Chaque critère d'acceptation de la story est vérifié par un test.
