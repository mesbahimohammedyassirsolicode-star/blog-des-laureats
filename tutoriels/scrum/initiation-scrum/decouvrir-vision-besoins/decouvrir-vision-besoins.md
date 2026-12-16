---
marp: true
theme: default
paginate: true
size: 16:9
header: "Solicode — Vision Produit & Besoins"
footer: "Blog des Lauréats"
style: |
  @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Space+Grotesk:wght@500;600;700&display=swap');
  :root { --ink: #10243e; --blue: #0866c6; --aqua: #00a9b7; --lime: #c8e93a; --paper: #f6f9fc; --muted: #64748b; }
  section { font-family: 'DM Sans', Arial, sans-serif; color: var(--ink); background: var(--paper); padding: 54px 70px 50px; font-size: 24px; line-height: 1.35; }
  h1, h2, h3 { font-family: 'Space Grotesk', Arial, sans-serif; color: var(--ink); }
  h1 { font-size: 54px; letter-spacing: -1.8px; margin: 0 0 12px; }
  h2 { font-size: 36px; letter-spacing: -1px; margin: 0 0 25px; }
  h3 { font-size: 23px; margin: 0 0 9px; color: var(--blue); }
  h2::after { content: ''; display: block; width: 56px; height: 5px; margin-top: 11px; background: var(--lime); border-radius: 4px; }
  p, li { font-size: 23px; }
  ul { padding-left: 1.15em; }
  li { margin: 9px 0; }
  strong { color: var(--blue); }
  table { width: 100%; border-collapse: separate; border-spacing: 0; overflow: hidden; border-radius: 12px; font-size: 20px; }
  th { background: var(--blue); color: white; padding: 12px 16px; text-align: left; }
  td { padding: 13px 16px; background: white; border-bottom: 2px solid var(--paper); }
  tr:last-child td { border-bottom: 0; }
  code { font-size: 17px; }
  a { color: var(--blue); }
  section::after { color: var(--blue); font-weight: 700; }
  section.title { color: white; background: linear-gradient(125deg, #06264a 0%, #0866c6 62%, #00a9b7 100%); }
  section.title h1, section.title h2, section.title strong { color: white; }
  section.title h2::after { background: var(--lime); }
  section.title::before { content: ''; position: absolute; width: 520px; height: 520px; border: 70px solid rgba(200,233,58,.22); border-radius: 50%; right: -210px; top: -260px; }
  section.dark { color: #eef7ff; background: #10243e; }
  section.dark h1, section.dark h2, section.dark h3, section.dark strong { color: white; }
  section.dark h2::after { background: var(--lime); }
  section.dark td { color: var(--ink); }
  .logos { position: absolute; top: 44px; right: 65px; display: flex; gap: 18px; align-items: center; }
  .logos img { height: 46px; max-width: 130px; object-fit: contain; }
---

<!-- _class: title -->

<div class="logos"><img src="../../../../.agents/skills/marp/assets/ofppt-logo.png" alt="Logo OFPPT"><img src="../../../../.agents/skills/marp/assets/solicode-logo.png" alt="Logo Solicode"></div>

# Projet Technique
## Blog des Lauréats

**Étudiant :** Mohammed Yassir Mesbahi  
**Encadrant :** ES-SARRAJ Fouad  
**Établissement :** Solicode Tanger  

---

## Plan

1. Introduction et périmètre
2. Définitions
3. POV et Product Goal
4. User Stories et MVP

---

## Introduction et périmètre

Le projet consiste à créer une plateforme web de publication et de consultation d'articles d'expérience.

- Lecture des articles publiés.
- Recherche et filtres par catégorie et niveau.
- Profils des lauréats et annuaire.
- Publication, modération et administration.

Les règles finales restent à confirmer avec le responsable du projet.

---

## Définitions

- **POV (Point of View)** : décrit un utilisateur, son problème, son besoin et la raison de ce besoin.
- **Product Goal** : présente l'objectif principal du produit et la valeur qu'il apporte.
- **User Story** : décrit une fonctionnalité du point de vue de l'utilisateur.
- **Critère d'acceptation** : indique un résultat observable qui permet de vérifier une User Story.

Une bonne User Story suit les critères **INVEST** :

- **I — Independent** : indépendante des autres User Stories.
- **N — Negotiable** : peut être discutée et adaptée.
- **V — Valuable** : apporte une valeur à l'utilisateur.
- **E — Estimable** : peut être estimée par l'équipe.
- **S — Small** : assez limitée pour être réalisée.
- **T — Testable** : peut être vérifiée avec des critères d'acceptation.

---

## Format d'une User Story

> **En tant que** [utilisateur], **je veux** [fonctionnalité], **afin de** [bénéfice].

Cette formulation précise qui utilisera la fonctionnalité, ce que cette personne souhaite faire et le bénéfice attendu.

---

<!-- _class: dark -->

## POV — Le problème et le besoin

Les visiteurs ont besoin d'une interface simple pour trouver rapidement des
articles utiles et retrouver les anciennes publications.

Une plateforme centralisée leur permet de rechercher, filtrer et lire les
articles validés au même endroit.

---

## Product Goal

Créer une plateforme web qui permet aux visiteurs de consulter les articles,
aux lauréats de publier leurs expériences et aux administrateurs de modérer
les contenus.

---

## User Stories

### US-01 — Lire un article complet

**En tant que visiteur, je veux lire un article publié dans une mise en page
claire afin de comprendre l'expérience partagée par le lauréat.**

**Critères d'acceptation :**

1. L'article affiche son titre, son image si elle existe, son contenu et son auteur.
2. Un article non publié n'est pas accessible au public.
3. Un message clair s'affiche si le contenu demandé n'existe pas.

---

## User Stories — suite (1/3)

### US-02 — Voir les derniers articles

**En tant que visiteur, je veux voir les articles publiés les plus récents
afin de découvrir rapidement les nouveaux contenus.**

**Critères d'acceptation :**

1. L'accueil affiche les articles publiés du plus récent au plus ancien.
2. Les articles non publiés ne sont pas affichés.
3. Un état clair s'affiche si aucun article n'est publié.

---

## User Stories — suite (2/3)

### US-07 — Rechercher et filtrer

**En tant que visiteur, je veux rechercher des articles par mot-clé et
combiner les filtres afin de trouver rapidement un contenu précis.**

**Critères d'acceptation :**

1. Les résultats correspondent au mot-clé et aux filtres choisis.
2. Les résultats se mettent à jour sans rechargement complet.
3. Un message s'affiche lorsqu'aucun article ne correspond.

---

## User Stories — suite (3/3)

### US-05 — Rédiger un article

**En tant que lauréat connecté, je veux rédiger ou modifier un article avec
des tags afin de partager mon expérience.**

**Critères d'acceptation :**

1. Le lauréat peut enregistrer le titre, le contenu et les tags de son article.
2. Il ne peut pas modifier l'article d'un autre auteur.
3. Un article reste soumis à la validation avant publication.

---

## Acteurs du projet

| Acteur proposé | Besoin principal |
|---|---|
| **Visiteur** | Découvrir, rechercher et lire les articles |
| **Lauréat** | Publier son expérience et gérer son profil |
| **Administrateur** | Modérer les contenus et gérer les utilisateurs |

Les rôles exacts et les droits d'accès sont à confirmer avec le responsable du projet.

---

## Périmètre du MVP

**Inclus dans la première version :**

- Lire un article complet.
- Voir les derniers articles publiés.
- Rechercher et filtrer les articles.
- Rédiger un article et suivre sa validation.

**À préciser avant le développement :**

- Les filtres exacts disponibles pour chaque catégorie.
- Les champs détaillés du profil des lauréats.
- Les rôles et les autorisations de chaque utilisateur.

---

<!-- _class: dark -->

## Conclusion

- Le **POV** décrit le besoin des visiteurs, lauréats et administrateurs.
- Le **Product Goal** fixe le cap : publier, consulter, rechercher et modérer les articles.
- Les **User Stories** décrivent les besoins avec des critères vérifiables.
- Le **MVP** commence par les fonctions essentielles de lecture, recherche et publication.
