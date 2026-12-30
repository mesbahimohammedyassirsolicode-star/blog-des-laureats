<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog des Lauréats</title>
</head>
<body>
    <main>
        <h1>Blog des Lauréats</h1>

        @forelse ($articles as $article)
            <article>
                <h2>
                    <a href="{{ route('articles.show', $article->id) }}">{{ $article->title }}</a>
                </h2>
                @if ($article->excerpt)
                    <p>{{ $article->excerpt }}</p>
                @endif
            </article>
        @empty
            <p>Aucun article publié pour le moment.</p>
        @endforelse
    </main>
</body>
</html>
