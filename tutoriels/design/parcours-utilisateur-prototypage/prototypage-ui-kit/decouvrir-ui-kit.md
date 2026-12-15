# Découvrir l'UI Kit — Blog des Lauréats

**Projet technique :** Blog des Lauréats

Un **UI Kit** est une boîte à outils visuelle : il regroupe les couleurs, les tailles de texte et les composants réutilisables d'un site. Servir du même kit à chaque écran évite d'avoir un bouton différent sur chaque page.

Le projet utilise **Tailwind CSS** pour les classes de style et s'inspire des composants **Preline UI** (Navbar, Hero, Card, Footer). Les interactions de la maquette sont gérées par Alpine.js.

## 1. Les couleurs

La palette est chaleureuse, avec un fond « papier » et deux couleurs d'accent : teal pour la structure, orange pour l'action.

| Rôle | Classes Tailwind CSS | Code | Usage |
|---|---|---|---|
| Fond de page | `bg-[#FAF7F2]`, `dark:bg-stone-900` | #FAF7F2 | Fond papier clair, stone-900 en mode sombre |
| Couleur primaire | `bg-teal-700`, `text-teal-700`, `border-teal-700` | #0F766E | Logo, titres actifs, marques d'auteur, accents |
| Couleur d'action | `bg-orange-600`, `hover:bg-orange-700` | #EA580C | Boutons d'appel à l'action |
| Catégorie Carrière | `bg-orange-600`, `text-orange-700` | orange | Bloc et libellé de catégorie |
| Catégorie Laravel | `bg-teal-700`, `text-teal-700` | teal | Bloc et libellé de catégorie |
| Catégorie Organisation | `bg-rose-600`, `text-rose-700` | rose | Bloc et libellé de catégorie |
| Catégorie Insertion | `bg-lime-700`, `text-lime-700` | lime | Bloc et libellé de catégorie |
| Fond des cartes | `bg-white`, `dark:bg-stone-800` | #ffffff | Cartes, champs, modale |
| Bordures | `border-stone-200`, `dark:border-stone-700` | #e7e5e4 | Contours discrets |
| Titres | `text-stone-900`, `dark:text-white` | #1c1917 | Titres serif |
| Textes secondaires | `text-stone-600`, `dark:text-stone-300` | #57534e | Paragraphes, descriptions |
| Métadonnées | `text-stone-400` | #a8a29e | Dates, niveaux, détails |
| Indicateur de focus | `focus:ring-2 focus:ring-teal-600` | teal | Anneau visible au clavier |

> **Règle du projet :** pas d'indigo et pas de pied de page sombre. Le pied de page reste clair avec une bordure supérieure `border-t-4 border-teal-700`.

## 2. Les tailles de texte

Les titres utilisent une police **serif** (`font-serif`) et le corps une police **sans-serif** (`font-sans`).

| Rôle | Classes Tailwind CSS | Taille |
|---|---|---|
| Titre principal (Hero) | `font-serif text-4xl sm:text-5xl font-bold leading-tight` | 36 → 48 px |
| Titre de section | `font-serif text-2xl font-bold` | 24 px |
| Titre de carte | `font-serif text-lg font-bold leading-snug` | 18 px |
| Corps de texte | `text-base` | 16 px |
| Navigation, boutons, champs | `text-sm font-medium` | 14 px |
| Libellés, catégories, métadonnées | `text-xs font-semibold uppercase tracking-wide` | 12 px |

## 3. Rayons et ombres

- `rounded-none` : logo, blocs de couleur des cartes, marques d'auteur carrées et bouton « Espace Lauréat ».
- `rounded-md` (6 px) : boutons, champs de formulaire, cartes, modale et encadrés.
- `shadow-sm` au repos sur les cartes, `hover:shadow-md transition` au survol.
- Aucun grand arrondi, aucun avatar circulaire.

## 4. Les quatre composants principaux

### 4.1 Header — barre de navigation

**Rôle :** identifier le site, permettre de naviguer (Accueil, Articles, À propos), basculer le mode sombre et accéder à l'Espace Lauréat.

**Classes de base :** `header sticky top-0 z-40 bg-[#FAF7F2]/95 backdrop-blur-md border-b border-stone-200`, avec un conteneur `max-w-7xl mx-auto px-4 sm:px-6 lg:px-8` et une barre `flex items-center justify-between h-16`.

- **Sur grand écran :** logo carré `w-10 h-10 rounded-none bg-teal-700`, liens de navigation visibles (`hidden md:flex ... text-sm font-medium`), bouton mode sombre bordé `border-stone-300 rounded-md` et lien « Espace Lauréat » `bg-orange-600 text-white rounded-none`.
- **Sur mobile :** les liens sont masqués et remplacés par un bouton hamburger `md:hidden`. Le menu s'ouvre sous la barre avec `x-show="mobileMenuOpen"`, une liste verticale `space-y-3` dont les liens occupent toute la largeur (`block px-3 py-2 text-base`) et un bouton « Espace Lauréat » pleine largeur. La recherche reste **hors** de la barre, dans la zone des filtres.

### 4.2 Hero — zone d'accueil

**Rôle :** expliquer immédiatement la vocation du blog et proposer l'action principale « Explorer les articles ».

**Classes de base :** `section border-b border-stone-200`, grille `grid grid-cols-1 lg:grid-cols-2 gap-10 py-12 lg:py-16`, sur-titre `text-xs uppercase tracking-widest text-teal-700`, titre `font-serif text-4xl sm:text-5xl font-bold`, paragraphe `text-base text-stone-600`.

- **Sur grand écran :** deux colonnes — texte à gauche (`text-left`), carte « Comment ça marche » à droite (`border border-stone-300 bg-white rounded-md p-6`) avec trois étapes numérotées. Le bouton orange utilise `px-6 py-3 bg-orange-600 text-white text-sm font-semibold rounded-md`.
- **Sur mobile :** une seule colonne (`grid-cols-1`), le texte puis la carte s'empilent, l'espacement passe à `py-12`. Le titre reste en `text-4xl`. Les deux actions se placent l'une sous l'autre avec `flex flex-wrap gap-6`. Aucun compteur d'articles ou de lauréats n'est affiché : les chiffres de la note de cadrage sont présentés comme des objectifs, pas comme des résultats.

### 4.3 Carte d'article

**Rôle :** donner un résumé clair et mener à la lecture du détail dans une modale.

**Classes de base :** `article flex flex-col sm:flex-row bg-white border border-stone-200 rounded-md overflow-hidden shadow-sm hover:shadow-md transition cursor-pointer`, avec une grille `grid grid-cols-1 lg:grid-cols-2 gap-6`.

- **Sur grand écran :** bloc de couleur à gauche (`sm:w-32 lg:w-40`) portant un grand numéro serif `text-3xl` et le libellé de catégorie ; contenu à droite (`p-5`) avec les libellés en `text-xs uppercase`, le titre `font-serif text-lg font-bold`, l'extrait `text-sm text-stone-600` et un pied d'auteur avec une marque carrée `w-9 h-9 rounded-none bg-teal-700` et une flèche orange.
- **Sur mobile :** le bloc de couleur devient un bandeau pleine largeur (`w-full`, `flex-row`) avec le numéro et la catégorie côte à côte ; le contenu passe dessous et la grille reste à une colonne. Si aucun article ne correspond aux filtres, l'état vide affiche « Aucun article trouvé » et le bouton « Réinitialiser les filtres » (`bg-orange-600 rounded-md`).

### 4.4 Footer — pied de page

**Rôle :** donner accès à la démarche, aux thématiques et au cadre institutionnel de la communauté.

**Classes de base :** `footer bg-stone-100 dark:bg-stone-800 text-stone-600 py-12 border-t-4 border-teal-700 text-xs`, avec une grille `grid grid-cols-1 md:grid-cols-3 gap-8`.

- **Sur grand écran :** trois colonnes dans cet ordre — démarche, thématiques, cadre institutionnel et encadrement — séparées du contenu par `border-b border-stone-200`.
- **Sur mobile :** `grid-cols-1`, les trois colonnes s'empilent verticalement. Le fond clair et la bordure teal sont conservés : le pied de page n'est jamais sombre.

## 5. Résumé des breakpoints

| Écran | Largeur | Organisation |
|---|---|---|
| Mobile | moins de 640 px | Grille 1 colonne, cartes en bandeau, menu hamburger |
| Tablette | 640 à 1024 px | Cartes horizontales, barre de recherche pleine largeur |
| Desktop | plus de 1024 px | Grille 2 colonnes, navigation complète |

## 6. À retenir

- On choisit d'abord une **palette** et une **échelle de texte**, puis on les applique partout.
- Une classe Tailwind suffit souvent : `bg-teal-700`, `text-sm`, `rounded-md`, `shadow-sm`.
- Les variantes responsive (`sm:`, `md:`, `lg:`) décrivent le comportement sur grand écran ; la classe de base décrit le mobile.
- Les quatre composants d'accueil sont le **Header**, le **Hero**, la **Carte** et le **Footer** ; chacun doit être prévu sur mobile et sur grand écran.
- L'accessibilité fait partie du kit : contraste suffisant, anneau de focus `focus:ring-teal-600` et `aria-label` sur les boutons à icône.

## Glossaire

- **UI Kit :** boîte à outils visuelle qui regroupe les couleurs, textes, boutons et composants d'un site.
- **Tailwind CSS :** bibliothèque CSS qui utilise de courtes classes prêtes à l'emploi.
- **Preline UI :** collection de composants HTML prêts à l'emploi basés sur Tailwind CSS.
- **Responsive :** capacité d'une page à s'adapter proprement sur mobile, tablette et ordinateur.
- **Variante :** préfixe comme `sm:` ou `lg:` qui applique une classe seulement à partir d'une certaine largeur.

## Sources du projet

- [UI Kit & Design System](../../../../docs/conception/ui-kit.md)
- [Maquette interactive](../../../../docs/conception/maquettes/index.html)
- [Spécification de la maquette](../../../../docs/conception/maquettes-sprint-1.md)
- [Stack technique](../../../../docs/cadrage/stack-technique.md)
- [User Flow — page d'accueil](../../../../docs/conception/user-flow.md)
