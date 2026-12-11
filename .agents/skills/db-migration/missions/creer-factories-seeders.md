# Mission : creer-factories-seeders

## But

Créer les factories et les seeders du Blog des Lauréats, avec des données de test réalistes.

## Garde-fou — à vérifier en premier

1. Les données de démonstration sont des exemples, jamais des articles publiés réels. Les étiqueter comme exemples.
2. Ne pas utiliser de noms, d'âges ou de citations inventés présentés comme des personnes réelles.

## Entrées

- Modèles : Article, User (voir mission `creer-migrations-modeles.md`).
- Besoins de démonstration : articles d'exemple sur les thèmes des interviews (tests techniques, Laravel, organisation), auteurs d'exemple avec prénoms issus des interviews et mention « Exemple — Lauréat ».

## Étapes

1. Créer une factory par modèle : Article (titre, contenu, image, statut), User (nom, email, rôle).
2. Créer les seeders : un seeder de démonstration avec quelques articles d'exemple et des utilisateurs d'exemple.
3. Vérifier que `php artisan migrate:fresh --seed` fonctionne et remplit la base de démonstration.
4. Vérifier que l'application affiche les articles de démonstration comme des exemples, avec un état vide clair s'il n'y a aucun article.
5. Documenter les seeders dans le README du dossier `src/database/`.

## Vérification

- `php artisan migrate:fresh --seed` passe sans erreur.
- Aucune donnée de démonstration n'est présentée comme un article publié réel.
- Les tests avec `RefreshDatabase` passent.
