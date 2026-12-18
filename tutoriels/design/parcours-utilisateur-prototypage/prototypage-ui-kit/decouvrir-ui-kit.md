# Découvrir l'UI Kit — Gestion de restaurant

**Projet technique :** Gestion de restaurant

Un **UI Kit** est une boîte à outils visuelle : il regroupe les couleurs, les tailles de texte et les composants réutilisables d'un site. Servir du même kit à chaque écran évite d'avoir un bouton différent sur chaque page.

Le projet utilise **Tailwind CSS** pour les classes de style et s'inspire des composants **Preline UI** (Navbar, Hero, Card, Footer). Les interactions du prototype sont gérées par Alpine.js.

## 1. Les couleurs

La palette est chaleureuse, avec un fond « papier » et deux couleurs d'accent : teal pour la structure, orange pour l'action.

| Rôle | Classes Tailwind CSS | Code | Usage |
|---|---|---|---|
| Fond de page | `bg-[#FAF7F2]`, `dark:bg-stone-900` | #FAF7F2 | Fond papier clair, stone-900 en mode sombre |
| Couleur primaire | `bg-teal-700`, `text-teal-700`, `border-teal-700` | #0F766E | Logo, titres actifs, identifiants, accents |
| Couleur d'action | `bg-orange-600`, `hover:bg-orange-700` | #EA580C | Boutons d'appel à l'action |
| Statut en attente | `bg-orange-600`, `text-orange-700` | orange | Commande reçue ou stock à vérifier |
| Statut en préparation | `bg-teal-700`, `text-teal-700` | teal | Commande prise en charge |
| Statut prête | `bg-lime-700`, `text-lime-700` | lime | Plat prêt à servir |
| Statut annulé | `bg-rose-600`, `text-rose-700` | rose | Commande ou produit annulé |
| Fond des cartes | `bg-white`, `dark:bg-stone-800` | #ffffff | Cartes, champs, modale |
| Bordures | `border-stone-200`, `dark:border-stone-700` | #e7e5e4 | Contours discrets |
| Titres | `text-stone-900`, `dark:text-white` | #1c1917 | Titres serif |
| Textes secondaires | `text-stone-600`, `dark:text-stone-300` | #57534e | Paragraphes, descriptions |
| Métadonnées | `text-stone-400` | #a8a29e | Dates, statuts, détails |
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
| Libellés, statuts, métadonnées | `text-xs font-semibold uppercase tracking-wide` | 12 px |

## 3. Rayons et ombres

- `rounded-none` : logo, blocs de couleur des cartes, identifiants carrés et bouton « Compte gérant ».
- `rounded-md` (6 px) : boutons, champs de formulaire, cartes, modale et encadrés.
- `shadow-sm` au repos sur les cartes, `hover:shadow-md transition` au survol.
- Aucun grand arrondi, aucun avatar circulaire.

## 4. Les quatre composants principaux

### 4.1 Header — barre de navigation

**Rôle :** identifier l'application, permettre de naviguer (Tableau de bord, Commandes, Menu, Stocks), basculer le mode sombre et accéder au compte du gérant.

**Classes de base :** `header sticky top-0 z-40 bg-[#FAF7F2]/95 backdrop-blur-md border-b border-stone-200`, avec un conteneur `max-w-7xl mx-auto px-4 sm:px-6 lg:px-8` et une barre `flex items-center justify-between h-16`.

- **Sur grand écran :** logo carré `w-10 h-10 rounded-none bg-teal-700`, liens de navigation visibles (`hidden md:flex ... text-sm font-medium`), bouton mode sombre bordé `border-stone-300 rounded-md` et lien « Compte gérant » `bg-orange-600 text-white rounded-none`.
- **Sur mobile :** les liens sont masqués et remplacés par un bouton hamburger `md:hidden`. Le menu s'ouvre sous la barre avec `x-show="mobileMenuOpen"`, une liste verticale `space-y-3` dont les liens occupent toute la largeur (`block px-3 py-2 text-base`) et un bouton « Compte gérant » pleine largeur. La recherche reste **hors** de la barre, dans la zone des filtres.

### 4.2 Hero — zone d'accueil

**Rôle :** présenter immédiatement la finalité de l'application et proposer l'action principale « Nouvelle commande ».

**Classes de base :** `section border-b border-stone-200`, grille `grid grid-cols-1 lg:grid-cols-2 gap-10 py-12 lg:py-16`, sur-titre `text-xs uppercase tracking-widest text-teal-700`, titre `font-serif text-4xl sm:text-5xl font-bold`, paragraphe `text-base text-stone-600`.

- **Sur grand écran :** deux colonnes — texte à gauche (`text-left`), carte « Comment ça marche » à droite (`border border-stone-300 bg-white rounded-md p-6`) avec trois étapes numérotées : choisir une table, ajouter les plats, valider la commande. Le bouton orange utilise `px-6 py-3 bg-orange-600 text-white text-sm font-semibold rounded-md`.
- **Sur mobile :** une seule colonne (`grid-cols-1`), le texte puis la carte s'empilent, l'espacement passe à `py-12`. Le titre reste en `text-4xl`. Les deux actions se placent l'une sous l'autre avec `flex flex-wrap gap-6`. Aucun chiffre commercial non vérifié n'est affiché.

### 4.3 Carte de commande

**Rôle :** donner un aperçu clair d'une commande et permettre l'ouverture de ses détails dans une modale.

**Classes de base :** `order-card flex flex-col sm:flex-row bg-white border border-stone-200 rounded-md overflow-hidden shadow-sm hover:shadow-md transition cursor-pointer`, avec une grille `grid grid-cols-1 lg:grid-cols-2 gap-6`.

- **Sur grand écran :** bloc de couleur à gauche (`sm:w-32 lg:w-40`) portant un grand numéro serif `text-3xl` et le libellé du statut ; contenu à droite (`p-5`) avec les libellés en `text-xs uppercase`, le titre `font-serif text-lg font-bold`, le récapitulatif `text-sm text-stone-600` et un pied indiquant la table attribuée avec une flèche orange.
- **Sur mobile :** le bloc de couleur devient un bandeau pleine largeur (`w-full`, `flex-row`) avec le numéro et le statut côte à côte ; le contenu passe dessous et la grille reste à une colonne. Si aucune commande ne correspond aux filtres, l'état vide affiche « Aucune commande trouvée » et le bouton « Réinitialiser les filtres » (`bg-orange-600 rounded-md`).

### 4.4 Footer — pied de page

**Rôle :** donner accès aux sections principales de l'application, aux modules de gestion et aux informations d'aide.

**Classes de base :** `footer bg-stone-100 dark:bg-stone-800 text-stone-600 py-12 border-t-4 border-teal-700 text-xs`, avec une grille `grid grid-cols-1 md:grid-cols-3 gap-8`.

- **Sur grand écran :** trois colonnes dans cet ordre — application, gestion du restaurant, aide — séparées du contenu par `border-b border-stone-200`.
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
- Les quatre composants principaux sont le **Header**, le **Hero**, la **Carte de commande** et le **Footer** ; chacun doit être prévu sur mobile et sur grand écran.
- L'accessibilité fait partie du kit : contraste suffisant, anneau de focus `focus:ring-teal-600` et `aria-label` sur les boutons à icône.

## Glossaire

- **UI Kit :** boîte à outils visuelle qui regroupe les couleurs, textes, boutons et composants d'un site.
- **Tailwind CSS :** bibliothèque CSS qui utilise de courtes classes prêtes à l'emploi.
- **Preline UI :** collection de composants HTML prêts à l'emploi basés sur Tailwind CSS.
- **Responsive :** capacité d'une page à s'adapter proprement sur mobile, tablette et ordinateur.
- **Variante :** préfixe comme `sm:` ou `lg:` qui applique une classe seulement à partir d'une certaine largeur.

## Sources du projet

- [Présentation de la démarche Design Thinking](../../../../tutoriels/design/design-thinking-empathie/demarche-design-thinking/decouvrir-design-thinking.md)
- [Empathie — utilisateurs du restaurant](../../../../tutoriels/design/design-thinking-empathie/immersion-empathie/decouvrir-empathie.md)
- [Persona — gérant du restaurant](../../../../tutoriels/design/design-thinking-empathie/empathie-personas/decouvrir-personas.md)
