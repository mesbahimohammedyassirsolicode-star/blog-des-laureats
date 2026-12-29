<?php

namespace Tests\Feature;

use App\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class ArticleModelTest extends TestCase
{
    use RefreshDatabase;

    private function makeArticle(array $overrides = []): Article
    {
        return Article::create(array_merge([
            'title' => 'Article de test',
            'slug' => 'article-de-test',
            'excerpt' => 'Résumé de test',
            'content' => 'Contenu de test',
            'author_name' => 'Youssef',
            'reading_time' => 1,
            'is_published' => true,
            'published_at' => now(),
        ], $overrides));
    }

    public function test_article_can_be_created_with_mass_assignment_and_casts(): void
    {
        $article = $this->makeArticle();

        $this->assertDatabaseHas('articles', [
            'slug' => 'article-de-test',
            'author_name' => 'Youssef',
        ]);

        $article->refresh();

        $this->assertSame(true, $article->is_published);
        $this->assertSame(1, $article->reading_time);
        $this->assertInstanceOf(Carbon::class, $article->published_at);
    }

    public function test_published_scope_only_returns_articles_due_for_publication(): void
    {
        $this->makeArticle([
            'slug' => 'article-publie',
            'published_at' => now()->subMinute(),
        ]);

        $this->makeArticle([
            'slug' => 'article-brouillon',
            'is_published' => false,
            'published_at' => now()->subMinute(),
        ]);

        $this->makeArticle([
            'slug' => 'article-programme',
            'published_at' => now()->addDay(),
        ]);

        $slugs = Article::published()->pluck('slug')->all();

        $this->assertSame(['article-publie'], $slugs);
    }

    public function test_article_factory_creates_published_and_draft_articles(): void
    {
        $published = Article::factory()->create();
        $draft = Article::factory()->draft()->create();

        $this->assertSame(true, $published->is_published);
        $this->assertNotNull($published->published_at);
        $this->assertContains($published->slug, Article::published()->pluck('slug')->all());

        $this->assertSame(false, $draft->is_published);
        $this->assertNull($draft->published_at);
        $this->assertNotContains($draft->slug, Article::published()->pluck('slug')->all());
    }
}
