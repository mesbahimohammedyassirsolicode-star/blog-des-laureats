# User Flow : Page d'Accueil du Blog des Lauréats

## 1. Objectifs et acteurs du flux
- Acteurs : les trois personas des [Fiches Personas](../analyse/personas.md).
  - Visiteur — Apprenant lecteur : cherche un article utile et veut le lire sans effort.
  - Lauréat — Auteur : veut accéder à son espace pour rédiger ou consulter ses articles.
  - Administrateur — Modérateur : veut accéder à l'espace de modération.
- Objectifs du parcours :
  - Découvrir immédiatement la vocation du blog dès l'atterrissage sur la Hero Section.
  - Filtrer les articles par catégorie et par niveau, sans rechargement de page.
  - Rechercher un article par titre ou mot-clé.
  - Lire un résumé d'article et ouvrir son contenu complet dans une modale.
  - Identifier l'auteur lauréat et voir son profil.

## 2. Modélisation du parcours

Le flux de la page d'accueil s'articule en 5 étapes :

```mermaid
flowchart TD
    A["1. Atterrissage sur la Page d'Accueil"] --> B["2. Hero Section et proposition de valeur"]
    B --> C["3. Filtres par categorie et par niveau, et recherche"]
    C --> D{"Action Utilisateur"}
    D -- "Clic Categorie ou Niveau" --> E["Actualisation reactive de la Grille (Alpine.js)"]
    D -- "Recherche texte" --> F["Filtrage des cartes par mot-cle"]
    D -- "Clic Espace Laureat" --> G["Acces a l'espace de connexion (hors maquette)"]
    E --> H{"Resultat du Filtrage"}
    F --> H
    H -- "Articles trouves" --> I["Affichage des Cartes d'Articles"]
    H -- "Aucun article" --> J["Affichage de l'Etat Vide"]
    I --> K{"Choix de Lecture"}
    K -- "Clic Carte" --> L["Ouverture Modale de Lecture Rapide"]
    K -- "Clic Auteur" --> M["Fiche Laureat (hors maquette en Sprint 0)"]
    J --> N["Clic Reinitialiser les filtres"] --> C
```

## 3. Description étape par étape
- Étape 1, atterrissage et navigation : URL racine du site, logo « Blog des Lauréats », liens Accueil et Articles, champ de recherche, bouton « Espace Lauréat », bouton mode sombre.
- Étape 1, mobile : les liens sont regroupés dans un menu tiroir ouvert par le bouton hamburger (Alpine.js).
- Étape 2, Hero Section : titre clair sur la vocation du blog et sous-titre court, sans chiffres inventés.
- Étape 2, boutons d'action : « Explorer les articles » fait défiler vers la grille, « Découvrir la démarche » fait défiler vers la présentation.
- Étape 3, filtres : barre de badges cliquables — Tous (par défaut), Carrière & Tests techniques, Laravel & Développement, Organisation & Méthodologie, Insertion & Parcours.
- Étape 3, niveaux : seconde ligne de filtres — Tous les niveaux, Débutant, Intermédiaire, Avancé.
- Étape 3, réaction système : le clic met à jour l'état réactif Alpine.js et masque instantanément les cartes qui ne correspondent pas, sans rechargement.
- Étape 4, cartes d'articles : chaque carte présente un bloc visuel coloré, un badge catégorie, un badge niveau, un titre, un extrait court et le nom de l'auteur avec la date.
- Étape 4, actions possibles : clic sur la carte pour ouvrir la modale de lecture rapide ; clic sur l'auteur pour la fiche lauréat (hors maquette en Sprint 0, US-08).
- Étape 5, pagination : en Sprint 0, la maquette affiche 6 articles d'exemple sans pagination réelle ; la pagination sera traitée avec la liste réelle des articles.

## 4. Gestion des états limites
- État vide : si aucun article ne correspond aux filtres, la grille affiche le message « Aucun article trouvé » et un bouton « Réinitialiser les filtres ».
- État écran étroit (mobile) : grille à 1 colonne, filtres défilables horizontalement, menu replié dans un tiroir mobile.
- État tablette : grille à 2 colonnes.
- État desktop : grille à 3 colonnes.
- État d'erreur : si une ressource est indisponible, la maquette propose un retour à l'accueil.
- Mode sombre : bascule claire / sombre disponible dans la barre de navigation (US-16, Could) ; elle change les couleurs de fond et de texte de toute la page.

## Documents associés
- [Maquette interactive](./maquettes/index.html)
- [Spécification de la maquette](./maquettes-sprint-1.md)
- [UI Kit](./ui-kit.md)
- [Product Backlog](../../scrum/product-backlog.md)
