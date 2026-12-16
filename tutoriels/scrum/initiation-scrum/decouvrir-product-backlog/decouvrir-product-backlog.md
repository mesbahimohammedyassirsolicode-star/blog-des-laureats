# Découvrir le Product Backlog

**Projet technique :** Blog des Lauréats  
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

### Epic — Publier, découvrir et modérer les articles

En tant que visiteur ou lauréat, je veux lire, rechercher et publier des articles d'expérience afin de partager et consulter les parcours professionnels au sein de Solicode Tanger.

## 3. Product Backlog ordonné

L'ordre proposé privilégie d'abord la lecture et la découverte, puis les fonctions de publication et de modération. Les points expriment une taille relative ; ils ne représentent pas des heures.

| Rang | User Story | MoSCoW | Points | Justification |
|---:|---|---|---:|---|
| 1 | **US-01 — Lire un article complet.** En tant que visiteur, je veux lire un article publié dans une mise en page claire afin de comprendre l'expérience du lauréat. | Must | 5 | Fonction centrale de consultation avec affichage du titre, du contenu, de l'image et de l'auteur. |
| 2 | **US-02 — Voir les derniers articles.** En tant que visiteur, je veux voir les articles publiés les plus récents afin de découvrir les nouveaux contenus. | Must | 5 | Indispensable pour rendre l'accueil utile dès la première utilisation. |
| 3 | **US-07 — Rechercher et filtrer.** En tant que visiteur, je veux rechercher des articles par mot-clé et combiner les filtres afin de trouver rapidement un contenu précis. | Must | 5 | La recherche améliore directement la découverte et nécessite plusieurs règles de filtrage. |
| 4 | **US-05 — Rédiger un article.** En tant que lauréat connecté, je veux rédiger ou modifier mon article avec des tags afin de partager mon expérience. | Should | 8 | Fonction importante pour alimenter la plateforme, mais elle dépend du socle de lecture et d'authentification. |

**Total estimé : 23 points.**

## 4. Comment lire ces estimations et priorités

- **US-01 — 5 points :** l'affichage complet exige une mise en page claire et des règles d'accès aux articles publiés.
- **US-02 — 5 points :** l'accueil doit récupérer les articles publiés et les ordonner par date décroissante.
- **US-07 — 5 points :** la recherche combine un mot-clé, plusieurs filtres et une mise à jour dynamique.
- **US-05 — 8 points :** la rédaction couvre un formulaire, des tags, l'enregistrement et les droits d'auteur.

Dans cette proposition, **Must** correspond au parcours minimal de découverte et de lecture des articles. **Should** indique une fonctionnalité importante, mais que l'équipe pourrait livrer ensuite si le temps est limité.

## 5. Point à valider

Le Product Backlog complet du projet comprend les fonctionnalités de publication, modération, profils et API. Cette vue propose quatre exemples pédagogiques ordonnés selon les critères MoSCoW ; le périmètre final, l'ordre et les estimations doivent être confirmés avec l'encadrant ou le responsable du projet.
