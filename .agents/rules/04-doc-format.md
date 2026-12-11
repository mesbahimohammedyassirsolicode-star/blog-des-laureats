---
trigger: always_on
---

# Règle 04 — Qualité : standards universels des livrables et Definition of Done (DoD)

## 1. Exigences techniques communes

- Encodage strict : UTF-8 sans BOM obligatoire sur 100 % des fichiers créés ou modifiés.
- Zéro tableau dans les documents du dépôt : les fichiers Markdown utilisent exclusivement des listes hiérarchisées à puces (`- `).
- Interdiction de commit et de push autonomes : aucun commit ou push Git autonome sans validation préalable de Yaasir (règle 02).
- Interdiction des cases à cocher (`- [ ]`, `- [x]`) : proscrites dans toutes les règles, compétences et documentations. Utiliser exclusivement des puces standards (`- `).
- Portabilité universelle pure : 100 % des liens inter-documents sont formulés en chemins relatifs stricts (`./`, `../`). Aucun protocole absolu (`file:///`, `C:`, `D:`).
- Compacité : moins de 150 lignes par document Markdown du dépôt.

## 2. Conformité au skill mobilisé

- Chaque agent réalise sa mission en appliquant la méthode pas-à-pas et les gabarits définis dans la mission (`missions/`) du skill mobilisé.
- La structure et la complétude des livrables doivent satisfaire aux critères de la Definition of Done propre au skill mobilisé.
- Un seul livrable officiel par mission. Pas de doublon, pas de variante non demandée.

## 3. Critères d'acceptation globaux (DoD)

- Mise à jour de la carte des livrables : après chaque création, renommage ou suppression de livrable, mettre à jour `.agents/resources/organisation-livrables.md`.
- Consolidation des livrables : les livrables sont déposés et structurés conformément à la carte des livrables (voir [organisation-livrables.md](../resources/organisation-livrables.md)).
- Gestion de version et commits : respect strict de la stratégie de branches (voir [gitflow-sprint-0n1.md](../resources/gitflow-sprint-0n1.md)), sans aucun commit ou push automatique autonome (règle 02).
- Traçabilité : chaque besoin est tracé vers une personne interviewée nommée (parmi les 8 du 13/11/2026) ou vers un rôle du diagramme de contexte (Administrateur / Lauréat / Visiteur). Tout le reste est marqué [À CONFIRMER] ou [À VÉRIFIER].
- Zéro régression : 100 % des tests applicatifs (`php artisan test`, `npm run build`) passent avec 0 erreur bloquante avant toute validation de User Story.

## 4. Vérification avant de livrer

- Compter les lignes de chaque fichier (moins de 150).
- Rechercher les chaînes interdites : tableau (`|` en début de ligne de tableau), case à cocher (`- [ ]`), lien absolu (`http` non justifié par une source réelle), chaînes du dépôt enseignant (Youssef, Sara Benjelloun, Karim Mansouri, « 10 entretiens », « 30+ Lauréats »).
- Si un document dépasse 150 lignes, le découper, pas le compresser en supprimant des faits.
