# Mission : auditer-branche

## But

Vérifier les branches et la présence des 13 livrables du Sprint 0 sur `sprint-0n1`.

## Entrées

- Dépôt : `mesbahimohammedyassirsolicode-star/blog-des-laureats`.
- Branche prioritaire : `sprint-0n1` (avec un zéro). Vérifier aussi `main` et `sprint1` pour situer l'état.

## Étapes

1. Lister les branches du dépôt et relever le dernier commit de `main`, `sprint1` et `sprint-0n1` (hash, date, message).
2. Pour chacun des 13 livrables, vérifier son existence sur `sprint-0n1` et relever sa taille et son nombre de lignes :
   - `docs/analyse/empathie.md`
   - `docs/analyse/personas.md`
   - `docs/produit/vision-produit.md`
   - `scrum/product-backlog.md`
   - `docs/conception/ui-kit.md`
   - `docs/conception/user-flow.md`
   - `docs/conception/maquettes-sprint-1.md`
   - `docs/conception/maquettes/index.html`
   - `sprints/sprint-0.md`
   - `sprints/pv-review-0.md`
   - `sprints/retrospective-0.md`
   - `docs/README.md`
   - `rapport/chapitres/05-validation-et-cloture-sprint0.md`
3. Vérifier les documents de cadrage déjà présents : `docs/cadrage/note-cadrage.md`, `docs/cadrage/stack-technique.md`.
4. Vérifier l'absence de `src/` (socle Laravel) sur la branche. S'il n'existe pas, le Hello World est non livré. Marquer [À VÉRIFIER].
5. Classer chaque livrable : présent, absent, ou présent mais incomplet.

## Si une branche n'existe pas

- Le dire et auditer les branches qui existent, sans inventer son contenu.
- Une branche absente est un résultat d'audit, pas une erreur à masquer.
