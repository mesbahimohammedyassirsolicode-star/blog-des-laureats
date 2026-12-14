---
marp: true
theme: default
paginate: true
size: 16:9
header: "Solicode — Vision Produit & Besoins"
footer: "Projet Technique individuel — Gestion de restaurant"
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
## Gestion de restaurant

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

Le projet consiste à créer une application web de gestion de restaurant.

- Gestion du menu et des plats.
- Enregistrement et suivi des commandes.
- Gestion des tables.
- Suivi des stocks.

Les règles précises du restaurant restent à confirmer avec le responsable du projet.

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

Le gérant d'un restaurant a besoin d'un outil centralisé pour gérer le menu,
les commandes, les tables et les stocks.

Une application web lui permet de retrouver et de mettre à jour ces
informations au même endroit.

---

## Product Goal

Créer une application web qui aide le personnel du restaurant à organiser le
menu, enregistrer les commandes, gérer les tables et suivre les quantités en
stock.

---

## User Stories

### US01 — Consulter le menu

**En tant que membre du personnel, je veux consulter les plats et leurs prix
afin de connaître le menu proposé.**

**Critères d'acceptation :**

1. La liste affiche le nom et le prix de chaque plat disponible.
2. Les plats indisponibles ne sont pas présentés comme disponibles.
3. Un message s'affiche si aucun plat n'est enregistré.

---

## User Stories — suite (1/3)

### US02 — Enregistrer une commande

**En tant que membre du personnel, je veux enregistrer une commande avec les
plats et leurs quantités afin de transmettre correctement la demande en cuisine.**

**Critères d'acceptation :**

1. Une commande contient au moins un plat et une quantité positive pour chaque plat.
2. Le total correspond à la somme des prix des plats multipliés par leurs quantités.
3. Après l'enregistrement, la commande apparaît dans la liste des commandes.

---

## User Stories — suite (2/3)

### US03 — Gérer les tables

**En tant que membre du personnel, je veux associer une commande à une table
afin de savoir où elle doit être servie.**

**Critères d'acceptation :**

1. Le formulaire propose les tables enregistrées et disponibles.
2. Une commande enregistrée affiche le numéro de sa table.
3. Un message clair s'affiche si aucune table n'est disponible.

---

## User Stories — suite (3/3)

### US04 — Suivre les stocks

**En tant que gérant, je veux consulter et mettre à jour les quantités en
stock afin de suivre les produits disponibles.**

**Critères d'acceptation :**

1. La liste affiche le nom et la quantité de chaque produit enregistré.
2. Après une mise à jour, la nouvelle quantité est affichée.
3. Une quantité négative est refusée avec un message d'erreur.

---

## Acteurs du projet

| Acteur proposé | Besoin principal |
|---|---|
| **Gérant** | Organiser le menu et suivre les stocks |
| **Personnel de salle** | Consulter le menu, enregistrer les commandes et choisir une table |
| **Personnel de cuisine** | Consulter les commandes à préparer |

Les rôles exacts et les droits d'accès sont à confirmer avec le responsable du projet.

---

## Périmètre du MVP

**Inclus dans la première version :**

- Consulter les plats et leurs prix.
- Enregistrer une commande et calculer son total.
- Associer une commande à une table.
- Consulter et mettre à jour les quantités en stock.

**À préciser avant le développement :**

- Les règles exactes de disponibilité des tables.
- Les produits utilisés et leur lien avec les plats.
- Les rôles et les autorisations de chaque utilisateur.

---

<!-- _class: dark -->

## Conclusion

- Le **POV** décrit le besoin du gérant et du personnel du restaurant.
- Le **Product Goal** fixe le cap : organiser le menu, les commandes, les tables et les stocks.
- Les **User Stories** décrivent les besoins avec des critères vérifiables.
- Le **MVP** commence par les fonctions essentielles de ces quatre domaines.
