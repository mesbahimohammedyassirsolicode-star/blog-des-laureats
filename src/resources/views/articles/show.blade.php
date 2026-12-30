<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $article->title }} — Blog des Lauréats</title>
</head>
<body>
    <main>
        <article>
            <h1>{{ $article->title }}</h1>
            <div>{!! nl2br(e($article->content)) !!}</div>
        </article>
        <p><a href="{{ route('home') }}">Retour à l’accueil</a></p>
    </main>
</body>
</html>
