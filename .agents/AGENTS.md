# AGENTS.md — Blog des Lauréats

## 1. Identité du projet

- **Projet :** Blog des Lauréats — plateforme web de publication et de consultation d'articles d'expérience, avec une application mobile de lecture seule.
- **Étudiant / Scrum Master / développeur :** Mohammed Yassir Mesbahi.
- **Product Owner / encadrant :** ES-SARRAJ Fouad.
- **Dépôt GitHub :** `mesbahimohammedyassirsolicode-star/blog-des-laureats`.
- **Branche Sprint 0 :** `sprint-0n1` (avec un zéro, pas `sprint-n01`, pas `sprint1`).
- **Contexte :** Solicode Tanger, communauté des lauréats.

## 2. Stack technique (ne pas changer sans accord du PO)

- Laravel 13, PHP 8.5, MySQL 8.0, Tailwind CSS v4, Preline UI, Alpine.js, Spatie RBAC, Sanctum, PHPUnit 12.
- Maquette : HTML5 + Tailwind CDN + Alpine.js uniquement. Preline sert de style et de classes uniquement, jamais de JavaScript Preline dans la maquette.
- Architecture : 2 couches strictes — logique métier dans des classes Service, contrôleurs HTTP courts.
- Approche Test-First : un test fonctionnel Laravel par route créée, avant toute validation de User Story. Exécuter `php artisan test` et `npm run build` avant de valider une story.

## 3. Sources réelles — les seules autorisées

- **Interviews du 13/11/2026, 8 personnes :** Zindine Hayani, Amzian Yasmine, Siham, Mestapha, Rajae, Mouad, Yasmine, Mariam.
- **Sources locales :** notes brutes (`lab/lab-product-backlog/persona.md`), synthèse d'empathie (`lab/lab-product-backlog/empathy.md`), diagramme de contexte (`lab/lab-product-backlog/diagramdecontext.mmd`, acteurs Administrateur / Lauréat / Visiteur), backlog local (`lab/lab-product-backlog/product-backlog.md`).
- **Documents de cadrage du dépôt :** `docs/cadrage/note-cadrage.md` et `docs/cadrage/stack-technique.md` sur la branche `sprint-0n1`.
- **Backlog :** 16 User Stories, 63 points (Must 9 stories / 40 pts, Should 5 / 15, Could 2 / 8). Épiques A Consulter/découvrir, B Publier, C Gérer/modérer, D Interagir/personnaliser. Sprint 1 proposé : 23 pts = US-01 (5) liste, US-02 (5) lecture, US-09 (8) publication, US-12 (5) modération ; Must restants 17 pts au Sprint 2.
- **Objectifs SMART de la note de cadrage — ce sont des objectifs, pas des résultats :** au moins 50 articles au premier trimestre, chargement d'un article < 300 ms, 100 % responsive, 100 % des articles publiés lisibles sur mobile.

## 4. Règles dures — non négociables

- **Ne jamais inventer** de date, de lien, de QR code, de prix, de client, de résultat de test, de validation, de décision GO, de citation, d'âge, de métier, de nom de famille ou de profil LinkedIn/GitHub.
- **Tout ce qui n'est pas confirmé est marqué [À CONFIRMER] ou [À VÉRIFIER]** et ne compte pas comme un livrable validé.
- **Contenu du dépôt enseignant interdit :** les personas Youssef, Sara et Karim, « 10 entretiens », « 30+ lauréats » et tout chiffre du dépôt enseignant ne sont PAS les faits de Yaasir. Ne jamais les réutiliser.
- **US-05 « filter by age » (Yasmine) :** sens non confirmé. Interprétation de travail : filtrer par date / ancienneté de l'article. Confirmer avec Yasmine avant de développer US-05.
- **Guide d'entretien du 13/11/2026 :** manquant. Si Yaasir le fournit, l'ajouter ; sinon le signaler comme manquant, ne pas le reconstituer.
- **Ne jamais pousser sur GitHub sans l'approbation explicite de Yaasir.** Écrire d'abord dans un dossier de staging, montrer, puis pousser seulement après son accord.
- **Ne jamais affirmer un GO, un test réussi ou une validation sans l'avoir exécuté ou tenu réellement.**

## 5. Format des documents

- Langue : français. Encodage : UTF-8. Moins de 150 lignes par document Markdown.
- Pas de tableau Markdown, pas de case à cocher, liens relatifs uniquement.
- Chaque besoin est tracé vers une personne interviewée nommée ou vers un rôle du diagramme de contexte ; sinon, marquer [À CONFIRMER].

## 6. Ce que « fini » veut dire (Definition of Done, Sprint 0)

- Les 13 livrables listés dans la skill `sprint0-build` existent sur la branche `sprint-0n1` et respectent le format ci-dessus.
- La maquette `docs/conception/maquettes/index.html` fonctionne sans erreur console sur mobile, tablette et desktop, et passe le protocole de 5 tests (voir skill `sprint0-maquette`).
- Le socle Hello World Laravel 13 connecté à MySQL est validé par `php artisan test` qui passe réellement.
- La Review 0 est tenue avec le PO Fouad et le GO / No-GO est consigné dans `sprints/pv-review-0.md`.

## 7. Ce qui reste ouvert (au 11/12/2026)

- **Review 0 :** pas encore tenue. `sprints/pv-review-0.md` et `sprints/retrospective-0.md` sont des BROUILLONS à compléter lors des cérémonies, jamais avant.
- **Hello World Laravel 13 + MySQL + `php artisan test` :** pas livré. Marqué [À VÉRIFIER] dans `sprints/sprint-0.md` et dans le PV.
- **US-05 :** sens à confirmer avec Yasmine.
- **Guide d'entretien du 13/11/2026 :** manquant.
- **Chapitres 03 et 04 du rapport** (`rapport/chapitres/`) contiennent encore l'ancien récit (chiffres différents) : seul le chapitre 05 a été corrigé. Les corriger si le rapport est rouvert.
- **Sprint 1 :** démarre uniquement après un GO prononcé en Review 0.

## 8. Skills disponibles — 16 au total

### 8.1. Skills spécifiques au Sprint 0 (5)

- `sprint0-audit` — auditer l'état du Sprint 0 sur le dépôt et la branche.
- `sprint0-build` — construire les 13 livrables manquants du Sprint 0.
- `sprint0-maquette` — construire, vérifier et corriger la maquette d'accueil.
- `sprint1-laravel` — socle Laravel 13 puis Sprint 1 (23 pts), après GO uniquement.
- `review0` — préparer et consigner la Review 0 et la rétrospective 0.

### 8.2. Skills du cycle de vie complet (10)

- `init-depot` — initialiser ou mettre en conformité le dépôt Git et le README.
- `design-thinking-definition` — vision produit et POV, à partir des 8 interviews réelles uniquement.
- `scrum-sprint-planning` — planifier un sprint (Sprint 1 : 23 pts), tâches de moins de 8 heures, après GO uniquement.
- `scrum-sprint-retrospective` — animer et consigner la rétrospective, avec actions mesurables.
- `architecture-logicielle` — architecture en 2 couches, schéma `erDiagram`, ADR.
- `modelisation-uml` — diagramme de contexte, cas d'usage et diagramme de classes, tracés vers le backlog.
- `db-migration` — migrations, modèles Eloquent, Enums, factories, seeders, MySQL 8.0.
- `dev` — skill master : orchestre un incrément Laravel 13 sous TDD, délègue à `db-migration`, `dev-back-end` et `dev-front-end`.
- `dev-back-end` — contrôleurs minces, FormRequest, Services, Policies, Gates, API Sanctum `/api/v1/*`.
- `dev-front-end` — vues Blade, Tailwind v4, Preline UI, Alpine.js, responsive et mode sombre.

### 8.3. Skill transversale (1)

- `marp` — créer et mettre en forme des présentations Marp avec une page de garde, un plan clair et le style visuel Solicode (version 1.0.0).
- Logos de présentation : `.agents/skills/marp/assets/ofppt-logo.png` et `.agents/skills/marp/assets/solicode-logo.png`.

### 8.4. Comment choisir

- Choisir la skill d'après sa description, pas d'après son nom. Les exemples de sortie attendue sont dans `.agents/skills/sprint0-build/resources/examples/`.
- Les 5 skills du Sprint 0 couvrent déjà, en forme spécifique au projet, le cadrage, l'empathie, le prototypage, le backlog et la Review 0. Les 10 skills du cycle de vie les complètent, sans les dupliquer.
- Forme des skills (modèle enseignant, v2) : chaque `SKILL.md` est un routeur (Mission, Déclenchement, Missions Disponibles, Règles Obligatoires, version 1.0.0). Les instructions pas-à-pas vivent dans `missions/` sous chaque skill. Appel par commande slash : `/sprint0-audit`, `/sprint0-build`, `/sprint0-maquette`, `/sprint1-laravel`, `/review0`, `/init-depot`, `/design-thinking-definition`, `/scrum-sprint-planning`, `/scrum-sprint-retrospective`, `/architecture-logicielle`, `/modelisation-uml`, `/db-migration`, `/dev`, `/dev-back-end`, `/dev-front-end`, `/marp`.
- À la fin de chaque réponse, afficher la liste des skills mobilisés et leur version (règle 02).
