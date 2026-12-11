# Chapitre 5 : Validation en Sprint Review 0 et Clôture Agile — VERSION CORRIGÉE

Ce chapitre présente le protocole de validation du Sprint 0. Il remplace la version précédente, qui affirmait à tort qu'une Review 0 avait eu lieu et qu'un GO avait été prononcé.
La Review 0 n'a pas encore eu lieu, aucun test utilisateur n'a été réalisé et aucune décision GO/No-GO n'a été prononcée.

## 1. Ce qui a été livré en Sprint 0
- Cadrage : note de cadrage et stack technique (Laravel 13, MySQL, Tailwind CSS, Preline UI, Alpine.js).
- Analyse : carte d'empathie et fiches personas, construites à partir des 8 interviews du 13/11/2026 (Zindine Hayani, Amzian Yasmine, Siham, Mestapha, Rajae, Mouad, Yasmine, Mariam).
- Produit : vision produit et Product Backlog de 16 stories pour 63 points (Must 40, Should 15, Could 8).
- Conception : UI Kit, User Flow et maquette interactive de la page d'accueil, avec 6 articles d'exemple.
- Le socle Hello World Laravel 13 connecté à MySQL n'est pas livré dans ce lot de fichiers : il reste à valider en Review 0.

## 2. Protocole de la Sprint Review 0 (à venir)
- La revue se tiendra devant le Product Owner, ES-SARRAJ Fouad, avec la maquette [maquettes/index.html](../../docs/conception/maquettes/index.html).
- Scénario 1, navigation et Hero Section : affichage immédiat de la proposition de valeur.
- Scénario 2, filtrage réactif par catégorie et par niveau : clic sur les catégories et les niveaux, sans rechargement de page.
- Scénario 3, recherche textuelle : saisie de mots-clés dans la barre d'en-tête, filtrage instantané des cartes.
- Scénario 4, modale de lecture rapide : ouverture et fermeture fluides au clic sur une carte.
- Scénario 5, ergonomie mobile (375px) : passage en grille 1 colonne et ouverture du menu hamburger.
- Les résultats de ces 5 scénarios seront consignés dans le [procès-verbal de Review 0](../../sprints/pv-review-0.md), qui est pour l'instant un brouillon vide.

## 3. Tests d'utilisabilité et audit de la Definition of Done (à venir)
- Aucun utilisateur cible n'a testé la maquette à ce jour : le nombre de testeurs et leurs retours seront notés lors de la Review 0.
- Critères de la Definition of Done à vérifier lors de la review :
  - Documents en Markdown UTF-8, sans tableau ni case à cocher, avec des liens relatifs valides.
  - Chaque document d'ingénierie respecte la limite de 150 lignes.
  - Maquette HTML/CSS autonome, responsive, sans erreur console.
  - Contrastes conformes à la norme WCAG AA.
  - Product Backlog construit à partir des interviews réelles et validé par le Product Owner.
  - Socle technique et Hello World Laravel validés.
- Aucun de ces critères n'est déclaré conforme avant la Review 0.

## 4. Décision collégiale Go / No-Go : EN ATTENTE
- Décision : à prononcer lors de la Review 0 — ne pas considérer ce chapitre comme un GO.
- Aucune User Story n'est déclarée acceptée avant la Review 0.
- Le passage au Sprint 1 n'est autorisé que si le Product Owner prononce un GO lors de la séance.
- Sprint 1 proposé, à valider en Sprint Planning : US-01 (5 pts), US-02 (5 pts), US-09 (8 pts), US-12 (5 pts), soit 23 points.

## 5. Rétrospective 0 : à tenir
- La rétrospective 0 n'a pas encore eu lieu.
- Son bilan et son plan d'actions seront écrits dans [sprints/retrospective-0.md](../../sprints/retrospective-0.md), qui est pour l'instant un brouillon.
- Règles d'équipe retenues pour le Sprint 1 : architecture 2 couches stricte, approche Test-First pour chaque route créée, commits atomiques clairs.
- Point ouvert : le sens exact de « filter by age » demandé par Yasmine [À CONFIRMER avec Yasmine avant de développer l'US-05].
- Point ouvert : le guide des questions utilisées le 13/11/2026 n'est pas dans le repo [À COMPLÉTER si le guide existe].
