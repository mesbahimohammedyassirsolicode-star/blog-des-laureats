# UI Kit & Design System : Blog des Lauréats

Le Design System utilise Tailwind CSS et les composants Preline UI, pour un style moderne et cohérent.
Il est appliqué dans la maquette [maquettes/index.html](./maquettes/index.html).

## 1. Palette chromatique
- Couleur primaire : indigo-600 (#4f46e5) pour les actions principales, les liens actifs et les badges sélectionnés.
- Survol primaire : indigo-700 (#4338ca).
- Fond doux primaire : indigo-50 (#eef2ff) pour les badges primaires et les conteneurs actifs.
- Catégories de la maquette :
  - Carrière & Tests techniques : émeraude (emerald-600, fond emerald-50, texte emerald-700).
  - Laravel & Développement : ambre (amber-600, fond amber-50, texte amber-700).
  - Organisation & Méthodologie : ciel (sky-600, fond sky-50, texte sky-700).
  - Insertion & Parcours : violet (purple-600, fond purple-50, texte purple-700).
- Niveaux de la maquette (US-03) : badges neutres en slate, avec le texte du niveau (Débutant, Intermédiaire, Avancé).
- Neutres :
  - Fond de page : slate-50 (#f8fafc).
  - Fond des cartes : white (#ffffff).
  - Bordures : slate-200 (#e2e8f0).
  - Titres : slate-900 (#0f172a).
  - Textes secondaires : slate-600 (#475569).
  - Métadonnées : slate-400 (#94a3b8).
- Mode sombre (US-16, Could) : fond slate-900, cartes slate-800, bordures slate-700, texte slate-100, texte secondaire slate-400.

## 2. Échelle typographique
- Famille : police sans-serif système / Inter (font-sans).
- text-4xl (36px, font-extrabold) : titre principal de la Hero Section.
- text-2xl (24px, font-bold) : titres de sections majeures, par exemple « Derniers articles publiés ».
- text-xl (20px, font-semibold) : titres des cartes d'articles.
- text-base (16px, font-normal) : corps de texte et paragraphes descriptifs.
- text-sm (14px, font-medium) : navigation, boutons et formulaires.
- text-xs (12px, font-semibold) : badges de catégories et métadonnées d'auteurs.

## 3. Rayons et ombres
- rounded-lg (8px) : boutons, champs de formulaire, badges.
- rounded-xl (12px) : cartes d'articles, bannières et conteneurs.
- rounded-full : avatars d'auteurs et puces.
- shadow-sm : cartes au repos.
- shadow-md / shadow-lg : élévation au survol des cartes (hover:shadow-md transition).

## 4. Composants réutilisables
- Bouton primaire : fond indigo-600, texte blanc, texte sm, font-semibold, rounded-lg, survol indigo-700, focus avec anneau indigo-500. Usage : « Explorer les articles », « Publier ».
- Bouton secondaire : bordure slate-300, fond blanc, texte slate-700, rounded-lg, survol slate-50. Usage : annulation, filtres inactifs.
- Bouton discret (ghost) : texte slate-600, survol texte indigo-600 et fond slate-100, rounded-lg. Usage : navigation secondaire, retour.
- Badge actif : fond indigo-600, texte blanc, rounded-full, texte xs, font-semibold.
- Badge inactif (filtre) : fond slate-100, texte slate-600, rounded-full, survol slate-200.
- Badge catégorie d'article : fond et texte de la couleur de la catégorie, bordure de la même couleur, rounded-full, texte xs, font-semibold.
- Badge niveau : fond slate-100, texte slate-600, rounded-full, texte xs.
- Champ de recherche : fond slate-50, bordure slate-200, rounded-lg, texte sm, focus avec anneau indigo-500, icône loupe à gauche.
- Carte d'article : fond blanc, bordure slate-200, rounded-xl, ombre sm, survol ombre md et légère élévation.
- Carte d'article, structure : bloc visuel coloré en haut, badge catégorie + badge niveau, titre, extrait de 3 lignes maximum, pied avec auteur et date.

## 5. Mise en page et navigation
- Barre de navigation : fond blanc, bordure inférieure slate-200, sticky top-0, z-50, fond semi-transparent flouté.
- Barre de navigation, disposition : logo à gauche, liens au centre, recherche et bouton « Espace Lauréat » à droite, bouton hamburger sur mobile.
- Pied de page : fond slate-900, texte slate-300, 3 colonnes (présentation, thématiques, cadre institutionnel et encadrement).

## 6. Règles d'accessibilité (WCAG AA)
- Contraste minimal : ratio supérieur à 4.5:1 pour les textes normaux face à leur arrière-plan.
- Indicateur de focus visible sur chaque élément interactif (anneau indigo-500).
- Boutons avec icône seule : étiquette textuelle masquée (aria-label ou sr-only).
- La maquette ne doit pas présenter d'erreur console.

## Documents associés
- [Maquette interactive](./maquettes/index.html)
- [Spécification de la maquette](./maquettes-sprint-1.md)
- [User Flow](./user-flow.md)
