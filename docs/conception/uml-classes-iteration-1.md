# Diagramme de classes statique : Article (Itération 1)

## En-tête

- Phase : Conception
- Itération : 1
- Sprint : 1

## But

- Ce diagramme est la vue statique du domaine : il décrit les données métier, sans le temps.
- Il contient uniquement la classe métier `Article`, utile aux cas d'utilisation du Sprint 1.
- Il ne contient aucune classe technique : ni contrôleur, ni service, ni vue.
- Les échanges dans le temps entre ces composants relèvent d'un diagramme de séquence, dans une vue dynamique séparée.
- Règle des iterations : au Sprint 2, une nouvelle version `uml-classes-iteration-2.md` sera créée.
  - Le fichier de l'itération 1 ne sera pas modifié, pour garder l'historique du travail.

## Sources

- Cas d'utilisation du Sprint 1 : [Sprint 1 (Itération 1)](../analyse/uml-cas-sprint-1-iteration-1.md)
- Cas d'utilisation du Visiteur : [Visiteur (Itération 1)](../analyse/uml-cas-visiteur-iteration-1.md)
- Diagramme de contexte : [Contexte (Itération 1)](../analyse/uml-contexte-iteration-1.md)
- Périmètre du Sprint 1 : [Sprint 1](../../sprints/sprint-1.md)
- Backlog : [Product Backlog](../../scrum/product-backlog.md)

## Diagramme

```mermaid
classDiagram
  class Article {
    +int id
    +string title
    +string slug
    +text excerpt
    +longText content
    +string author_name
    +int reading_time
    +boolean is_published
    +datetime published_at
  }
```

## Lecture du diagramme

- Classe `Article` : une entité métier du Blog des Lauréats.
  - Chaque attribute ligne décrit une propriété avec sa visibilité et son type : `+type nom`.
- Identité et navigation :
  - `id` : identifiant unique et stable de l'article.
  - `slug` : identifiant lisible dans l'adresse de l'article, utile pour ouvrir un article depuis la liste.
  - `title` : titre affiché dans la liste et sur la page de l'article.
- Vue liste (UC1.1) :
  - `excerpt` : court résumé affichée dans la liste, sans charger tout le contenu.
- Vue détail (UC1.2) :
  - `content` : contenu complet affiché sur la page de l'article.
  - `author_name` : nom de l'auteur affiché sur la page de l'article.
  - `published_at` : date de publication affichée sur la page de l'article.
  - `reading_time` : temps de lecture estimé, en minutes.
- Règle de publication du Sprint 1 :
  - `is_published` : vrai seulement pour un article publié.
  - Un article non publié ou inexistant renvoie une page 404.
  - Cohérence attendue : un article publié a une date de publication, un article non publié n'en a pas encore.

## Choix et limites de cette itération

- L'auteur est un simple nom en texte à l'itération 1.
  - Aucune relation vers un compte utilisateur n'est modélisée dans le Sprint 1.
  - Ce choix sera revu dans une iteration ultérieure, quand le Lauréat publiera ses articles.
- Le résumé `excerpt` et le temps de lecture `reading_time` peuvent être calculés à partir de `content`.
  - Leur stockage en base reste [À CONFIRMER] au moment de la migration du Sprint 1.
- Le booléen `is_published` suffit au besoin du Sprint 1 : publié ou non publié.
  - Le cycle complet des statuts viendra avec les stories de rédaction et de modération du backlog.
- Aucune méthode n'est dessinée ici.
  - Les actions de l'application relèvent des composants techniques et des vues dynamiques, pas de cette vue statique des données.

## Vérification du rendu

- Ouvrir l'aperçu Markdown dans VS Code.
- Vérifier que la classe `Article` s'affiche sans erreur de syntaxe.
- Vérifier que le diagramme reste statique : une seule classe métier, aucun service.
