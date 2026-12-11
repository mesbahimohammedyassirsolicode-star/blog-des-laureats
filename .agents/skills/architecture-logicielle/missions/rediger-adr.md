# Mission : rediger-adr

## But

Rédiger un ADR standard pour chaque choix technique structurant du Blog des Lauréats.

## Garde-fou — à vérifier en premier

1. Un ADR consigne une décision déjà prise ou proposée, pas une décision inventée. Si la décision n'est pas prise, le statut est « Proposé ».
2. Le point Spatie RBAC contre RBAC natif Laravel reste [À CONFIRMER avec l'encadrant] : ne pas le trancher dans un ADR sans décision explicite de Yaasir et de Fouad.

## Entrées

- Choix structurant à consigner (stack, architecture 2 couches, RBAC, API, tests).
- Dossier : `docs/architecture/adr-XX-*.md`.

## Étapes

1. Nommer l'ADR avec le numéro suivant : `adr-XX-titre-court.md`.
2. Rédiger au format standard : titre, statut (Proposé / Accepté / Remplacé), contexte, décision, conséquences.
3. Contexte : expliquer le problème en phrases courtes, avec les faits réels du projet.
4. Décision : écrire le choix en une phrase claire, avec sa justification.
5. Conséquences : lister les impacts positifs et négatifs, y compris sur les tests.
6. Mettre à jour `docs/architecture/architecture-initiale.md` avec le lien vers le nouvel ADR.

## Vérification

- L'ADR fait moins de 150 lignes, sans tableau ni case à cocher.
- Le statut reflète la réalité : pas d'ADR « Accepté » pour une décision non prise.
