<?php

namespace Tests\Feature;

use App\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_article_detail_displays_published_article(): void
    {
        $article = Article::factory()->create([
            'title' => 'Article détail visible',
            'slug' => 'article-detail-visible',
            'content' => 'Contenu détail visible pour le test.',
        ]);

        $response = $this->get(route('articles.show', $article->id));

        $response->assertOk();
        $response->assertViewIs('articles.show');
        $response->assertViewHas('article');
        $response->assertSee('Article détail visible');
        $response->assertSee('Contenu détail visible pour le test.');
    }

    public function test_article_detail_returns_404_for_draft_article(): void
    {
        $draft = Article::factory()->draft()->create();

        $this->get(route('articles.show', $draft->id))->assertNotFound();
    }

    public function test_article_detail_returns_404_for_missing_article(): void
    {
        $this->get(route('articles.show', 9999))->assertNotFound();
    }

    public function test_article_detail_rejects_non_numeric_id(): void
    {
        $this->get('/articles/abc')->assertNotFound();
    }
}
