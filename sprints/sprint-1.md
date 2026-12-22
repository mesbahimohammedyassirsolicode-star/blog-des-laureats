# Sprint 1 — Création de la Page d'Accueil et Lecture d'Article sous Laravel

## 1. Informations générales

- **Projet :** Blog des Lauréats
- **Sprint :** S1
- **Titre :** Création de la Page d'Accueil et Lecture d'Article sous Laravel
- **Niveau d'encadrement :** Découvrir (Imiter) *(niveaux possibles : Découvrir (Imiter), Prototype (Adapter), Réalisation)*
- **Durée prévue :** 10 jours ouvrés
- **Date de début :**
- **Date de fin :**
- **Product Owner :** ES-SARRAJ Fouad, décision GO consignée dans [pv-review-0.md](./pv-review-0.md)
- **Scrum Master et développement :** Mohammed Yassir Mesbahi
- **Backlog source :** [product-backlog.md](../scrum/product-backlog.md)

## 2. Objectif

Permettre aux lecteurs de voir la liste des articles publiés sur la page d'accueil et de lire un article complet.

User Story sélectionnée (**US-01 — Lire un article, Epic 1, 2 pts**) :
- *En tant que lecteur, je veux lire un article publié complet afin de découvrir les conseils d'un lauréat.*
- **Écart de source [À CONFIRMER] :** le backlog de ce dépôt décrit US-01 à 5 points pour un visiteur lisant « l'expérience partagée par le lauréat » ; le PO confirmera la formulation et l'estimation à retenir. Le format de cette fiche suit le modèle de référence du Sprint 1, sans reprendre ses personas ni ses faits.

Le travail consiste à :
- Planifier le Sprint 1, découper `US-01` et publier les tâches dans GitHub Issues.
- Modéliser le contexte et les cas d'utilisation du Blog (`US-01`), puis rédiger la fiche `ADR-01`.
- Créer la table `articles`, le modèle `Article`, `ArticleFactory` et `ArticleSeeder` sous MySQL.
- Développer `ArticleService`, les contrôleurs (`HomeController`, `ArticleController`) et les vues Blade (`home.blade.php`, `articles/show.blade.php`, `errors/404.blade.php`) avec pagination.
- Écrire les tests PHPUnit (`ArticleServiceTest` et `ArticleConsultationTest`), contrôler la DoD et clôturer le Sprint 1.

**Definition of Ready :** le GO du Sprint 0 est consigné, US-01 est écrite ci-dessus avec ses critères de vérification, et chaque tâche ci-dessous dure moins de 8 heures avec un responsable nommé.

## 3. Travail à réaliser

Chaque bloc de travail correspond à une **Issue GitHub**, fermée automatiquement par son **commit** dédié (`Closes #<numéro>`) pendant la réalisation de la session. Dans ce dépôt, l'Issue de planification est numérotée #9 (la référence la numérote #1).

- [**Issue #9** — Planifier le Sprint 1 et publier les Issues (`T.352.131`)](https://github.com/mesbahimohammedyassirsolicode-star/blog-des-laureats/issues/9) **:**
  - **Travail :** Découper `US-01` en tâches techniques, rédiger `sprints/sprint-1.md` et créer les Issues GitHub du dépôt. Responsable : Mohammed Yassir Mesbahi. Estimation : 2 h.
  - **Commit :** `docs(scrum): planifier sprint 1 et publier les issues US-01 (Closes #9)`
- [**Issue #2** — Architecture MVC + Couche Service et ADR-01 (`T.312.111`, `T.312.112`)](https://github.com/mesbahimohammedyassirsolicode-star/blog-des-laureats/issues/2) **:**
  - **Travail :** Comprendre les responsabilités et MVC, puis rédiger la fiche `ADR-01` (`docs/architecture/adr-01-consultation-article.md`) justifiant l'architecture **MVC + Couche Service**. Responsable : Mohammed Yassir Mesbahi. Estimation : 2 h.
  - **Commit :** `docs(architecture): documenter architecture MVC + Service et ADR-01 (Closes #2)`
- [**Issue #3** — Modélisation Itération 1 : Contexte, Cas d'utilisation et Classes statiques (`T.311.212`, `T.311.213`, `T.311.214`)](https://github.com/mesbahimohammedyassirsolicode-star/blog-des-laureats/issues/3) **:**
  - **Travail :** Tracer le diagramme de contexte (`docs/analyse/uml-contexte-iteration-1.md`), les cas d'utilisation par Acteur et par Sprint (`docs/analyse/uml-cas-visiteur-iteration-1.md`, `docs/analyse/uml-cas-sprint-1-iteration-1.md`) et le diagramme de classes statique `Article` (`docs/conception/uml-classes-iteration-1.md`). Responsable : Mohammed Yassir Mesbahi. Estimation : 4 h.
  - **Commit :** `docs(uml): modeliser contexte, cas d'utilisation et classes statiques iteration 1 (Closes #3)`
- [**Issue #4** — Base de données MySQL, Modèle, Factory et Seeder (`T.321.121`, `T.321.122`, `T.321.123`)](https://github.com/mesbahimohammedyassirsolicode-star/blog-des-laureats/issues/4) **:**
  - **Travail :** Créer la migration `articles`, le modèle `Article`, `ArticleFactory` et `ArticleSeeder` sous MySQL. Responsable : Mohammed Yassir Mesbahi. Estimation : 4 h.
  - **Commit :** `feat(db): creer migration, modele Article, factory et seeder (Closes #4)`
- [**Issue #5** — Service métier `ArticleService` (`T.321.131`)](https://github.com/mesbahimohammedyassirsolicode-star/blog-des-laureats/issues/5) **:**
  - **Travail :** Créer `ArticleService` pour isoler les requêtes Eloquent de listing et de consultation d'article publié. Responsable : Mohammed Yassir Mesbahi. Estimation : 3 h.
  - **Commit :** `feat(service): creer ArticleService pour lister et consulter les articles (Closes #5)`
- [**Issue #6** — Contrôleurs minces, Routes, Vues Blade, 404 et Pagination (`T.321.132`, `T.321.133`, `T.321.134`, `T.321.135`, `T.321.136`)](https://github.com/mesbahimohammedyassirsolicode-star/blog-des-laureats/issues/6) **:**
  - **Travail :** Développer `HomeController`, `ArticleController`, les routes nommées, `favicon.svg`, le layout `app.blade.php`, `home.blade.php` (puis pagination), `articles/show.blade.php` et `errors/404.blade.php`. Responsable : Mohammed Yassir Mesbahi. Estimation : 6 h.
  - **Commit :** `feat(web): ajouter HomeController, ArticleController, vues Blade, 404 et pagination (Closes #6)`
- [**Issue #7** — Tests automatisés PHPUnit (`T.331.121`, `T.331.122`, `T.331.123`)](https://github.com/mesbahimohammedyassirsolicode-star/blog-des-laureats/issues/7) **:**
  - **Travail :** Configurer `RefreshDatabase` sur la base de test et écrire `ArticleServiceTest` et `ArticleConsultationTest`. Responsable : Mohammed Yassir Mesbahi. Estimation : 4 h.
  - **Commit :** `test(phpunit): ajouter tests unitaires et feature pour US-01 (Closes #7)`
- [**Issue #8** — Contrôle DoD, Sprint Review 1 (test application), Refinement S2 et Rétrospective 1 (`T.352.141`, `T.352.142`, `T.352.143`)](https://github.com/mesbahimohammedyassirsolicode-star/blog-des-laureats/issues/8) **:**
  - **Travail :** Vérifier la DoD (`docs/qualite/rapport-dod-sprint-1.md`), animer la Sprint Review 1 avec test de l'application par les utilisateurs (`sprints/pv-review-1.md`, `docs/design-thinking/test-utilisateur-sprint-1.md`), préparer `scrum/backlog-refinement-s2.md` et animer `sprints/retrospective-1.md`. Responsable : Mohammed Yassir Mesbahi. Estimation : 4 h.
  - **Commit :** `docs(scrum): verifier DoD, animer review 1, raffiner sprint 2 et cloturer sprint 1 (Closes #8)`

## 4. Productions attendues

### Documentation

- Fiche du Sprint 1 (`sprints/sprint-1.md`) et Issues GitHub de `US-01`
- Diagrammes UML Itération 1 (contexte, cas d'utilisation et classes statiques) et fiche `ADR-01`
- Rapport DoD du Sprint 1 et compte-rendu de clôture (Review, Test utilisateur, Refinement S2, Rétrospective)

### Application

- Migration `articles`, modèle `Article`, `ArticleFactory` et `ArticleSeeder`
- `ArticleService`, `HomeController`, `ArticleController` et vues Blade (`home.blade.php`, `articles/show.blade.php`, `errors/404.blade.php`)
- Tests automatisés PHPUnit (`ArticleServiceTest`, `ArticleConsultationTest`) au vert

## 5. Vérification du travail (Definition of Done)

À la fin de cette période, vérifier que :

- La page d'accueil affiche la liste des articles publiés.
- La page d'un article affiche son titre, son auteur, sa date et son contenu complet.
- Un article brouillon ou introuvable affiche une page d'erreur 404.
- Tous les tests automatiques (`ArticleServiceTest`, `ArticleConsultationTest`) passent au vert.
- `php artisan test` et `npm run build` sont exécutés réellement dans `src/` et leurs résultats réels sont consignés, sans succès affirmé non exécuté.
- Les Issues #9 et #2 à #8 sont fermées par leurs commits `Closes #X` correspondants.

## 6. Bilan

- **Travail réalisé :**
- **Travail restant :**
- **Difficultés rencontrées :**
