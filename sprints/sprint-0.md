# Feuille d'Engagement : Sprint 0 — Cadrage, Design Macro et Maquette d'Accueil

## 1. Fiche d'Identification du Sprint 0
- **Sprint :** Sprint 0 — Cadrage, Design Macro et Maquette d'Accueil.
- **Timebox :** 10 jours ouvrés (80 heures indicatives).
- **Sprint Goal :** Valider le cadrage, la stack Laravel 13 / MySQL, le backlog MoSCoW, l'UI Kit et la maquette d'accueil (jalon Go/No-Go en Review 0).
- **Équipe et rôles :**
  - **Product Owner :** ES-SARRAJ Fouad, représentant métier et encadrement pédagogique.
  - **Scrum Master :** Mohammed Yassir Mesbahi, facilitateur du cadre agile.
  - **Équipe de Développement :** Mohammed Yassir Mesbahi, développeur.
- **Capacité :** 80 heures (phase de cadrage et prototypage, sans code backend métier livré dans ce lot).
- **Statut :** Livrables prêts pour la Review 0 — décision GO/No-GO pas encore prononcée.

## 2. Périmètre Sélectionné (Sprint 0)
- **Cadrage et socle technique :** initialisation du dépôt, structure du projet, note de cadrage et stack technique (Laravel 13, MySQL, Tailwind CSS, Preline UI, Alpine.js).
- **Empathie et vision :** carte d'empathie, fiches personas, Point of View (POV) et vision produit, à partir des 8 interviews du 13/11/2026.
- **Backlog et design :** Product Backlog ordonné MoSCoW (16 stories, 63 points), UI Kit Preline UI et User Flow, maquette HTML/CSS/Alpine.js de la page d'accueil.
- **Périmètre confirmé :** plateforme web et application mobile de lecture, selon la note de cadrage.
- **Hors périmètre de ce sprint :** le code backend métier et la page d'article réelle, qui relèvent du Sprint 1.

## 3. Découpage en Tâches Techniques (Granularité <= 8h)
- **T0.1 — Dépôt, guide et socle technique (4h) :** configurer la structure docs/, sprints/, scrum/ et rédiger le guide du dépôt.
- **T0.1, suite :** le socle Hello World Laravel 13 connecté à MySQL et validé par `php artisan test` reste à livrer et à valider en Review 0 [À VÉRIFIER — aucun code Laravel n'est livré dans ce lot de fichiers].
- **T0.2 — Note de cadrage SMART et stack technique (4h) :** rédiger [docs/cadrage/note-cadrage.md](../docs/cadrage/note-cadrage.md) et [docs/cadrage/stack-technique.md](../docs/cadrage/stack-technique.md).
- **T0.3 — Empathie et Personas (6h) :** rédiger [docs/analyse/empathie.md](../docs/analyse/empathie.md) et [docs/analyse/personas.md](../docs/analyse/personas.md) à partir des 8 interviews du 13/11/2026.
- **T0.4 — Vision Produit et Product Backlog MoSCoW (6h) :** rédiger [docs/produit/vision-produit.md](../docs/produit/vision-produit.md) et [scrum/product-backlog.md](../scrum/product-backlog.md).
- **T0.5 — UI Kit, User Flow et Maquette interactive (8h) :** rédiger [docs/conception/ui-kit.md](../docs/conception/ui-kit.md), [docs/conception/user-flow.md](../docs/conception/user-flow.md) et [docs/conception/maquettes-sprint-1.md](../docs/conception/maquettes-sprint-1.md), et coder [docs/conception/maquettes/index.html](../docs/conception/maquettes/index.html).
- **T0.6 — Revue Go/No-Go et Rétrospective 0 (4h) :** préparer le protocole de test de la maquette, le [procès-verbal de Review 0](./pv-review-0.md) et la [rétrospective 0](./retrospective-0.md), à compléter lors des cérémonies.

## 4. Definition of Done (DoD) du Sprint 0
- Tous les documents respectent le format Markdown UTF-8, sans tableau ni case à cocher, avec des liens relatifs stricts et moins de 150 lignes par document.
- La maquette HTML/Tailwind/Alpine.js fonctionne sur mobile, tablette et desktop sans erreur console.
- Le Product Backlog MoSCoW est construit à partir des interviews réelles du 13/11/2026 et reste à valider par le Product Owner.
- La décision Go/No-Go et les engagements d'amélioration continue sont consignés dans le procès-verbal de Review 0 et la rétrospective 0.

## 5. Risques et Mitigation
- **Risque de dérive de périmètre (Scope Creep) :** maintenir la liste In-Scope / Out-of-Scope de la note de cadrage ; toute fonction hors périmètre est reportée, pas ajoutée en cours de sprint.
- **Risque lié au périmètre mobile :** l'application mobile de lecture fait partie du périmètre de la note de cadrage ; son périmètre exact doit être confirmé avec le Product Owner pour éviter d'étendre le Sprint 0 au-delà de la maquette d'accueil.
- **Risque de données non vérifiées :** ne présenter comme faits que les besoins tracés vers les 8 interviews du 13/11/2026 ; tout le reste est marqué [À CONFIRMER] et ne compte pas comme un livrable validé.
- **Risque de validation reportée :** sans Review 0 tenue, aucune décision GO ne peut être prononcée ; le Sprint 1 ne démarre qu'après la décision du Product Owner.

## Documents associés
- [Note de cadrage](../docs/cadrage/note-cadrage.md)
- [Product Backlog](../scrum/product-backlog.md)
- [Procès-verbal de Review 0](./pv-review-0.md)
- [Rétrospective 0](./retrospective-0.md)
