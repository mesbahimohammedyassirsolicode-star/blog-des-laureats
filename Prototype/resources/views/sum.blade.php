<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Somme de deux nombres</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="grid min-h-screen place-items-center bg-slate-100 p-6 text-slate-900">
<main class="w-full max-w-lg rounded-2xl bg-white p-8 shadow-xl">
    <h1 class="text-2xl font-bold">Somme de deux nombres</h1>
    <p class="mt-2 text-slate-600">Valeurs reçues dans l’URL :</p>

    <dl class="mt-6 grid grid-cols-2 gap-4">
        <div class="rounded-lg bg-slate-50 p-4">
            <dt class="text-sm font-medium text-slate-500">x</dt>
            <dd class="mt-1 text-xl font-semibold">{{ $x }}</dd>
        </div>
        <div class="rounded-lg bg-slate-50 p-4">
            <dt class="text-sm font-medium text-slate-500">y</dt>
            <dd class="mt-1 text-xl font-semibold">{{ $y }}</dd>
        </div>
    </dl>

    <p class="mt-6 rounded-lg bg-blue-50 p-4 text-lg" aria-live="polite">
        {{ $x }} + {{ $y }} = <strong>{{ $result }}</strong>
    </p>
</main>
</body>
</html>
