# GEMINI.md — Blog des Lauréats (Antigravity)

Ce fichier est la consigne Antigravity pour ce dépôt. Il complète `.agents/AGENTS.md`, qui reste la référence complète du projet.

## Règles de conduite

- Lire `.agents/AGENTS.md` avant toute tâche sur ce projet, puis choisir la skill dont la description correspond à la demande : les 5 skills du Sprint 0 (audit, construction, maquette, Laravel / Sprint 1, Review 0) ou les 10 skills du cycle de vie (dépôt, vision, planning, rétrospective, architecture, UML, migrations, dev master, backend, frontend).
- Chaque skill est un routeur : son `SKILL.md` dit quand l'activer et quelle mission exécuter. Les instructions pas-à-pas vivent dans `missions/`. Suivre la mission, pas seulement le routeur.
- Les skills s'appellent aussi par commande slash : `/sprint0-audit`, `/sprint0-build`, `/sprint0-maquette`, `/sprint1-laravel`, `/review0`, `/init-depot`, `/design-thinking-definition`, `/scrum-sprint-planning`, `/scrum-sprint-retrospective`, `/architecture-logicielle`, `/modelisation-uml`, `/db-migration`, `/dev`, `/dev-back-end`, `/dev-front-end`.
- À la fin de chaque réponse, afficher la liste des skills mobilisés et leur version (règle 02).
- Les workflows sont dépréciés dans Antigravity : ce projet utilise uniquement des skills et des rules, pas de `.agents/workflows/`.
- Ne jamais affirmer un GO, un test réussi ou une validation sans l'avoir exécuté ou tenu réellement. Un `php artisan test` non lancé est un test non passé. Une Review 0 non tenue est une Review 0 non tenue.
- Ne jamais inventer de fait : tout ce qui n'est pas confirmé est marqué [À CONFIRMER] ou [À VÉRIFIER].
- Ne jamais pousser sur GitHub sans l'approbation explicite de Yaasir : écrire d'abord dans un dossier de staging, montrer, attendre son accord.
- En cas de conflit entre ce fichier et `.agents/AGENTS.md`, suivre `.agents/AGENTS.md`.
