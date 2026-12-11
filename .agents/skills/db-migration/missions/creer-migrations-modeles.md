# Mission : creer-migrations-modeles

## But

Créer les migrations versionnées, les modèles Eloquent, les Enums et les relations du Blog des Lauréats.

## Garde-fou — à vérifier en premier

1. Lire le schéma validé (`docs/architecture/architecture-initiale.md`) avant de créer une migration.
2. Ne jamais modifier la base directement sans migration.

## Entrées

- Schéma validé : tables Article et User, avec leurs attributs confirmés.
- Stack : Laravel 13, PHP 8.5, MySQL 8.0, PHPUnit 12.
- Dossier de tests : `src/tests/` (Unit et Feature), avec `RefreshDatabase`.

## Étapes

1. Créer une migration par table, avec les colonnes confirmées : Article (titre obligatoire, contenu obligatoire, image, statut de modération), User (nom, email, mot de passe, rôle).
2. Créer les modèles Eloquent avec leurs relations : un User rédige plusieurs Articles, un Article appartient à un User.
3. Créer les Enums confirmés : statut de l'article (en attente, validé, refusé), rôle de l'utilisateur.
4. Lancer `php artisan migrate` et vérifier que les tables sont créées dans MySQL 8.0.
5. Écrire un test qui vérifie que chaque migration passe et que chaque modèle se crée.

## Vérification

- Chaque migration passe sur une base vide.
- Aucune colonne inventée : chaque colonne est tracée vers une US ou marquée [À CONFIRMER].
- Les tests avec `RefreshDatabase` passent.
