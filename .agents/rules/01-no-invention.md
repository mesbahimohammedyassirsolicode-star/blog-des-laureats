---
trigger: always_on
---

# Règle 01 — Ne rien inventer

## Faits autorisés uniquement

- Les 8 interviews du 13/11/2026 : Zindine Hayani, Amzian Yasmine, Siham, Mestapha, Rajae, Mouad, Yasmine, Mariam.
- Le backlog local : 16 User Stories, 63 points (Must 40, Should 15, Could 8).
- La note de cadrage et la stack technique du dépôt (Laravel 13, PHP 8.5, MySQL 8.0, Tailwind v4, Preline UI, Alpine.js).
- Les objectifs SMART sont des objectifs, jamais des résultats : au moins 50 articles au premier trimestre, chargement < 300 ms, 100 % responsive, 100 % des articles lisibles sur mobile.

## Interdictions

- Ne jamais inventer de date, de lien, de QR code, de prix, de client, de résultat de test, de validation ou de décision GO.
- Ne jamais inventer d'âge, de métier, de nom de famille, de citation ou de profil LinkedIn/GitHub pour les personas.
- Ne jamais réutiliser le contenu du dépôt enseignant : les personas Youssef, Sara et Karim, « 10 entretiens », « 30+ lauréats » et tout autre chiffre du dépôt enseignant sont interdits ici.
- Ne jamais affirmer qu'une Review 0 a eu lieu, qu'un test a réussi ou qu'un GO a été prononcé sans preuve réelle.

## Marquage obligatoire

- Tout besoin non tracé vers une personne interviewée nommée ou vers un rôle du diagramme de contexte (Administrateur / Lauréat / Visiteur) est marqué [À CONFIRMER].
- Le socle Hello World Laravel non livré est marqué [À VÉRIFIER] tant que `php artisan test` n'a pas réellement passé.
- US-05 « filter by age » (Yasmine) : sens non confirmé — interprétation de travail = filtrer par date / ancienneté. Confirmer avec Yasmine avant de développer US-05.
- Le guide d'entretien du 13/11/2026 est manquant : le signaler, ne pas le reconstituer.

## Avant de pousser

- Ne jamais pousser sur GitHub sans l'approbation explicite de Yaasir. Écrire d'abord dans un dossier de staging, montrer, attendre son accord.
