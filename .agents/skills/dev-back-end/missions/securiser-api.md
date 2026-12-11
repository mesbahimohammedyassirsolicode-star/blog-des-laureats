# Mission : securiser-api

## But

Sécuriser les routes et l'API `/api/v1/*` du Blog des Lauréats avec Policies, Gates, RBAC et Sanctum.

## Garde-fou — à vérifier en premier

1. [À CONFIRMER avec l'encadrant] : le dépôt enseignant impose un RBAC 100 % Laravel natif, sans package externe. La stack de Yaasir prévoit Spatie RBAC. Garder Spatie jusqu'à décision explicite, ne jamais basculer en silence.
2. Chaque règle d'accès doit être vérifiée par un test. Une règle non testée est une règle non validée.

## Entrées

- Rôles : Visiteur, Lauréat, Administrateur (US-13).
- Règles d'accès : US-10 (auteur seul), US-12 (modération), US-13 (gestion des utilisateurs).
- Stack : Laravel 13, Spatie RBAC, Sanctum, PHPUnit 12.

## Étapes

1. Créer les Policies : ArticlePolicy (voir, créer, modifier, supprimer, modérer), avec la règle « auteur seul » pour US-10.
2. Créer les Gates pour les actions d'administration (US-12, US-13).
3. Configurer les rôles Spatie : Visiteur, Lauréat, Administrateur, avec leurs permissions.
4. Exposer l'API `/api/v1/*` avec Sanctum : création et révocation de Personal Access Tokens, réponses JSON via API Resources.
5. Écrire un test par règle d'accès : un visiteur ne voit pas un article non validé, un lauréat ne modifie pas l'article d'un autre, un non-admin ne modère pas.
6. Lancer `php artisan test` : tous les tests d'accès doivent passer.

## Vérification

- Chaque règle d'accès a un test, et il passe.
- Aucun accès non autorisé n'est possible sur les routes testées.
- Le point Spatie contre RBAC natif reste marqué [À CONFIRMER avec l'encadrant].
