# Mission : socle-hello-world

## But

Créer le socle Hello World Laravel 13 connecté à MySQL, avec des tests qui passent réellement.

## Garde-fou — à vérifier en premier

1. Lire `sprints/pv-review-0.md`. S'il ne contient pas de décision GO prononcée lors d'une Review 0 tenue avec le PO Fouad : S'ARRÊTER et demander à Yaasir de tenir la Review 0 (voir skill `review0`). Ne pas démarrer cette mission.
2. Vérifier que US-05 n'est pas dans le périmètre : son sens (« filter by age ») doit être confirmé avec Yasmine avant tout développement.

## Entrées

- Stack : Laravel 13, PHP 8.5, MySQL 8.0, Tailwind v4, Preline UI, Alpine.js, Spatie RBAC, Sanctum, PHPUnit 12.
- [À CONFIRMER avec l'encadrant] : le dépôt enseignant impose un RBAC 100 % Laravel natif, sans package externe. La stack de Yaasir prévoit Spatie RBAC. Garder Spatie jusqu'à décision explicite.

## Étapes

1. Créer l'application Laravel 13 dans `src/` (ou selon la structure décidée avec le PO), PHP 8.5, base MySQL 8.0 connectée.
2. Page Hello World : route racine qui affiche la page, avec le layout Tailwind v4 + Preline + Alpine.js.
3. Écrire un test fonctionnel PHPUnit qui vérifie que la route racine répond 200 et affiche Hello World.
4. Lancer `php artisan test` et `npm run build`. Les deux doivent passer réellement.
5. Ne déclarer le socle livré que si les tests passent. Noter la sortie réelle des commandes, pas une promesse.
6. Mettre à jour `sprints/sprint-0.md` pour retirer le marqueur [À VÉRIFIER] du socle, uniquement après le passage réel des tests.
7. Mettre à jour `.agents/resources/organisation-livrables.md` avec le socle livré.

## Si un test échoue

- Corriger le code, pas le test, sauf si le test est faux. Dans ce cas, expliquer pourquoi avant de le modifier.
- Ne jamais valider le socle avec des tests en échec.
- Si MySQL n'est pas disponible ou si la version de PHP n'est pas 8.5, s'arrêter et le signaler à Yaasir au lieu de contourner la stack.
