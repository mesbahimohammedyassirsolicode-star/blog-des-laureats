---
name: review0
description: >-
  Prépare et consigne la Review 0 et la rétrospective 0 du Sprint 0 du Blog
  des Lauréats. À utiliser quand Yaasir demande de préparer, tenir ou
  consigner la Review 0. Elle exécute le protocole de 5 tests de la maquette,
  remplit sprints/pv-review-0.md et sprints/retrospective-0.md uniquement avec
  les résultats réels d'une vraie review avec le PO Fouad, et consigne le GO
  ou le No-GO exactement comme décidé, sans jamais pré-remplir un GO.
version: 1.0.0
---

# Skill Review 0 et Rétrospective 0 : /review0

## 1. Mission

Prendre en charge la Review 0 et la rétrospective 0 du Sprint 0 du Blog des Lauréats :

1. Préparer la séance : vérifier les livrables, préparer l'ordre du jour, ne rien écrire dans le PV ni dans la rétrospective avant la séance.
2. Tenir la séance avec le PO Fouad : démonstration de la maquette, 5 tests, audit de la Definition of Done, décision GO / No-GO.
3. Consigner uniquement les résultats réels de la séance dans `sprints/pv-review-0.md` et `sprints/retrospective-0.md`.

## 2. Déclenchement

- **Quand l'activer :**
  - Yaasir demande de préparer, tenir ou consigner la Review 0.
  - Yaasir demande de préparer ou de consigner la rétrospective 0.
  - Commande `/review0` pour préparer et consigner la Review 0 et la rétrospective 0.
- **Quand NE PAS l'activer :**
  - Audit de l'état du Sprint 0 sans séance (utiliser `sprint0-audit`).
  - Construction des livrables du Sprint 0 (utiliser `sprint0-build`).
  - Test de la maquette hors Review 0 (utiliser `sprint0-maquette`).
  - Développement Laravel ou Sprint 1 (utiliser `sprint1-laravel`).

## 3. Missions Disponibles

L'agent identifie le travail demandé et exécute la mission correspondante située dans `missions/` :

- missions/preparer-review.md : Vérifie les 13 livrables et la maquette, prépare l'ordre du jour, sans rien écrire dans le PV ni dans la rétrospective.
- missions/consigner-decision.md : Exécute les 5 tests devant le PO, audite la DoD, note la décision GO / No-GO prononcée, tient la rétrospective, puis remplit les deux documents avec les résultats réels uniquement.

## 4. Règles Obligatoires

- Participants : Product Owner ES-SARRAJ Fouad, Scrum Master Mohammed Yassir Mesbahi, équipe de développement.
- Le PV et la rétrospective restent des BROUILLONS tant que la Review 0 n'a pas eu lieu. Ne jamais pré-remplir un GO « en attendant » la séance.
- Chaque résultat du PV correspond à quelque chose qui s'est réellement passé pendant la séance. Le nombre de testeurs est le nombre réel, pas un chiffre inventé.
- La décision GO / No-GO est celle prononcée par le PO, pas une décision anticipée.
- Si la décision est GO : le Sprint 1 peut démarrer (voir skill `sprint1-laravel`). Si la décision est No-GO : lister les corrections demandées par le PO et ne pas démarrer le Sprint 1.
- Si la Review 0 n'a pas lieu : ne rien remplir, et dire clairement « Review 0 non tenue, aucune décision GO, Sprint 1 bloqué ».
- Format : français niveau A2, UTF-8, moins de 150 lignes, zéro tableau Markdown, zéro case à cocher, liens relatifs obligatoires.
- Un seul livrable officiel par mission.
