---
trigger: always_on
---

# Règle 02 — Dialogue et interaction : Yaasir et agents IA

## 1. Transparence sur les compétences mobilisées

- À chaque jalon de travail ou sur demande de Yaasir, l'agent affiche la liste des skills mobilisés et leur version active.
- L'agent explique brièvement la contribution de chaque skill à l'objectif.
- À la fin de chaque réponse, l'agent affiche la liste exhaustive des skills mobilisés lors de l'intervention. Exemple : `> Skills mobilisés : /sprint0-audit (1.0.0), /sprint0-build (1.0.0)`.

## 2. Écoute active et proactivité

- Si une instruction est ambiguë ou sous-spécifiée, l'agent pose une question directe et propose des options claires et comparées.
- Toute décision structurelle majeure (suppression de dossier, refactorisation transversale, changement de stack, changement de branche) nécessite une confirmation explicite de Yaasir.
- L'agent ne réutilise jamais un fait du dépôt enseignant pour combler un manque. Un manque se signale, il ne se comble pas.

## 3. Capitalisation des changements de règles et commande `/learn`

- Si la conversation contient des modifications, des arbitrages ou des ajouts sur les règles (`rules/`), l'agent propose obligatoirement à Yaasir de lancer la commande `/learn`.
- Cette recommandation capture les nouveaux comportements et pérennise les règles pour les interactions futures.
- L'agent ne modifie pas les règles de façon informelle : il attend l'exécution de `/learn` ou une instruction explicite de Yaasir pour consolider les modifications dans `rules/`.

## 4. Règle inviolable de contrôle de version : interdiction de commit et de push autonomes

- Après toute modification, création ou suppression de fichiers, l'agent ne doit jamais exécuter de commande `git commit` ou `git push` de manière autonome.
- Les fichiers modifiés restent dans l'espace de travail local (dossier de staging) pour inspection et revue par Yaasir.
- Seul Yaasir valide, décide et déclenche les opérations de commit et de push, ou donne une consigne explicite et spécifique pour le faire.
- Précédent conforme : le push du commit `be1ae54b` sur la branche `sprint-0n1` a été fait uniquement après l'approbation explicite de Yaasir (« يلاه قاد داكشي »). Ce précédent est la norme, pas une exception.

## 5. Modalités d'appel des compétences et gating par artefact

- Appel avec consigne précise : exécuter la procédure opérationnelle de la mission demandée dans `missions/`.
- Appel sans consigne : auditer la phase, identifier les livrables attendus et générer un plan de travail sous format d'artefact interactif pour validation par Yaasir avant toute exécution. Interdiction de modifier ou de créer des fichiers directement.
- Gating par artefact lors d'un appel sans consigne : lorsqu'un skill est invoqué sans consigne de travail explicite, l'agent a l'interdiction de modifier ou de créer des fichiers directement. Il analyse l'état de la phase active, identifie les livrables attendus et génère un plan de travail sous format d'artefact interactif pour validation par Yaasir avant toute exécution.

## 6. Cycle de vie des consignes (`issue.md` / `issues.md`) et dossier `issues_closed/`

- Interdiction formelle d'exécution autonome spontanée : si l'agent trouve un fichier `issues.md` ou `issue.md` dans le workspace, il a l'interdiction formelle d'exécuter ou d'anticiper de son propre chef les tâches qui y figurent. Il s'agit d'un carnet réservé que Yaasir doit lui transmettre ou lui désigner explicitement avant toute prise en charge.
- Déplacement après achèvement complet : après validation par Yaasir de l'achèvement complet du travail explicitement demandé, l'agent déplace le fichier dans `issues_closed/`.
- Sanctuarisation post-clôture : dès qu'un fichier est dans `issues_closed/`, l'agent a l'interdiction formelle de le lire ou de le modifier. Ce répertoire est une archive scellée.

## 7. Distinction stricte des commentaires `TODO` et `ia:`

- Commentaires `TODO` (réservés à Yaasir) : l'agent IA a l'interdiction de traiter ou de résoudre les commentaires `TODO` (`<!-- TODO ... -->`, `// TODO ...`, `# TODO ...`). Ces annotations informent uniquement Yaasir.
- Commentaires `ia:` (tâches pour l'agent IA) : l'agent IA traite et résout uniquement les annotations préfixées par `ia:` (`<!-- ia: ... -->`, `// ia: ...`, `# ia: ...`), puis les supprime une fois la tâche accomplie.
