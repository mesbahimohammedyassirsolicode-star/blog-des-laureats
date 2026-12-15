# Sprint 0 — Cadrage et maquette de la page d'accueil

## Contexte
- Projet : Blog des Lauréats (Solicode Tanger).
- Sprint : Sprint 0 — Cadrage et maquette de la page d'accueil.
- Durée prévue : 10 jours ouvrés.
- Product Owner (formateur) : ES-SARRAJ Fouad.
- Scrum Master / développement : Mohammed Yassir Mesbahi.
- Point de départ : [Product Backlog initial](../scrum/product-backlog.md), à confirmer avec le Product Owner.

## But du sprint
Mettre le projet sur de bons rails avant de coder les fonctionnalités : clarifier les besoins, concevoir la maquette de la page d'accueil et préparer un environnement Laravel opérationnel.

## Étapes prévues

**1. Préparer le cadre du projet**
- Créer le dépôt Git et organiser les dossiers du projet (`docs/`, `scrum/`, `sprints/`, `src/`).
- Rédiger les documents de départ (cadrage, stack technique) et installer les outils de travail.

**2. Comprendre les utilisateurs et cadrer les fonctionnalités**
- S'appuyer sur les 8 interviews du 13/11/2026 ([carte d'empathie](../docs/analyse/empathie.md), [personas](../docs/analyse/personas.md)).
- Écrire la vision produit et organiser le [Product Backlog](../scrum/product-backlog.md) par priorité (MoSCoW).

**3. Concevoir la maquette de la page d'accueil**
- Définir l'identité visuelle et le parcours utilisateur ([UI Kit](../docs/conception/ui-kit.md), [user-flow](../docs/conception/user-flow.md)).
- Produire une maquette interactive de l'accueil ([maquettes/index.html](../docs/conception/maquettes/index.html)), lisible sur ordinateur, tablette et mobile.

**4. Installer l'environnement technique**
- Installer Laravel 13 avec MySQL dans `src/`.
- Vérifier une première page de test (Hello World) et lancer le test automatique (`php artisan test`).

## Quand le Sprint 0 est terminé (Definition of Done)
- Le dépôt Git est structuré et la documentation de départ est disponible.
- Les besoins utilisateurs et les fonctionnalités principales sont décrits dans le backlog.
- La maquette d'accueil s'affiche correctement dans un navigateur, s'adapte au mobile et au desktop, et a été vérifiée avec le protocole prévu.
- L'environnement Laravel 13 + MySQL fonctionne, avec une page de test et un test automatique qui passe sans erreur.
- Les supports de Review 0 et de rétrospective sont prêts : [pv-review-0.md](./pv-review-0.md), [retrospective-0.md](./retrospective-0.md).
- Cette fiche est relue et validée avec le formateur (Product Owner) ES-SARRAJ Fouad.

## Validation
La décision GO / No-GO pour démarrer le Sprint 1 sera prise seulement après une vraie Review 0 avec le Product Owner et consignée dans [pv-review-0.md](./pv-review-0.md).