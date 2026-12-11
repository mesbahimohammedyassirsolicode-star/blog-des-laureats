# Mission : developper-sprint1

## But

Implémenter les 23 points du Sprint 1, en Test-First, après GO uniquement.

## Garde-fou

- Mission `socle-hello-world.md` terminée, avec `php artisan test` qui passe réellement.
- GO présent dans `sprints/pv-review-0.md` après une vraie Review 0 avec le PO Fouad. Sans GO : s'arrêter.

## Entrées

- Backlog : `scrum/product-backlog.md` (16 US, 63 pts. Sprint 1 proposé 23 pts).
- Règles d'équipe : architecture 2 couches, Test-First, `php artisan test` et `npm run build` avant validation, commits conventionnels (`feat:`, `docs:`, `test:`).

## Stories, dans l'ordre du backlog

1. US-01 (5 pts) — Consulter la liste des articles : page d'accueil avec image et description courte par article. État vide clair s'il n'y a aucun article publié. Critères Given / When / Then du backlog.
2. US-02 (5 pts) — Lire un article : page article avec titre, image, contenu structuré, nom de l'auteur. Langue simple, paragraphes courts.
3. US-09 (8 pts) — Rédiger et publier un article : titre et contenu obligatoires, article enregistré et soumis à modération. Message d'erreur clair si titre ou contenu manquant.
4. US-12 (5 pts) — Modérer les articles : l'admin valide (article visible) ou refuse (article invisible, auteur informé). Un visiteur ne voit jamais un article non validé.

## Étapes pour chaque story

1. Écrire le test fonctionnel Laravel pour la route (Test-First).
2. Implémenter : logique métier dans une classe Service, contrôleur court.
3. Respecter les exigences transversales : UI simple et minimaliste, descriptions courtes, langue simple, articles avec images.
4. Lancer `php artisan test` et `npm run build` avant validation.
5. Commit conventionnel par étape validée, après approbation de Yaasir (règle 02 : aucun commit autonome).

## Vérification

- Chaque story respecte ses critères Given / When / Then du backlog.
- US-05 non développé tant que Yasmine n'a pas confirmé son sens.
- Aucune donnée inventée : les articles affichés sont des articles réels de la base, pas des exemples déguisés.
- Ne jamais valider une story avec des tests en échec.
