# Rapport de Projet : Blog des Lauréats

> Document consolidé généré automatiquement à partir des chapitres modulaires.
> Date de génération : 2026-12-10

---

# Remerciements
Je tiens à exprimer ma profonde et sincère gratitude envers toutes les personnes qui ont contribué, de près ou de loin, à l'aboutissement de ce projet de fin d'études. Ce travail n'aurait pu voir le jour sans leur précieux concours, leur engagement et leur bienveillance.

En premier lieu, j'adresse mes remerciements les plus chaleureux à M. ES-SARRAJ Fouad., mon encadrante pédagogique, dont les conseils avisés, la rigueur scientifique et la disponibilité permanente ont été des guides indispensables tout au long de la conduite de ce projet. Ses orientations méthodologiques et ses retours critiques ont considérablement enrichi la qualité de ce travail.

Je remercie également l'ensemble du corps professoral et administratif de Solicode pour la qualité de la formation dispensée, qui m'a fourni les outils conceptuels et techniques nécessaires à la réalisation de ce projet. Chaque cours, chaque atelier pratique et chaque projet académique ont contribué à forger les compétences mobilisées dans ce mémoire.

Ma reconnaissance va également à mes camarades de promotion pour les échanges intellectuels fructueux, l'entraide permanente et le partage de connaissances qui ont caractérisé notre cohabitation académique. Ces interactions ont nourri ma réflexion et stimulé ma créativité tout au long du processus de développement.

Enfin, je ne saurais clore ces remerciements sans exprimer ma profonde gratitude envers ma famille, dont le soutien moral et matériel m'a permis de mener mes études dans les meilleures conditions possibles. Leur foi en mes capacités a été le moteur de ma persévérance.

Merci à tous.

---

# Chapitre 1 : Introduction

Ce rapport documente la réalisation du **Sprint 0** du projet **Blog des Lauréats**, mené à Solicode Tanger.

---

## 1. Contexte du Projet

Les anciens apprenants de l'établissement partagent souvent leurs conseils de carrière sur des canaux informels comme WhatsApp ou Discord.
Ces échanges disparaissent vite et ne profitent pas aux promotions suivantes.
En parallèle, les réseaux généralistes comme LinkedIn noient les retours techniques sous un flux d'informations trop large.

Le **Blog des Lauréats** répond à ce besoin en créant un média web officiel, pérenne et structuré.

---

## 2. Objectifs du Sprint 0

Le Sprint 0 dure 10 jours ouvrés (80 heures indicatives) et poursuit quatre objectifs précis :
- **Cadrer le périmètre :** définir les objectifs SMART, le périmètre *In/Out-of-Scope* et la stack technique (`docs/cadrage/note-cadrage.md`, `docs/cadrage/stack-technique.md`).
- **Comprendre les utilisateurs :** conduire des entretiens terrain, formaliser la Carte d'Empathie et modéliser les Personas (`docs/analyse/rapport-empathie.md`, `docs/analyse/empathie.md`, `docs/analyse/personas.md`).
- **Structurer le produit :** formuler la Vision Produit et prioriser le Product Backlog selon MoSCoW (`docs/produit/vision-produit.md`, `scrum/product-backlog.md`).
- **Prototyper et valider l'accueil :** concevoir l'UI Kit, le User Flow et la maquette interactive HTML/CSS validée en Sprint Review 0 (`sprints/pv-review-0.md`).

---

## 3. Démarche Méthodologique

Le projet associe deux démarches complémentaires :
- **Design Thinking :** explorer les besoins réels avant toute ligne de code backend (*Empathie*, *Définition*, *Idéation*, *Prototypage*, *Test*).
- **Scrum :** piloter la valeur par itérations courtes avec des rôles clairs (Product Owner, Scrum Master, Équipe de Développement) et une Definition of Done (DoD) vérifiable.

---

# Table des matières

- [1 - Remerciements](#remerciements)
- [2 - Table des matières](#table-des-matieres)
- [3 - Introduction](#introduction)
- [4 - Contexte du projet](#contexte-du-projet)
- [5 - Cahier des charges](#cahier-des-charges)
- [6 - Méthodologie de travail](#methodologie-de-travail)
- [7 - Méthode de travail](#methode-de-travail)
- [8 - Design thinking](#design-thinking)
- [9 - Planification](#planification)
- [10 - Carte d'empathie](#carte-dempathie)
- [11 - Définition du problème](#definition-du-probleme)
- [12 - Idéation](#ideation)
- [13 - Diagramme de cas d'utilisation](#diagramme-de-cas-dutilisation)
- [14 - Conception](#conception)
- [15 - Diagramme de classes](#diagramme-de-classes)
- [16 - Maquettes](#maquettes)
- [17 - Réalisation](#realisation)
- [18 - Interfaces](#interfaces)
- [19 - Conclusion](#conclusion)

---

# Chapitre 2 : Cadrage du Projet et Choix de la Stack Technique

Ce chapitre synthétise la planification du Sprint 0, la délimitation du périmètre fonctionnel et les choix technologiques retenus.

---

## 1. Planification du Sprint 0

La feuille d'engagement (`sprints/sprint-0.md`) fixe la gouvernance de l'itération initiale :
- **Sprint Goal :** cadrer le périmètre, comprendre les usagers, ordonner le backlog MoSCoW et livrer la maquette responsive de la page d'accueil.
- **Équipe Scrum :** Product Owner (Groupe 1), Scrum Master (Groupe 3) et Équipe de Développement Full-Stack.
- **Engagement Sprint 0 :** 4 User Stories prioritaires totalisant **11 Story Points** (`US-01`, `US-02`, `US-03`, `US-08`).

---

## 2. Note de Cadrage et Périmètre (In / Out-of-Scope)

La note de cadrage (`docs/cadrage/note-cadrage.md`) distingue strictement les fonctionnalités cibles des exclusions :
- **Fonctionnalités In-Scope (MVP) :**
  - Consultation publique de la page d'accueil avec articles récents et filtres par catégorie.
  - Lecture complète d'un article avec fiche profil du lauréat.
  - Rédaction d'articles par les lauréats avec workflow de modération (*Brouillon*, *Soumis*, *Publié*).
  - Administration des catégories, des utilisateurs et des rôles.
- **Exclusions Out-of-Scope :**
  - Messagerie instantanée ou forum communautaire temps réel.
  - Application mobile native lors des premiers sprints web.
  - Publicité, monétisation ou commentaires anonymes.
- **Contraintes clés :** conformité RGPD, sécurité OWASP, accessibilité WCAG AA et approche mobile-first.

---

## 3. Justification de la Stack Technique

Le dossier technique (`docs/cadrage/stack-technique.md`) valide cinq briques principales :
- **Backend — Laravel 13 (PHP 8.2+) :** architecture MVC découplée avec couche Service, ORM Eloquent et protection native contre les injections SQL et CSRF.
- **Base de données — MySQL :** moteur relationnel fiable pour gérer Articles, Catégories et Utilisateurs.
- **Interface — Tailwind CSS & Preline UI :** composants accessibles et cohérents permettant un prototypage rapide.
- **Réactivité client — Alpine.js :** interactions légères sans complexité SPA lourde (filtres en direct, menu mobile, modale).
- **Sécurité — Policies/Gates & Spatie RBAC :** gestion fine des permissions par rôle (*Administrateur*, *Lauréat*, *Apprenant*).

---

# Introduction

Le **Blog des Lauréats** est un projet pédagogique réalisé dans le cadre de la formation développeur web à Solicode Tanger. Il vise à mettre en valeur les parcours professionnels des lauréats et à partager leurs expériences avec les apprenants actuels.

L'application permettra principalement de consulter les articles publiés, d'afficher le profil des auteurs et d'administrer les contenus selon les rôles attribués.

Les principaux acteurs sont le lauréat, qui partage son expérience, l'apprenant, qui découvre les parcours professionnels, le formateur, qui accompagne et encadre les apprenants, le recruteur, qui consulte les profils pour évaluer les compétences, et l'administrateur, qui gère la plateforme.

Le projet est conduit progressivement avec les méthodes Scrum et 2TUP : l'analyse fonctionnelle décrit les besoins des utilisateurs, tandis que l'analyse technique définit les choix d'architecture et les technologies.

---

# Chapitre 3 : Analyse des Usagers, Vision Produit et Product Backlog

Ce chapitre présente les résultats de l'immersion terrain, la modélisation des Personas, la Vision Produit et le Product Backlog initial.

---

## 1. Rapport d'Empathie Utilisateurs et Carte d'Empathie

L'immersion menée à Solicode Tanger (`docs/analyse/rapport-empathie.md`) repose sur **10 entretiens individuels** (4 apprenants, 4 lauréats en poste, 2 formateurs).

La Carte d'Empathie (`docs/analyse/empathie.md`) met en lumière quatre constats majeurs :
- **Perte d'information :** les conseils partagés sur WhatsApp ou Discord ne sont pas capitalisés.
- **Manque de temps des lauréats :** maintenir un blog personnel demande trop d'efforts techniques.
- **Besoin de repères locaux :** les apprenants cherchent des témoignages réels sur les entretiens et tests techniques au Maroc.
- **Syndrome de l'imposteur :** les jeunes diplômés ont besoin d'une relecture rassurante avant publication publique.

---

## 2. Modélisation des 3 Personas

Trois profils archétypaux (`docs/analyse/personas.md`) guident les choix de conception :
- **Youssef (Apprenant, 21 ans) :** consulte surtout sur smartphone ; veut comprendre les attentes des recruteurs.
- **Sara (Lauréate Développeuse, 24 ans) :** veut publier un article en moins de 15 minutes et valoriser son profil LinkedIn / GitHub.
- **Karim (Formateur, 36 ans) :** souhaite relire les articles soumis et dynamiser le lien entre promotions.

---

## 3. Vision Produit (Product Goal)

Selon `docs/produit/vision-produit.md`, le **Blog des Lauréats** offre aux promotions de Solicode Tanger une plateforme éditoriale centralisée, modérée et classée par catégories métier.
Elle remplace les échanges éphémères des messageries par un patrimoine technique durable et vérifié.

---

## 4. Product Backlog Initial (MoSCoW)

Le backlog (`scrum/product-backlog.md`) découpe le produit en User Stories respectant les critères INVEST et classées selon MoSCoW :
- **Must Have :** consultation de l'accueil (`US-01`, 3 SP), lecture complète (`US-02`, 2 SP), filtrage par catégorie (`US-03`, 3 SP), authentification (`US-04`, 5 SP), publication et modération (`US-05` à `US-07`), gestion des catégories (`US-08`, 3 SP).
- **Should Have :** profil public enrichi des lauréats et recherche textuelle en temps réel.
- **Could Have :** estimation du temps de lecture et partage direct sur LinkedIn.
- **Won't Have (MVP) :** commentaires publics et messagerie privée.

---

# Contexte du projet

Solicode Tanger forme des apprenants aux métiers du développement numérique. À la fin de leur parcours, les lauréats possèdent des retours d'expérience utiles pour les promotions suivantes. Le Blog des Lauréats répond au besoin de rendre ces témoignages accessibles, structurés et durables.

Les utilisateurs concernés sont les lauréats, les apprenants, les formateurs, les recruteurs et les administrateurs du blog. Le projet doit faciliter la consultation des articles, la publication de contenus professionnels, l'accompagnement pédagogique et la gestion administrative de la plateforme.

---

# Chapitre 4 : Conception Graphique, User Flow et Maquette

Ce chapitre décrit l'UI Kit, le parcours utilisateur modélisé et le prototype interactif livré à l'issue du Sprint 0.

---

## 1. UI Kit et Charte Graphique (Preline UI)

La spécification visuelle (`docs/conception/ui-kit.md`) définit un Design System sobre basé sur **Tailwind CSS** et **Preline UI** :
- **Couleur primaire :** `indigo-600` (`#4f46e5`) pour les actions principales et états actifs, avec survol `indigo-700`.
- **Couleurs de catégories :** Émeraude (*Carrière & Insertion*), Ambre (*Technique & Laravel*), Ciel (*Architecture & Méthodologie*), Violet (*Veille & Outils*).
- **Neutres et lisibilité :** fond général `slate-50`, cartes `white` bordées en `slate-200`, texte principal `slate-900`.
- **Accessibilité :** contrastes conformes à la norme **WCAG AA** (ratio supérieur à 4.5:1) et focus clavier visible.

---

## 2. User Flow de la Page d'Accueil

Le parcours utilisateur (`docs/conception/user-flow.md`) structure la navigation en cinq étapes fluides :
- **Atterrissage :** découverte immédiate de la proposition de valeur dans la *Hero Section*.
- **Filtrage et recherche :** sélection d'une catégorie ou saisie d'un mot-clé sans rechargement de page.
- **Sélection :** lecture de l'extrait sur une carte d'article.
- **Consultation :** ouverture de la modale de lecture complète avec profil de l'auteur.
- **États d'erreur :** message clair lorsqu'aucun article ne correspond au filtre actif.

---

## 3. Prototype Interactif de la Page d'Accueil

La maquette a été développée en HTML5, Tailwind CSS, Preline UI et Alpine.js (`docs/conception/maquettes/index.html`, spécifiée dans `docs/conception/maquettes-sprint-1.md`).
Elle intègre six zones fonctionnelles :
- **Zone 1 :** barre de navigation fixe avec recherche temps réel et menu hamburger mobile.
- **Zone 2 :** *Hero Section* avec accroche claire et 4 indicateurs clés (*30+ Lauréats*, *50+ Articles*, *100% Retours réels*, *< 300 ms*).
- **Zone 3 :** barre de filtres interactifs par catégorie gérée par Alpine.js.
- **Zone 4 :** grille responsive de cartes d'articles (1 colonne sur mobile, 2 sur tablette, 3 sur desktop).
- **Zone 5 :** modale de lecture complète présentant l'article et la biographie de l'auteur.
- **Zone 6 :** pied de page institutionnel structuré.

---

# Cahier des charges

## Objectifs fonctionnels

- Permettre à chaque acteur d'accéder aux fonctionnalités correspondant à son rôle.
- Consulter la liste des articles publiés.
- Consulter le détail d'un article.
- Présenter les lauréats auteurs, leurs parcours et leurs expériences professionnelles.
- Permettre aux lauréats autorisés de rédiger et publier des articles.
- Permettre aux apprenants de consulter les articles et les profils des lauréats.
- Permettre aux formateurs de suivre les contenus destinés aux apprenants.
- Permettre aux recruteurs de consulter les profils pour évaluer les parcours professionnels.
- Permettre aux administrateurs de gérer les utilisateurs, les articles et les catégories.
- Afficher une page d'erreur adaptée lorsqu'un article n'existe pas.

## Contraintes techniques

- Utiliser PHP, Laravel et une architecture MVC.
- Utiliser Blade pour les vues.
- Utiliser MySQL pour la persistance des données dans la version complète.
- Produire une interface responsive.
- Respecter les règles d'authentification et d'autorisation définies pour les rôles.
- Documenter les travaux avec Markdown, Mermaid et les outils de présentation du dépôt.

---

# Chapitre 5 : Validation en Sprint Review 0 et Clôture Agile

Ce chapitre retrace la démonstration de la maquette, les tests d'utilisabilité utilisateurs, la décision Go/No-Go et le bilan de rétrospective.

---

## 1. Déroulement de la Sprint Review 0

La revue s'est tenue devant le Product Owner (Groupe 1) avec l'appui du diaporama `presentations/presentation-sprint0.md` et du prototype `docs/conception/maquettes/index.html` (`sprints/pv-review-0.md`).
Cinq scénarios ont été démontrés en direct :
- Chargement rapide de la *Hero Section* et lisibilité du message d'accueil.
- Filtrage instantané par catégorie avec Alpine.js et réinitialisation via "Tous".
- Recherche textuelle en direct sur les titres et thèmes d'articles.
- Ouverture et fermeture de la modale de lecture d'article (*Sara Benjelloun*).
- Basculement responsive en largeur mobile (375px) et ouverture du menu hamburger.

---

## 2. Tests d'Utilisabilité Utilisateurs et Audit DoD

Quatre utilisateurs cibles (3 apprenants et 1 lauréat) ont testé la maquette en autonomie :
- **Compréhension immédiate :** 4 sur 4 comprennent la vocation du blog dès l'arrivée.
- **Interaction et recherche :** 4 sur 4 utilisent les filtres et la modale sans hésitation ni erreur.
- **Ergonomie mobile :** 4 sur 4 valident la lisibilité à 375px sans défilement horizontal.

L'audit de la **Definition of Done** confirme **6 sur 6 critères conformes** (HTML/CSS autonome, responsive, zéro erreur JS, contrastes WCAG AA, alignement documentaire, approbation PO).

---

## 3. Décision Collégiale Go / No-Go

Les 4 User Stories engagées (`US-01`, `US-02`, `US-03`, `US-08`, soit **11 Story Points**) sont acceptées à 100%.
Le Product Owner prononce la décision officielle **GO !** autorisant le passage au **Sprint 1**.

---

## 4. Bilan de la Rétrospective 0

La rétrospective (`sprints/retrospective-0.md`) acte trois engagements d'amélioration continue pour le Sprint 1 :
- **Architecture 2 couches stricte :** isoler toute la logique métier dans des classes `Service` et garder les contrôleurs HTTP sous 50 lignes.
- **Approche Test-First (TDD léger) :** écrire un test fonctionnel Laravel (`php artisan test`) pour chaque route créée.
- **Commits atomiques clairs :** associer un commit conventionnel (`feat:`, `docs:`, `test:`) à chaque étape validée sous validation humaine.

---

# Méthodologie de travail

---

# Chapitre 6 : Conclusion et Perspectives

Ce chapitre dresse le bilan global du Sprint 0 et présente les prochaines étapes pour la réalisation applicative.

---

## 1. Bilan du Sprint 0

Le Sprint 0 a atteint l'ensemble de ses objectifs dans la timebox prévue :
- **Cadrage solide :** périmètre *In/Out-of-Scope* verrouillé et stack technique justifiée (*Laravel 13*, *MySQL*, *Tailwind CSS / Preline UI*, *Alpine.js*).
- **Conception centrée utilisateur :** besoins validés sur le terrain auprès de 10 participants (*rapport d'empathie*), 3 Personas réalistes et un Product Backlog MoSCoW ordonné.
- **Incrément visuel éprouvé :** UI Kit complet, User Flow formalisé et maquette interactive HTML/CSS testée et validée à 100% (11/11 SP, décision **GO**).

---

## 2. Enseignements Clés

- **Prototyper tôt réduit les risques :** présenter une maquette HTML/CSS réelle a levé toute ambiguïté fonctionnelle avec le Product Owner dès le Sprint 0.
- **L'immersion terrain évite les suppositions :** les entretiens ont confirmé la priorité du mobile-first et la simplicité d'édition pour les lauréats.
- **La discipline documentaire structure le projet :** l'absence de redondance et les critères d'acceptation testables préparent directement l'écriture des tests automatisés.

---

## 3. Perspectives vers le Sprint 1

Avec le feu vert obtenu en Sprint Review 0, l'équipe engage le **Sprint 1** autour du socle applicatif Laravel :
- Initialiser le squelette Laravel et la connexion MySQL.
- Mettre en place l'architecture en deux couches (Contrôleur mince vers Classe Service).
- Implémenter la première tranche verticale de consultation d'un article (`/articles/{id}`) avec gestion de l'erreur 404 et tests automatisés.

---

# Méthode de travail

## La méthode SCRUM

La méthodologie Scrum permet de gérer le développement du Blog des Lauréats de manière flexible et progressive. Le projet est découpé en sprints, puis les fonctionnalités sont priorisées, réalisées, vérifiées et intégrées selon les résultats obtenus.

![Méthodologie Scrum](../assets/scrum.png)

*Figure 3 : La méthode SCRUM*

**Principe Scrum :**

- **Transparence** : visibilité complète sur les tâches, les objectifs et l'avancement du projet pour toute l'équipe.
- **Inspection** : évaluation régulière à la fin de chaque sprint afin d'identifier les erreurs, les blocages et les axes d'amélioration.
- **Adaptation** : ajustement du plan de travail en fonction des retours et des résultats obtenus lors des sprints.

**Organisation du projet en sprints :**

### Sprint 1 : initialisation et première fonctionnalité

Le Sprint 1 comprend l'initialisation du dépôt, la configuration de l'environnement, le cadrage du projet, la modélisation fonctionnelle, la gestion du backlog et l'implémentation de la consultation détaillée d'un article.

L'architecture retenue pour cette première fonctionnalité sépare un contrôleur Laravel mince d'une classe Service contenant la logique de récupération de l'article. Une vue Blade présente les informations et une réponse HTTP adaptée est affichée lorsque l'article n'existe pas.

---

# Design thinking

Ainsi, l'adoption de Scrum permet d'assurer une organisation progressive du travail autour du Blog des Lauréats. La collaboration, les revues de sprint et les ajustements réguliers servent à maintenir l'application alignée avec les besoins de ses utilisateurs.

## Design thinking

Le Design Thinking est une approche de résolution de problèmes centrée sur l’humain. Elle vise à comprendre en profondeur les besoins réels des utilisateurs afin de concevoir des solutions innovantes, utiles et adaptées. Cette méthode est largement utilisée dans les domaines du design, de la technologie, de l’éducation et de l’innovation pour répondre à des problématiques complexes.

![Design Thinking](../assets/design_thinking.jpg)

*Figure : Méthodologie Design Thinking*

Le Design Thinking est particulièrement utilisé pour :

- Encourager la créativité et l’innovation dans la conception de solutions ;
- Proposer des réponses réellement adaptées aux besoins des utilisateurs ;
- Favoriser la collaboration entre différentes équipes de travail ;
- Résoudre des problèmes complexes ou mal définis de manière structurée.

## Les étapes du Design Thinking

Le processus du Design Thinking se compose de plusieurs étapes essentielles :

- **Empathie (Empathize)** : cette étape consiste à comprendre l’utilisateur en l’observant, en l’interrogeant et en analysant son comportement. L’objectif est d’identifier ses besoins, ses attentes et ses difficultés réelles.
- **Définition du problème (Define)** : elle permet de regrouper les informations collectées afin de formuler un problème clair et centré sur l’utilisateur, souvent exprimé sous forme de question comme : « Comment pourrions-nous améliorer… ? »
- **Idéation (Ideate)** : cette phase consiste à générer un maximum d’idées possibles sans jugement, en utilisant des techniques comme le brainstorming ou le mind mapping afin de stimuler la créativité.
- **Prototype** : elle consiste à créer une version simplifiée de la solution proposée (maquette, interface ou modèle) afin de tester rapidement les idées.
- **Test** : cette dernière étape permet de tester le prototype auprès des utilisateurs, de recueillir leurs retours et d’améliorer la solution en fonction des résultats obtenus.

Le Design Thinking est donc une méthode structurée et flexible qui permet de transformer une idée en solution concrète en mettant toujours l’utilisateur au centre du processus.

---

# Planification

---

# Carte d'empathie
## Persona

## Apprenant

- **Voit** : des articles techniques, des témoignages et les parcours des lauréats.
- **Entend** : les conseils des formateurs et les expériences de professionnels ayant terminé la formation.
- **Pense** : aux compétences nécessaires pour réussir sa formation et son insertion professionnelle.
- **Ressent** : le besoin d'exemples concrets, clairs et inspirants.

## Lauréat

- **Voit** : une plateforme permettant de présenter ses réalisations.
- **Entend** : l'intérêt des apprenants et des recruteurs pour son parcours.
- **Pense** : à transmettre une expérience professionnelle utile.
- **Ressent** : le besoin d'une interface simple pour publier ses articles.

## Formateur

- **Voit** : les ressources utilisées pour accompagner les apprenants.
- **Pense** : à la qualité pédagogique et à la pertinence des contenus.
- **Ressent** : le besoin de pouvoir orienter les apprenants vers des témoignages adaptés.

## Recruteur

- **Voit** : les parcours, compétences et expériences des lauréats.
- **Pense** : à l'adéquation du profil avec ses besoins professionnels.
- **Ressent** : le besoin d'informations fiables et faciles à consulter.

---

# Définition du problème

Les expériences des lauréats ne sont pas suffisamment centralisées et faciles à consulter. Les apprenants doivent pouvoir s'inspirer de parcours réels, les formateurs doivent disposer de références professionnelles pertinentes, et les recruteurs doivent pouvoir évaluer rapidement les profils publiés.

Le Blog des Lauréats vise à résoudre ce problème en proposant une plateforme de publication et de consultation structurée autour de cinq acteurs : le lauréat, l'apprenant, le formateur, le recruteur et l'administrateur.

---

# Idéation

---

# Diagramme de cas d'utilisation

```mermaid
flowchart LR
    Laureat[Lauréat]
    Apprenant[Apprenant]
    Formateur[Formateur]
    Recruteur[Recruteur]
    Admin[Administrateur]

    UC1[Consulter les articles]
    UC2[Consulter le profil d'un lauréat]
    UC3[Rédiger et publier un article]
    UC4[Suivre les ressources pédagogiques]
    UC5[Évaluer les parcours professionnels]
    UC6[Gérer les utilisateurs]
    UC7[Gérer les articles]
    UC8[Gérer les catégories]

    Apprenant --> UC1
    Apprenant --> UC2
    Laureat --> UC1
    Laureat --> UC2
    Laureat --> UC3
    Formateur --> UC1
    Formateur --> UC2
    Formateur --> UC4
    Recruteur --> UC1
    Recruteur --> UC2
    Recruteur --> UC5
    Admin --> UC6
    Admin --> UC7
    Admin --> UC8
```

---

# Conception

---

# Diagramme de classes

---

# Maquettes

---

# Réalisation

---

# Interfaces

---

# Chapitre 2 : Conclusion

