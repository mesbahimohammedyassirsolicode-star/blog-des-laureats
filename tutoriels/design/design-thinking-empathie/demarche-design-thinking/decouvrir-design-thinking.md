# Découvrir la démarche Design Thinking

**Projet technique :** Blog des Lauréats

Le Design Thinking est une démarche centrée sur les besoins réels des personnes. Elle aide à comprendre le bon problème avant de concevoir et de tester une solution.

## Les 5 étapes

1. **Empathie — comprendre les personnes.** Écouter et observer les utilisateurs pour comprendre leurs besoins, leurs difficultés et leur contexte, sans supposer les réponses.
   - **Exemple du projet :** les huit interviews du 13/11/2026 font ressortir des difficultés à trouver rapidement les articles, un contenu parfois mal organisé et des descriptions trop longues. Ce sont des constats synthétisés, pas des citations mot à mot.

2. **Définition — choisir le problème à résoudre.** Regrouper les observations et formuler un besoin clair, sans décider trop tôt de la solution.
   - **Exemple du projet :** le problème retenu dans la Vision Produit est que les visiteurs ont du mal à trouver rapidement des articles, parce que le contenu est mal organisé et les descriptions trop longues.

3. **Idéation — imaginer plusieurs solutions.** Chercher différentes pistes, d'abord sans les juger, puis choisir celles qui répondent le mieux au besoin.
   - **Exemple du projet :** explorer des pistes comme classer les articles par catégorie et niveau, proposer des descriptions courtes ou ajouter une recherche. Ce sont des solutions à concevoir et à vérifier, pas des résultats déjà validés.

4. **Prototypage — rendre une idée visible.** Créer une version simple et peu coûteuse d'une solution pour pouvoir la montrer et recueillir des réactions.
   - **Exemple du projet :** représenter la page d'accueil du Blog des Lauréats avec des cartes d'articles, des filtres et une recherche. Les articles de démonstration sont des exemples, pas des publications réelles.

5. **Test — apprendre en observant l'usage.** Faire essayer le prototype à des utilisateurs, observer ce qui est compris ou difficile, puis améliorer la solution ou revoir le problème.
   - **Exemple du projet :** faire essayer la navigation, le filtrage, la recherche, la modale de lecture et l'affichage mobile. Les résultats doivent être consignés après les tests ; aucun résultat n'est présumé ici.

## Le Double Diamant

Le Double Diamant représente deux cycles : comprendre **quel problème résoudre**, puis explorer **comment le résoudre**. Chaque cycle commence par une divergence (ouvrir les possibilités) et se poursuit par une convergence (trier et choisir).

```mermaid
flowchart LR
    A((Besoins initiaux)) --> B
    subgraph D1["Diamant 1 — Comprendre le problème"]
        B[Empathie<br/>Divergence] --> C[Définition<br/>Convergence]
    end
    C --> D
    subgraph D2["Diamant 2 — Créer la solution"]
        D[Idéation<br/>Divergence] --> E[Prototypage] --> F[Test<br/>Convergence]
    end
    F --> G((Solution à retenir))
    F -. Retours : ajuster .-> D
```

- **Premier diamant — le problème :** en Empathie, on ouvre la recherche en recueillant plusieurs observations ; en Définition, on les synthétise pour choisir le besoin prioritaire.
- **Deuxième diamant — la solution :** en Idéation, on imagine plusieurs réponses ; en Prototypage et en Test, on rend les pistes concrètes, on observe les retours et on choisit quoi retenir ou améliorer.
- Un test peut révéler que le problème a été mal compris : l'équipe peut alors revenir à l'Empathie ou à la Définition. La démarche est itérative.

**À retenir :** Empathie et Définition servent d'abord à trouver le bon problème. Idéation, Prototypage et Test servent à imaginer puis vérifier des solutions.

## Glossaire

- **Design Thinking :** démarche de conception centrée sur les besoins réels des utilisateurs.
- **Double Diamant :** représentation des deux cycles d'ouverture puis de choix, pour le problème et pour la solution.
- **Divergence :** explorer plusieurs observations ou idées sans choisir immédiatement.
- **Convergence :** trier les éléments recueillis et retenir une piste à approfondir.

## Sources du projet

- [Carte d'Empathie](../../../../docs/analyse/empathie.md)
- [Vision Produit](../../../../docs/produit/vision-produit.md)
- [Protocole de test de la maquette](../../../../docs/conception/maquettes-sprint-1.md)
