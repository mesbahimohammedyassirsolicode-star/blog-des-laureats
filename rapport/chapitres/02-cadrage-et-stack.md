# Chapitre 2 : Cadrage du Projet et Choix de la Stack Technique

Ce chapitre présente le périmètre défini dans la note de cadrage et la stack
technologique retenue pour le Blog des Lauréats. Les choix décrits sont ceux
documentés pour le projet ; le dépôt actuel contient les documents de cadrage,
mais pas encore le code ni les fichiers de dépendances de l'application.

---

## 1. Engagement du Sprint 0

La feuille d'engagement (`sprints/sprint-0.md`) prévoit de finaliser le
cadrage, de préparer l'organisation Scrum et de valider les technologies et
l'architecture. Elle identifie ES-SARRAJ Fouad comme Product Owner et
Mohammed Yassir Mesbahi comme Scrum Master et membre de l'équipe de
développement. Elle ne spécifie ni User Stories, ni Story Points pour ce
sprint.

## 2. Périmètre du Produit

Selon la note de cadrage (`docs/cadrage/note-cadrage.md`), le produit comprend
une plateforme web de gestion et de publication ainsi qu'une application
mobile destinée à la consultation en lecture seule.

### Inclus dans le périmètre

- **Plateforme web :** consulter et rechercher des articles, filtrer par
  catégorie, lire un article et consulter le profil de son auteur.
- **Gestion web :** authentifier les utilisateurs, contrôler les accès,
  créer et modifier les articles pour les utilisateurs autorisés, gérer les
  catégories et les profils, et administrer les statuts de publication.
- **Application mobile :** afficher le catalogue des articles publiés et les
  lire. La rédaction, la modification, la modération et l'administration sont
  réservées à la plateforme web.

### Hors périmètre

La messagerie instantanée, le paiement en ligne et les fonctionnalités de
réseau social complexe (abonnements, fil d'actualité et interactions
avancées) ne font pas partie du périmètre défini.

## 3. Stack Technique Documentée

Les choix ci-dessous reprennent le dossier technique
(`docs/cadrage/stack-technique.md`) et la stack prévue dans le README du projet.

- **Backend : Laravel 13** est la version visée dans la note de cadrage.
  L'application est prévue comme un monolithe web rendu côté serveur, avec
  MVC, vues Blade, ORM Eloquent et une couche Service pour isoler la logique
  métier des contrôleurs.
- **Base de données : MySQL**, retenu comme unique SGBD relationnel pour
  conserver les relations entre utilisateurs, articles, catégories et
  profils.
- **Présentation : Tailwind CSS et Preline UI**, intégrés aux vues Blade pour
  construire les interfaces responsive.
- **Interactions côté client : Alpine.js**, pour les interactions légères,
  sans introduire une SPA.
- **Contrôle d'accès :** authentification Laravel, Policies Laravel pour les
  autorisations sur les ressources et Spatie Laravel-Permission pour les
  rôles et permissions. Le dossier technique prévoit Sanctum pour
  l'authentification de l'API ; le contrat d'API partagé avec le mobile reste
  à définir.

## 4. Canal Mobile et État de Réalisation

L'application mobile est bien incluse dans le périmètre fonctionnel, mais la
technologie de réalisation n'est pas encore arrêtée. Le dossier technique
présente NativePHP et Kotlin comme options à évaluer, et non comme deux
technologies déjà adoptées. Le dépôt ne contient actuellement ni application
mobile ni application Laravel permettant de confirmer leur mise en œuvre.

La stack décrite dans ce chapitre correspond donc aux choix documentés du
projet. Les versions des dépendances, la configuration effective et
l'intégration de l'API seront à confirmer dans le dépôt de l'application lors
de leur réalisation.
