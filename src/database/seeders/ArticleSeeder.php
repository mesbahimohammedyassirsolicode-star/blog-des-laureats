<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    /**
     * Seed the application's database with example articles.
     *
     * Ces articles sont des exemples de démonstration. Ils ne sont pas
     * présentés comme des articles publiés réels.
     * L'insertion par slug rend le seeder idempotent : un second lancement
     * met à jour les mêmes lignes au lieu de créer des doublons.
     */
    public function run(): void
    {
        $articles = [
            [
                'title' => 'Exemple — Préparer un test technique',
                'slug' => 'exemple-preparer-test-technique',
                'excerpt' => 'Exemple de démonstration : quelques réflexes pour aborder un test technique sereinement.',
                'content' => "Exemple de démonstration. Avant de commencer, relire l'énoncé avec attention et noter les questions à clarifier.\n\nEnsuite, avancer par petites étapes : une première version simple, puis des vérifications régulières du résultat attendu.",
                'author_name' => 'Exemple — Lauréat : Siham',
                'reading_time' => 3,
                'is_published' => true,
                'published_at' => now()->subDays(20),
            ],
            [
                'title' => 'Exemple — Apprendre les bases de Laravel',
                'slug' => 'exemple-apprendre-les-bases-laravel',
                'excerpt' => 'Exemple de démonstration : les notions de départ pour découvrir le framework Laravel.',
                'content' => "Exemple de démonstration. Laravel organise le code autour des routes, des contrôleurs et des vues, ce qui rend l'application plus lisible.\n\nLa pratique régulière de petites étapes permet de relier chaque notion à un résultat visible dans le navigateur.",
                'author_name' => 'Exemple — Lauréat : Yasmine',
                'reading_time' => 4,
                'is_published' => true,
                'published_at' => now()->subDays(15),
            ],
            [
                'title' => 'Exemple — Organiser son apprentissage',
                'slug' => 'exemple-organiser-son-apprentissage',
                'excerpt' => 'Exemple de démonstration : découper une formation en objectifs courts et vérifiables.',
                'content' => "Exemple de démonstration. Un objectif par séance, écrit avant de commencer, aide à garder le cap.\n\nEn fin de séance, noter ce qui fonctionne et ce qui demande encore du travail pour préparer la suite.",
                'author_name' => 'Exemple — Lauréat : Mouad',
                'reading_time' => 2,
                'is_published' => true,
                'published_at' => now()->subDays(10),
            ],
            [
                'title' => 'Exemple — Premiers pas avec Eloquent',
                'slug' => 'exemple-premiers-pas-eloquent',
                'excerpt' => 'Exemple de démonstration : lire et créer des articles avec le modèle Eloquent.',
                'content' => "Exemple de démonstration. Un modèle Eloquent représente une table : chaque ligne devient un objet manipulable en PHP.\n\nLes méthodes comme create, published et count permettent de travailler sans écrire de SQL à la main.",
                'author_name' => 'Exemple — Lauréat : Mariam',
                'reading_time' => 4,
                'is_published' => true,
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'Exemple — Relire son code avant une soutenance',
                'slug' => 'exemple-relire-code-avant-soutenance',
                'excerpt' => 'Exemple de démonstration : une courte liste de vérifications avant de présenter un projet.',
                'content' => "Exemple de démonstration. Relire le code à voix haute permet souvent de repérer les passages peu clairs.\n\nLancer les tests automatisés avant la soutenance donne une preuve concrète du fonctionnement de l'application.",
                'author_name' => 'Exemple — Lauréat : Rajae',
                'reading_time' => 3,
                'is_published' => true,
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => 'Exemple — Brouillon : relire avant publication',
                'slug' => 'exemple-brouillon-relire-avant-publication',
                'excerpt' => 'Exemple de brouillon de démonstration, non publié sur le site.',
                'content' => "Exemple de démonstration. Ce texte est un brouillon : il reste invisible sur le site tant que sa date de publication n'est pas définie.\n\nUne relecture complète est nécessaire avant de le publier.",
                'author_name' => 'Exemple — Lauréat : Mestapha',
                'reading_time' => 2,
                'is_published' => false,
                'published_at' => null,
            ],
        ];

        foreach ($articles as $article) {
            Article::query()->updateOrCreate(
                ['slug' => $article['slug']],
                $article
            );
        }
    }
}
