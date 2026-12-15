# User Flow : Page d'Accueil du Blog des Lauréats

## 1. Objectifs et acteurs du flux
- **Youssef — Apprenant :** cherche des retours d'expérience pour préparer son premier stage et son entretien technique.
- **Sara — Lauréate en poste :** veut partager son parcours sans perdre de temps à gérer un blog personnel.
- **Visiteur :** veut découvrir les articles publiés, les parcourir et lire un contenu pertinent.
- Objectifs du parcours :
  - Découvrir immédiatement la vocation du blog dès l'atterrissage sur la Hero Section.
  - Filtrer les articles par catégorie et par niveau, sans rechargement de page.
  - Rechercher un article par titre ou mot-clé.
  - Lire un résumé d'article et ouvrir son contenu complet dans une modale.
  - Identifier l'auteur lauréat et voir son profil.
  - Permettre à Sara d'accéder à l'espace de connexion depuis la page d'accueil.

## 2. Modélisation du parcours

Le parcours principal sert Youssef et le visiteur. Sara peut quitter ce parcours depuis la barre de navigation pour accéder à la connexion.

```mermaid
flowchart TD
    A["Arrivée sur l'accueil (/)"] --> B["Navbar et Hero Section"]
    B --> C{"Action depuis l'accueil"}
    C -->|Explorer les articles| D["Zone de recherche et de filtres"]
    C -->|Espace Lauréat — Sara| E["Accès à /login"]
    D --> F["Rechercher un mot-clé ou choisir catégorie et niveau"]
    F --> G["Actualisation des résultats sans rechargement"]
    G --> H{"Articles correspondants ?"}
    H -->|Oui| I["Cartes d'articles"]
    H -->|Non| J["État vide : aucun article trouvé"]
    J --> K["Réinitialiser les filtres"]
    K --> F
    I --> L{"Action sur l'article"}
    L -->|Lire l'article| M["Modale de lecture rapide"]
    L -->|Voir l'auteur| N["Fiche lauréat"]
```

## 3. Description des étapes et des acteurs
- **Arrivée / Navbar :** Youssef ou un visiteur ouvre `/`. Le header présente le blog, la navigation et la recherche ; le bouton « Espace Lauréat » mène Sara vers `/login`.
- **Hero Section :** présente la vocation du blog et propose « Explorer les articles », qui amène à la zone de lecture. Aucun chiffre non vérifié n'est affiché.
- **Recherche et filtres :** la personne saisit un mot-clé ou filtre par catégorie et niveau. Les filtres peuvent être combinés ; la grille se met à jour sans rechargement.
- **Cartes :** chaque carte d'exemple présente une catégorie, un niveau, un titre, un court extrait et un auteur. Cliquer sur la carte ouvre la modale de lecture rapide ; cliquer sur l'auteur conduit à sa fiche.
- **Connexion de Sara :** le lien « Espace Lauréat » ouvre le parcours de connexion à `/login`. La rédaction après connexion est hors du présent parcours d'accueil.
- **Pagination :** la maquette montre six articles d'exemple et ne comporte pas de pagination réelle. La pagination sera définie avec la liste réelle des articles.

## 4. Gestion des états limites
- État vide : si aucun article ne correspond aux filtres, la grille affiche le message « Aucun article trouvé » et un bouton « Réinitialiser les filtres ».
- État écran étroit (mobile) : grille à 1 colonne, filtres défilables horizontalement, menu replié dans un tiroir mobile.
- État tablette : grille à 2 colonnes.
- État desktop : grille à 3 colonnes.
- État d'erreur : si une ressource est indisponible, la maquette propose un retour à l'accueil.
- Mode sombre : bascule claire / sombre disponible dans la barre de navigation (US-16, Could) ; elle change les couleurs de fond et de texte de toute la page.
- **À harmoniser :** la [spécification de la maquette](./maquettes-sprint-1.md) indique deux colonnes sur desktop, alors que le présent document en indique trois. Le nombre de colonnes doit être confirmé avant l'implémentation.

## Documents associés
- [Maquette interactive](./maquettes/index.html)
- [Spécification de la maquette](./maquettes-sprint-1.md)
- [UI Kit](./ui-kit.md)
- [Product Backlog](../../scrum/product-backlog.md)
