# Mission : implementer-vues-blade

## But

Implémenter les vues Blade du Blog des Lauréats à partir de la maquette validée du Sprint 0.

## Garde-fou — à vérifier en premier

1. Lire la maquette `docs/conception/maquettes/index.html` et sa spécification `docs/conception/maquettes-sprint-1.md` avant de coder.
2. Les données affichées viennent de la base de données. Aucun article d'exemple ne doit être affiché comme un article publié réel.

## Entrées

- Maquette : 6 zones (navigation, hero, filtres, grille, modale, pied de page), filtres par catégorie et niveau, recherche, modale de lecture, mode sombre.
- Stack : Blade, Tailwind v4, Preline UI, Alpine.js.
- Données : articles réels de la base, avec état vide clair s'il n'y a aucun article.

## Étapes

1. Créer le layout Blade de base : navigation sticky, hero, pied de page, avec les tokens Tailwind et les composants Preline UI.
2. Créer la vue de la liste des articles (US-01) : grille responsive, carte avec image, titre, description courte, auteur et date.
3. Créer la vue de lecture d'un article (US-02) : titre, image, contenu structuré, nom de l'auteur, langue simple.
4. Implémenter les filtres par catégorie et niveau (US-03) et la recherche (US-06) en Alpine.js, sans rechargement, comme dans la maquette.
5. Implémenter la modale de lecture rapide et le mode sombre (US-16).
6. Lancer `npm run build` et vérifier chaque page dans le navigateur.

## Vérification

- Chaque vue correspond à la maquette validée.
- Aucun article d'exemple affiché comme réel.
- `npm run build` passe sans erreur.
