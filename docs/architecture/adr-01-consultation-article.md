# ADR-01 : Architecture MVC + Couche Service pour la consultation d'article

- **Statut :** Proposé
- **Périmètre :** consultation des articles publiés au Sprint 1

## Contexte

- Le Sprint 1 met en place la consultation d'un article publié.
- La page d'accueil affiche les articles publiés et permet d'ouvrir un article.
- La page de l'article affiche son titre, son auteur, sa date de publication et son contenu complet.
- Un article non publié ou inexistant n'est pas accessible et donne une réponse 404.
- Si le Contrôleur contient aussi les requêtes et les règles métier, il devient long.
- Un Contrôleur trop lourd est difficile à lire, à modifier et à tester.
- La règle « publié uniquement » doit rester au même endroit pour éviter une fuite de brouillon.
- Le modèle de données est traité séparément, dans UA.311.21.

Les options étudiées sont les suivantes :

- MVC classique, avec la logique dans le Contrôleur : simple au début, mais le Contrôleur grossit vite.
- MVC + Couche Service + Repository : une couche de plus au-dessus du Modèle, inutile à ce stade du projet.
- MVC + Couche Service : la présentation, les règles métier et l'accès aux données sont séparés.

## Décision

Nous adoptons l'architecture **MVC + Couche Service** pour la consultation d'article :

```mermaid
flowchart LR
    USER["Utilisateur / Navigateur"] --> CTRL["Contrôleur (Présentation)"]
    CTRL --> SVC["Couche Service (Logique métier)"]
    SVC --> MODEL["Modèle (Accès aux données)"]
    MODEL --> DB[("Base de Données")]
    CTRL --> VIEW["Vue (Affichage HTML)"]
```

### Responsabilité de chaque partie

- **Utilisateur / Navigateur :** envoie la demande et reçoit la page HTML.
- **Contrôleur (Présentation) :** reçoit la demande, appelle la Couche Service et renvoie la Vue.
- **Contrôleur (Présentation) :** transforme l'absence d'article publié en réponse 404.
- **Contrôleur (Présentation) :** ne contient ni requête de données ni règle métier.
- **Couche Service (Logique métier) :** garde la règle « articles publiés uniquement ».
- **Couche Service (Logique métier) :** prépare la liste des articles publiés pour l'accueil.
- **Couche Service (Logique métier) :** cherche un article publié pour la page de détail.
- **Couche Service (Logique métier) :** signale l'article inexistant ou non publié.
- **Modèle (Accès aux données) :** représente les données d'un article et de son auteur.
- **Modèle (Accès aux données) :** communique avec la base de données.
- **Vue (Affichage HTML) :** affiche les données reçues en HTML, sans lire la base.
- **Base de Données :** stocke les données des articles.

## Conséquences

### Avantages

- Chaque partie a une responsabilité claire.
- Le Contrôleur reste mince et facile à lire.
- La règle de publication est écrite à un seul endroit.
- Le Service peut être testé seul, sans passer par une page web.
- La consultation complète peut être testée par les routes.
- Les règles métier pourront être réutilisées sans recopier le code du Contrôleur.

### Limites

- Un Service ajoute un fichier de plus pour les cas très simples.
- Le parcours d'une demande traverse une couche de plus.
- Le bénéfice dépend d'une discipline simple : aucun SQL ni règle métier dans le Contrôleur, aucune lecture de données dans la Vue.

## Références

- [Sprint 1 — Création de la Page d'Accueil sous Laravel](../../sprints/sprint-1.md)
- [Product Backlog initial](../../scrum/product-backlog.md)
