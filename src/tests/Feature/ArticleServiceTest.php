<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Services\ArticleService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_list_published_articles_returns_only_published_articles_latest_first(): void
    {
        Article::factory()->create([
            'slug' => 'plus-ancien',
            'published_at' => now()->subDays(10),
        ]);
        Article::factory()->create([
            'slug' => 'plus-recent',
            'published_at' => now()->subDays(1),
        ]);
        Article::factory()->draft()->create(['slug' => 'brouillon']);
        Article::factory()->create([
            'slug' => 'article-programme',
            'published_at' => now()->addDay(),
        ]);

        $slugs = app(ArticleService::class)
            ->listPublishedArticles()
            ->pluck('slug')
            ->all();

        $this->assertSame(['plus-recent', 'plus-ancien'], $slugs);
    }

    public function test_get_published_article_or_fail_returns_published_article(): void
    {
        $article = Article::factory()->create(['title' => 'Article visible']);

        $found = app(ArticleService::class)->getPublishedArticleOrFail($article->id);

        $this->assertSame($article->id, $found->id);
        $this->assertSame('Article visible', $found->title);
    }

    public function test_get_published_article_or_fail_throws_for_draft_article(): void
    {
        $draft = Article::factory()->draft()->create();

        $this->expectException(ModelNotFoundException::class);

        app(ArticleService::class)->getPublishedArticleOrFail($draft->id);
    }

    public function test_get_published_article_or_fail_throws_for_missing_article(): void
    {
        $this->expectException(ModelNotFoundException::class);

        app(ArticleService::class)->getPublishedArticleOrFail(9999);
    }

    public function test_calculate_reading_time_uses_200_words_per_minute(): void
    {
        $service = app(ArticleService::class);

        $this->assertSame(1, $service->calculateReadingTime('Un texte court de test'));
        $this->assertSame(1, $service->calculateReadingTime(''));
        $this->assertSame(1, $service->calculateReadingTime('<p>Un texte court de test</p>'));
        $this->assertSame(3, $service->calculateReadingTime(str_repeat('mot ', 401)));
    }
}
