# Mission : initialiser-depot-existant

## But

Vérifier le dépôt existant du Blog des Lauréats ou initialiser un nouveau dépôt, avec `.gitignore` et arborescence standard.

## Garde-fou — à vérifier en premier

1. Le dépôt de référence existe déjà : `mesbahimohammedyassirsolicode-star/blog-des-laureats`, branche Sprint 0 `sprint-0n1`. Ne pas créer un second dépôt sans l'accord explicite de Yaasir.
2. Ne jamais exécuter `git commit` ou `git push` sans l'approbation explicite de Yaasir (règle 02).

## Entrées

- Dépôt : `mesbahimohammedyassirsolicode-star/blog-des-laureats`.
- Branche Sprint 0 : `sprint-0n1`.
- Stack : Laravel 13, PHP 8.5, MySQL 8.0, Tailwind v4, Preline UI, Alpine.js, Spatie RBAC, Sanctum, PHPUnit 12.

## Étapes

1. Vérifier que le dépôt local pointe vers le dépôt distant de Yaasir et que la branche active est `sprint-0n1`.
2. Vérifier la présence du `.gitignore` de référence : Laravel, Composer (`vendor/`), NPM (`node_modules/`), fichiers d'environnement (`.env`), IDE (`.vscode/`, `.idea/`), fichiers de build.
3. Vérifier l'arborescence standard : `docs/`, `sprints/`, `scrum/`, `src/`, `.agents/`. Créer les dossiers manquants, sans supprimer de dossier existant sans accord.
4. Vérifier que `src/` contient l'application Laravel 13 (ou sera créée par la skill `sprint1-laravel` après le GO).
5. Lister les écarts trouvés et les proposer à Yaasir avant toute correction.

## Si le dépôt n'existe pas encore

- Créer le dépôt Git local, ajouter le distant de Yaasir, créer la branche de travail.
- Installer le `.gitignore` et l'arborescence standard.
- Ne pas pousser : montrer d'abord, attendre l'accord de Yaasir.
