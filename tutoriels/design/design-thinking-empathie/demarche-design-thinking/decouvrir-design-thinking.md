# Découvrir la démarche Design Thinking

**Projet technique :** Gestion de restaurant

Le Design Thinking est une démarche centrée sur les besoins réels des personnes. Elle aide à comprendre le bon problème avant de concevoir et de tester une solution.

## Les 5 étapes

1. **Empathie — comprendre les personnes.** Écouter et observer les utilisateurs pour comprendre leurs besoins, leurs difficultés et leur contexte, sans supposer les réponses.
   - **Exemple du projet :** comprendre comment le personnel prend une commande, vérifie la disponibilité des plats, associe une table et consulte les stocks. Ces observations restent à réaliser auprès des utilisateurs.

2. **Définition — choisir le problème à résoudre.** Regrouper les observations et formuler un besoin clair, sans décider trop tôt de la solution.
   - **Exemple du projet :** le problème à confirmer est la gestion dispersée des menus, commandes, tables et stocks, qui peut provoquer des erreurs ou ralentir le service.

3. **Idéation — imaginer plusieurs solutions.** Chercher différentes pistes, d'abord sans les juger, puis choisir celles qui répondent le mieux au besoin.
   - **Exemple du projet :** explorer des pistes comme afficher les plats disponibles, enregistrer les quantités, proposer les tables disponibles ou alerter sur un stock faible. Ce sont des solutions à vérifier, pas des résultats validés.

4. **Prototypage — rendre une idée visible.** Créer une version simple et peu coûteuse d'une solution pour pouvoir la montrer et recueillir des réactions.
   - **Exemple du projet :** représenter un écran de prise de commande avec la liste des plats, les quantités, la sélection de table et le récapitulatif. Les données de démonstration sont fictives.

5. **Test — apprendre en observant l'usage.** Faire essayer le prototype à des utilisateurs, observer ce qui est compris ou difficile, puis améliorer la solution ou revoir le problème.
   - **Exemple du projet :** faire essayer l'enregistrement d'une commande, la sélection d'une table, la mise à jour d'un stock et l'affichage mobile. Les résultats doivent être consignés après les tests ; aucun résultat n'est présumé ici.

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

- Présentation du projet : Gestion de restaurant
