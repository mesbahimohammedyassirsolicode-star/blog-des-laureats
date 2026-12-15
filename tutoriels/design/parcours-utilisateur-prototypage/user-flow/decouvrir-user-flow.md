# Découvrir le User Flow — Blog des Lauréats

**Projet technique :** Blog des Lauréats

Avant de dessiner un écran, il faut savoir ce que l'utilisateur va faire pour arriver jusqu'à lui. Le **User Flow** (parcours utilisateur) décrit ce chemin étape par étape : par où la personne arrive, ce qu'elle clique, les choix qu'elle rencontre et ce qu'elle obtient à la fin.

Avec Mermaid, ce schéma s'écrit en texte simple dans un fichier Markdown versionné avec Git : pas besoin d'outil graphique, le diagramme se lit et se corrige comme du code.

## 1. Le scénario principal

Le parcours étudié est le parcours de lecture, au cœur du besoin du produit : **un visiteur arrive sur la page d'accueil, cherche un contenu, puis consulte le détail d'un article.**

1. **Point d'entrée :** le visiteur ouvre la page d'accueil du Blog des Lauréats (URL racine du site) et lit la Hero Section qui présente la vocation du blog.
2. **Action de recherche :** il saisit un mot-clé dans la barre de recherche, ou il choisit une catégorie et un niveau parmi les filtres proposés.
3. **Choix :** le système vérifie si des articles correspondent à cette recherche.
4. **Résultat :** si des articles sont trouvés, la grille affiche les cartes correspondantes ; sinon, un état vide s'affiche.
5. **Consultation du détail :** le visiteur clique sur une carte pour ouvrir la modale de lecture rapide, ou sur le nom de l'auteur pour voir sa fiche.

Ce scénario est construit à partir de la [Vision Produit](../../../../docs/produit/vision-produit.md) et du [User Flow du projet](../../../../docs/conception/user-flow.md). Les articles et les auteurs de la maquette sont des exemples, pas des publications réelles.

## 2. Lire la syntaxe Mermaid utilisée

Le diagramme commence par `flowchart TD` : les étapes se lisent de haut en bas (*top to down*).

| Syntaxe | Forme | Rôle dans le parcours |
|---|---|---|
| `[Action]` | Rectangle | Une étape ou un écran : « saisir un mot-clé » |
| `{Choix ?}` | Losange | Une décision : « des articles trouvés ? » |
| `-->|Oui|` | Flèche étiquetée | Le chemin suivi selon la réponse au choix |

> **Astuce :** on met le libellé entre guillemets, par exemple `A["Page d'accueil"]`, quand le texte contient des espaces ou des apostrophes.

## 3. Le diagramme du parcours principal

```mermaid
flowchart TD
    A["Point d'entrée : page d'accueil du Blog des Lauréats"] --> B["Étape 1 : lecture de la Hero Section"]
    B --> C["Étape 2 : saisir un mot-clé ou choisir un filtre"]
    C --> D{"Étape 3 : des articles trouvés ?"}
    D -->|Oui| E["Étape 4 : grille d'articles affichée"]
    D -->|Non| F["État vide : aucun article trouvé"]
    F --> G["Action : réinitialiser les filtres"]
    G --> C
    E --> H{"Étape 5 : quelle action choisir ?"}
    H -->|Clic sur une carte| I["Modale de lecture rapide ouverte"]
    H -->|Clic sur l'auteur| J["Fiche du lauréat"]
    I --> K["Lecture du contenu complet puis fermeture de la modale"]
    J --> E
    K --> E
```

## 4. Les cas particuliers prévus

Un bon User Flow ne dessine pas seulement le chemin idéal : il prévoit aussi ce qui se passe quand tout ne se passe pas comme prévu.

- **Aucun résultat (état vide) :** si le mot-clé ou les filtres ne correspondent à aucun article, le visiteur voit le message « Aucun article trouvé » et un bouton « Réinitialiser les filtres » qui le ramène à l'étape de recherche. C'est la branche `Non` du premier losange.
- **Choix de lecture :** le deuxième losange montre deux issues possibles — ouvrir la modale de lecture ou consulter la fiche du lauréat. Dans les deux cas, le visiteur revient à la grille.
- **Mobile :** sur un écran étroit, la grille passe à une colonne et le menu se replie derrière un bouton hamburger ; le parcours reste identique.
- **Espace Lauréat :** le bouton « Espace Lauréat » mène à un parcours de connexion distinct, hors du périmètre de cette maquette.

## 5. À retenir

- Un User Flow se lit **de haut en bas** avec `flowchart TD`.
- Un **rectangle** décrit une action ou un écran, un **losange** décrit une décision.
- Toute décision doit avoir **au moins deux sorties** étiquetées (`Oui` / `Non`, ou deux actions possibles).
- Prévoir l'**état vide** est obligatoire : c'est souvent le cas oublié quand on ne dessine que le chemin idéal.
- Le diagramme vit dans le dépôt Git : il se relit et s'améliore à chaque sprint.

## Glossaire

- **User Flow :** schéma qui montre le chemin suivi par un utilisateur dans une application.
- **Mermaid :** langage texte simple qui permet de dessiner des diagrammes dans un fichier Markdown.
- **État vide (Empty State) :** écran affiché quand une recherche ou un filtre ne donne aucun résultat.
- **Flowchart TD :** diagramme de flux dont les étapes sont organisées de haut en bas.

## Sources du projet

- [User Flow — page d'accueil](../../../../docs/conception/user-flow.md)
- [Spécification de la maquette](../../../../docs/conception/maquettes-sprint-1.md)
- [Vision Produit](../../../../docs/produit/vision-produit.md)
- [Fiches Personas](../../../../docs/analyse/personas.md)
