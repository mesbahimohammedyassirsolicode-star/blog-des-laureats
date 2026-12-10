# Dossier technique — Arguments comparatifs des choix technologiques

## Introduction

La stack du **Blog des Lauréats** est choisie en fonction des besoins
identifiés dans la note de cadrage : performance suffisante pour la
consultation publique, modularité de l'administration et des contenus,
sécurité des comptes et des publications, productivité de l'équipe et
maintenabilité sur plusieurs sprints.

Le projet retient une application web monolithique rendue côté serveur. Cette
approche est plus proportionnée au périmètre actuel qu'une architecture SPA
ou distribuée : elle limite la complexité opérationnelle tout en laissant la
possibilité d'ajouter progressivement des fonctionnalités.

## 1. Framework Backend (Laravel)

**Laravel** est retenu pour le backend plutôt qu'un développement PHP sans
framework ou un framework plus minimaliste.

- **Organisation :** l'architecture MVC sépare les modèles, les vues et les contrôleurs. Les articles, profils, catégories et règles métier restent modulaires.
- **Sécurité :** les protections contre CSRF, XSS et l'injection SQL, avec la validation et les middleware, protègent l'administration et les publications.
- **Évolution du schéma :** les migrations versionnées rendent les changements traçables et reproductibles.
- **Productivité :** Artisan, l'injection de dépendances et les conventions intégrées aident l'équipe à livrer chaque sprint.

Laravel fournit aussi **Eloquent**, **Blade**, les middleware
d'authentification et l'intégration avec PHPUnit/Pest. Ces composants couvrent
directement les besoins de gestion de contenus et de contrôle des accès.

## 2. Persistance des Données (MySQL)

Le projet utilise **exclusivement MySQL** comme système de gestion de base de
données relationnelle.

- **Modélisation :** les relations représentent clairement les utilisateurs, articles, catégories, profils et statuts.
- **Cohérence :** les clés étrangères, contraintes et transactions protègent les liens entre un article, son auteur et ses catégories.
- **Fiabilité :** les transactions adaptées évitent les enregistrements incomplets lors d'une publication.
- **Intégration PHP :** PDO et Eloquent permettent à Laravel d'accéder à MySQL avec des outils connus.
- **Écosystème :** la documentation et l'usage répandu facilitent le déploiement et la maintenance.

Une base relationnelle unique est préférable ici à une approche NoSQL ou
polyglotte, car les relations et les règles d'intégrité sont centrales dans le
domaine. Les recherches, filtres par catégorie et listes paginées pourront
être optimisés par des requêtes ciblées et des index.

## 3. Couche Présentation & Design (Tailwind CSS / Preline UI)

La présentation combine **Tailwind CSS** et **Preline UI**, intégrés aux vues
Blade.

- **Style :** les classes composables de Tailwind CSS gardent les pages cohérentes et limitent les styles spécifiques.
- **Adaptation aux écrans :** les variantes responsive adaptent les articles, profils et écrans d'administration.
- **Productivité :** les classes et composants préconçus accélèrent la création des interfaces courantes.
- **Accessibilité :** Preline UI fournit une base réutilisable pour les menus, formulaires, alertes et modales.
- **Intégration :** Blade rend les pages côté serveur sans imposer une SPA.

Tailwind CSS prend en charge la composition visuelle et le responsive design.
Preline UI apporte des composants tels que les menus, formulaires, alertes,
modales et éléments de navigation. Les composants sont adaptés aux besoins du
projet plutôt que développés intégralement à chaque écran.

## 4. Réactivité Frontend (Alpine.js)

**Alpine.js** est retenu pour les interactions côté client qui ne justifient
pas l'adoption d'un framework SPA.

- **Syntaxe :** les interactions déclaratives dans le HTML restent proches des éléments concernés.
- **Légèreté :** la bibliothèque couvre les interactions courantes sans la complexité d'une SPA.
- **Intégration :** Alpine.js complète les vues Blade et les composants Preline UI.
- **Outillage :** une configuration limitée simplifie le démarrage et la maintenance.

Alpine.js peut gérer l'ouverture d'un menu, l'affichage d'une modale, un
filtre d'interface ou la confirmation d'une action. Laravel reste responsable
des données, des règles métier, de la sécurité et de la persistance.

## 5. Sécurité & Contrôle d'Accès (Spatie Laravel-Permission, Policies et Sanctum)

Le projet combine **Spatie Laravel-Permission**, les **Policies Laravel** et
**Laravel Sanctum**. Chaque composant a une responsabilité distincte.

- **Spatie Laravel-Permission** (`spatie/laravel-permission`) gère les rôles
  et permissions, comme administrateur, rédacteur ou lecteur. Il évite de coder
  ces listes de rôles à plusieurs endroits.
- **Les Policies Laravel** vérifient si un utilisateur peut effectuer une
  action sur une ressource précise. Elles peuvent, par exemple, limiter la
  modification d'un article à son auteur ou à un administrateur.
- **Laravel Sanctum** gère l'authentification des API par jetons et peut aussi
  sécuriser une SPA first-party. Il complète les vérifications d'accès ; il ne
  remplace ni les rôles ni les Policies.
- Cette séparation rend les règles plus lisibles et facilite leur test. Les
  autorisations restent contrôlées côté serveur.

## 6. Applications Mobiles (NativePHP ou Kotlin pour Android)

Une application mobile pourra compléter le site web si le projet en a besoin.
**NativePHP** et **Kotlin pour Android** sont deux options, selon la cible et
le niveau d'intégration mobile souhaité.

- **NativePHP** permet de créer une application mobile avec l'écosystème PHP
  et Laravel. La réutilisation des compétences et d'une partie de la logique
  Laravel peut accélérer le développement.
- **Kotlin** est le choix natif pour une application Android. Il donne un
  accès direct aux outils et fonctions de la plateforme Android, avec une
  expérience adaptée à cet environnement.
- Ces options sont des voies de développement distinctes. Le choix dépendra
  des besoins mobiles ; elles ne sont pas nécessaires au site web actuel.

## 7. Qualité & Tests Automatisés (TDD)

Le projet applique une démarche **TDD (Test-Driven Development)** afin de
sécuriser chaque incrément de sprint.

### Arguments de choix

- **Détection :** le test précède l'implémentation. Les erreurs sont repérées tôt.
- **Couverture :** les tests unitaires et fonctionnels vérifient les règles et les parcours HTTP.
- **Régression :** la suite automatisée vérifie les changements de publication, d'autorisation et de recherche.
- **Livraison :** les tests donnent un résultat vérifiable avant chaque revue ou livraison.

Le cycle appliqué est :

1. **Red** : écrire un test décrivant le comportement attendu et constater son
   échec.
2. **Green** : implémenter la solution minimale qui fait réussir le test.
3. **Refactor** : améliorer le code sans modifier le comportement, puis
   relancer la suite.

Les scénarios prioritaires sont l'accès aux seuls articles publiés, la
recherche, le filtrage par catégorie, l'authentification, les autorisations
d'administration, les transitions de statut et la validation des données.
Les tests peuvent être écrits avec **PHPUnit** ou **Pest**, tous deux pris en
charge par l'écosystème Laravel.

Depuis le terminal PowerShell, la suite se lance avec :

```powershell
php artisan test
```

Un sous-ensemble peut être exécuté avec un filtre :

```powershell
php artisan test --filter Publication
```

Les tests automatisés sont complétés par une recette manuelle des parcours
principaux et une revue du code.

## 8. Environnement de Développement

L'environnement cible est **Windows** avec un terminal **PowerShell**. Il
réunit les outils nécessaires au développement, à l'exécution, aux tests et au
versionnement du projet.

- **Windows :** fournit l'environnement de travail retenu par l'équipe.
- **PowerShell :** exécute les commandes Laravel, PHP, Node.js, Git et les scripts du projet.
- **Composer :** installe Laravel et les bibliothèques PHP selon les versions déclarées.
- **Node.js et npm :** gèrent les ressources frontend et les outils de Tailwind CSS et Preline UI.
- **Git :** trace les changements, facilite le travail par branches et permet de retrouver une version validée.
- **GitHub CLI (`gh`) :** facilite la publication et le suivi des issues depuis le terminal.

Les commandes principales sont exécutées depuis la racine du projet ou depuis
le dossier Laravel concerné :

```powershell
composer install
npm install
php artisan test
git status
```

L'Agent IA copilote peut être utilisé dans cet environnement pour proposer une
structure, rédiger des tests, expliquer une erreur ou relire un changement.
Il reste un outil d'assistance : chaque proposition est relue, adaptée aux
conventions du dépôt et validée par l'exécution des tests. Aucun secret,
identifiant ou contenu sensible ne doit lui être transmis.

## Synthèse

La stack du projet est cohérente :

- Laravel et MySQL assurent la structure et la cohérence des données.
- Spatie Laravel-Permission, les Policies et Sanctum séparent la gestion des
  rôles, les autorisations sur les ressources et l'authentification des API.
- Tailwind CSS et Preline UI accélèrent la création d'interfaces responsive.
- Alpine.js ajoute les interactions nécessaires sans imposer une SPA.
- NativePHP ou Kotlin pourront répondre à un futur besoin d'application mobile.
- TDD et l'outillage Windows/PowerShell sécurisent la livraison incrémentale.
