# Product Backlog : Blog des Lauréats

- Projet : Blog des Lauréats.
- Étudiant : Mohammed Yassir Mesbahi.
- Encadrant : ES-SARRAJ Fouad.
- Date : 04/12/2026, statut : backlog initial de Sprint 0, à valider avec les utilisateurs avant le Sprint 1.
- Sources : interviews du 13/11/2026 (8 personnes : Zindine Hayani, Amzian Yasmine, Siham, Mestapha, Rajae, Mouad, Yasmine, Mariam), synthèse d'empathie, diagramme de contexte (3 acteurs : Administrateur, Lauréat, Visiteur).
- Format : « En tant que [acteur], je veux [objectif], afin de [bénéfice] ».
- Priorités MoSCoW : Must = indispensable pour la V1, Should = important mais pas bloquant, Could = si le temps le permet.
- Points : estimation relative de l'effort (suite de Fibonacci : 2, 3, 5, 8), à confirmer en Sprint Planning, pas des heures.

## 1. Épopées (Epics)
- Epic A — Consulter et découvrir (Visiteur) : US-01, US-02, US-03, US-06, US-08, US-04, US-05, US-07.
- Epic B — Publier (Lauréat) : US-09, US-10, US-11.
- Epic C — Gérer et modérer (Administrateur) : US-12, US-13.
- Epic D — Interagir et personnaliser (Visiteur) : US-14, US-15, US-16.

## 2. Backlog ordonné
- US-01 — Must, 5 pts — En tant que visiteur, je veux consulter la liste des articles publiés, avec une image et une description courte pour chacun, afin de choisir vite ce qui m'intéresse. Source : Mariam, Mouad, Zindine.
- US-02 — Must, 5 pts — En tant que visiteur, je veux lire un article complet avec une structure claire (titre, image, sections), afin de comprendre le contenu sans effort. Source : Zindine (« structure des articles »).
- US-03 — Must, 3 pts — En tant que visiteur, je veux filtrer les articles par catégorie et par niveau, afin de trouver les articles adaptés à mon niveau. Source : Amzian, Yasmine.
- US-06 — Must, 3 pts — En tant que visiteur, je veux rechercher un article par titre ou mot-clé, afin de retrouver rapidement un contenu précis. Source : Empathy Map, pain « difficulté à trouver rapidement les articles ».
- US-08 — Must, 3 pts — En tant que visiteur, je veux consulter le profil d'un lauréat et voir ses articles, afin de découvrir qui a écrit et ce qu'il a publié. Source : Mestapha (« lauréats profile »).
- US-09 — Must, 8 pts — En tant que lauréat, je veux rédiger et publier un article (titre, image, contenu), afin de partager mon expérience. Source : rôle Lauréat (diagramme de contexte).
- US-10 — Must, 3 pts — En tant que lauréat, je veux modifier et supprimer mes propres articles, afin de corriger ou retirer un contenu. Source : rôle Lauréat (diagramme de contexte).
- US-12 — Must, 5 pts — En tant qu'administrateur, je veux modérer les articles (valider ou refuser avant publication), afin de garder un contenu de qualité. Source : rôle Administrateur (diagramme de contexte).
- US-13 — Must, 5 pts — En tant qu'administrateur, je veux gérer les utilisateurs, afin de contrôler qui peut publier. Source : rôle Administrateur (diagramme de contexte).
- US-04 — Should, 2 pts — En tant que visiteur, je veux trier / filtrer les articles par nombre de vues, afin de voir les articles les plus lus. Source : Rajae.
- US-05 — Should, 2 pts — En tant que visiteur, je veux filtrer les articles par date / ancienneté, afin de voir les plus récents ou les plus anciens. Source : Yasmine (« filter by age ») — sens à confirmer, voir §5.
- US-07 — Should, 3 pts — En tant que visiteur, je veux consulter l'historique des articles, afin de retrouver les anciennes publications. Source : Siham, Mestapha (« histourique »).
- US-11 — Should, 3 pts — En tant que lauréat, je veux gérer mon profil personnel, afin de présenter qui je suis aux visiteurs. Source : Mestapha (« profile personel »).
- US-14 — Should, 5 pts — En tant que visiteur, je veux commenter un article, afin de réagir et poser des questions à l'auteur. Source : Mouad (« phase de comments »).
- US-15 — Could, 5 pts — En tant que visiteur, je veux recevoir des recommandations d'articles, afin de découvrir des contenus qui m'intéressent. Source : Siham (« Recomondation »).
- US-16 — Could, 3 pts — En tant que visiteur, je veux activer le mode sombre, afin de lire confortablement. Source : Mariam (« dark mode »).

## 3. Totaux MoSCoW
- Total : 16 stories, 63 points.
- Must : 9 stories, 40 points.
- Should : 5 stories, 15 points.
- Could : 2 stories, 8 points.

## 4. Critères d'acceptation des 9 stories Must
- US-01 — Given des articles publiés existent, When j'ouvre la page d'accueil, Then je vois chaque article avec son image, son titre et une description courte.
- US-01 — Given il n'y a aucun article publié, When j'ouvre la page, Then je vois un message clair (« Aucun article pour le moment »), pas une page vide.
- US-02 — Given je clique sur un article, When la page s'ouvre, Then je vois le titre, l'image, le contenu structuré et le nom de l'auteur.
- US-02 — Le contenu est lisible : langue simple, paragraphes courts (besoin d'Amzian : « langue basic pour débutant »).
- US-03 — Given je choisis une catégorie, When la liste se met à jour, Then je ne vois que les articles de cette catégorie ; même comportement pour le filtre par niveau ; les deux filtres peuvent se combiner.
- US-06 — Given je tape un mot-clé, When je lance la recherche, Then je vois uniquement les articles dont le titre ou le contenu contient ce mot ; Given aucun résultat, Then un message l'indique.
- US-08 — Given je clique sur le nom d'un auteur, When son profil s'ouvre, Then je vois sa présentation et la liste de ses articles publiés.
- US-09 — Given je suis connecté en tant que lauréat, When je remplis titre + contenu et je publie, Then mon article est enregistré et soumis à modération.
- US-09 — Le titre et le contenu sont obligatoires : sans eux, la publication est refusée avec un message d'erreur clair.
- US-10 — Given je suis l'auteur d'un article, When je le modifie, Then les changements sont enregistrés ; je ne peux pas modifier l'article d'un autre lauréat.
- US-10 — Given je supprime mon article, When je confirme, Then il disparaît de la liste publique.
- US-12 — Given un article est en attente, When l'admin le valide, Then il devient visible par les visiteurs ; When l'admin le refuse, Then il reste invisible et l'auteur est informé.
- US-12 — Un visiteur ne voit jamais un article non validé.
- US-13 — Given je suis admin, When j'ouvre la gestion des utilisateurs, Then je vois la liste des comptes avec leur rôle, et je peux changer un rôle ou désactiver un compte.
- Critères des stories Should et Could (US-04, US-05, US-07, US-11, US-14, US-15, US-16) : à écrire au moment du Sprint Planning, avant de développer chaque story.

## 5. Sprint 1 proposé (à valider en Sprint Planning)
- Objectif : un blog minimum qui fonctionne — on peut publier un article, il est modéré, et un visiteur peut le lire et le trouver.
- US-01 Consulter la liste des articles, 5 pts.
- US-02 Lire un article, 5 pts.
- US-09 Rédiger et publier un article, 8 pts.
- US-12 Modérer les articles, 5 pts.
- Total Sprint 1 proposé : 23 points.
- Reste des Must (US-03, US-06, US-08, US-10, US-13 = 17 points) : Sprint 2, sauf si la vélocité permet d'en prendre plus.

## 6. Definition of Done
- Tous les critères d'acceptation de la story sont vérifiés.
- La story respecte les exigences transversales : interface simple et minimaliste avec navigation bien organisée, descriptions courtes et articles courts et clairs, langue simple accessible aux débutants, articles avec images.
- Elle est testée et elle fonctionne dans le navigateur.
- Le code est relu (ou revu avec l'encadrant).

## 7. Points ouverts
- US-05 « filter by age » : Yasmine demande « filter by age », interprété ici comme filtrer par date / ancienneté de l'article, mais cela peut aussi vouloir dire filtrer par âge du lecteur [À CONFIRMER avec Yasmine avant de développer US-05].
- Guide d'entretien : le repo contient les notes brutes et la synthèse d'empathie, mais pas le guide de questions utilisé le 13/11/2026 [À COMPLÉTER si le guide existe].
- Les points des stories sont des estimations à confirmer en Sprint Planning.

## Documents associés
- [Carte d'Empathie](../docs/analyse/empathie.md)
- [Fiches Personas](../docs/analyse/personas.md)
- [Vision Produit](../docs/produit/vision-produit.md)
