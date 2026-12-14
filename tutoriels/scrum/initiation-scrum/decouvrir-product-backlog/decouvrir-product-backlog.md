# Découvrir le Product Backlog

**Projet technique :** Gestion de restaurant  
**Étudiant :** Mohammed Yassir Mesbahi  
**Encadrant :** ES-SARRAJ Fouad  
**Source des User Stories :** [Présentation du projet technique](../../../../presentations/presentation-blog.md)

## 1. Les notions à retenir

- **Epic (épopée)** : grand thème fonctionnel qui rassemble plusieurs User Stories liées. Une Epic est découpée en stories assez précises pour être estimées et réalisées.
- **Product Backlog** : liste ordonnée et évolutive des besoins du produit. Le Product Owner la priorise selon la valeur métier, les besoins des utilisateurs et les contraintes du projet.
- **Story Points** : estimation relative de l'effort, de la complexité et de l'incertitude d'une User Story. Ce ne sont ni des heures ni une durée garantie. Pour cet exercice, l'échelle utilisée est la suite de Fibonacci : **1, 2, 3, 5, 8**.
- **MoSCoW** : méthode de priorisation qui distingue **Must** (indispensable), **Should** (important, mais non indispensable à la livraison), **Could** (souhaitable si le temps le permet) et **Won't** (non prévu dans la version considérée).

Les Story Points et les priorités ci-dessous sont des estimations initiales à discuter avec l'encadrant et les utilisateurs concernés.

## 2. Epic

### Epic — Gérer le service quotidien du restaurant

En tant que membre du personnel ou gérant, je veux consulter le menu, enregistrer les commandes, les associer aux tables et suivre les stocks, afin d'organiser le service du restaurant.

## 3. Product Backlog ordonné

L'ordre proposé privilégie d'abord le parcours de commande, puis les fonctions qui le soutiennent. Les points expriment une taille relative ; ils ne représentent pas des heures.

| Rang | User Story | MoSCoW | Points | Justification |
|---:|---|---|---:|---|
| 1 | **US02 — Enregistrer une commande.** En tant que membre du personnel, je veux enregistrer une commande avec les plats et leurs quantités afin de transmettre correctement la demande en cuisine. | Must | 5 | Fonction centrale du service ; elle comprend la saisie des lignes et le calcul du total. |
| 2 | **US01 — Consulter le menu.** En tant que membre du personnel, je veux consulter les plats et leurs prix afin de connaître le menu proposé. | Must | 2 | Besoin simple qui aide le personnel à prendre une commande correctement. |
| 3 | **US03 — Gérer les tables.** En tant que membre du personnel, je veux associer une commande à une table afin de savoir où elle doit être servie. | Must | 3 | Complète le parcours de service en indiquant où apporter la commande. |
| 4 | **US04 — Suivre les stocks.** En tant que gérant, je veux consulter et mettre à jour les quantités en stock afin de suivre les produits disponibles. | Should | 5 | Important pour la gestion, mais peut être priorisé après le parcours immédiat de commande et de service. |

**Total estimé : 15 points.**

## 4. Comment lire ces estimations et priorités

- **US01 — 2 points :** consultation d'une liste et affichage d'informations simples ; l'effort paraît limité.
- **US02 — 5 points :** saisie de plusieurs plats et quantités, calcul du total et enregistrement rendent cette story plus complexe.
- **US03 — 3 points :** l'association nécessite de proposer les tables disponibles et d'afficher la table sur la commande.
- **US04 — 5 points :** consultation et mise à jour des quantités, avec refus des quantités négatives, représentent plusieurs règles à traiter.

Dans cette proposition, **Must** correspond au parcours minimal de prise et de service d'une commande. **Should** indique une fonctionnalité importante, mais que l'équipe pourrait livrer ensuite si le temps est limité. Aucune story **Could** ou **Won't** n'est retenue parmi ces quatre exemples.

## 5. Point à valider

La présentation du projet inclut aussi le suivi des stocks dans le périmètre du MVP. Le classement de l'US04 en **Should** est donc une proposition pédagogique pour montrer une priorisation MoSCoW, et non une décision de retrait du MVP. Le périmètre final, l'ordre et les estimations doivent être confirmés avec l'encadrant ou le responsable du projet.
