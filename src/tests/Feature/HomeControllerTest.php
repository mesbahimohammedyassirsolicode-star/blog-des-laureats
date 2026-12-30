<?php

namespace Tests\Feature;

use App\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_displays_only_published_articles(): void
    {
        Article::factory()->create([
            'title' => 'Article publié visible',
            'slug' => 'article-publie-visible',
        ]);
        Article::factory()->draft()->create([
            'title' => 'Article brouillon caché',
            'slug' => 'article-brouillon-cache',
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertViewIs('home');
        $response->assertViewHas('articles');
        $response->assertSee('Article publié visible');
        $response->assertDontSee('Article brouillon caché');
    }
}
