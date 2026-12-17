<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Somme de deux nombres</title>
    <style>
        :root { color-scheme: light; font-family: system-ui, sans-serif; color: #172033; background: #f1f5f9; }
        body { min-height: 100vh; display: grid; place-items: center; margin: 0; padding: 1rem; }
        main { width: min(100%, 28rem); box-sizing: border-box; padding: 2rem; border-radius: 1rem; background: white; box-shadow: 0 1rem 3rem #0f172a18; }
        h1 { margin-top: 0; }
        form { display: grid; gap: 1rem; }
        label { display: grid; gap: .4rem; font-weight: 600; }
        input, button { box-sizing: border-box; width: 100%; padding: .75rem; border: 1px solid #cbd5e1; border-radius: .5rem; font: inherit; }
        button { border: 0; color: white; background: #2563eb; font-weight: 700; cursor: pointer; }
        .result { margin-top: 1.5rem; padding: 1rem; border-radius: .5rem; background: #eff6ff; font-size: 1.2rem; }
        .errors { color: #b91c1c; }
    </style>
</head>
<body>
<main>
    <h1>Somme de deux nombres</h1>
    <p>Entrez deux nombres pour calculer leur somme.</p>

    @if ($errors->any())
        <ul class="errors" role="alert">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('calculator.calculate') }}">
        @csrf
        <label for="first_number">x
            <input id="first_number" name="first_number" type="number" step="any" value="{{ old('first_number', $firstNumber ?? '') }}" required>
        </label>
        <label for="second_number">y
            <input id="second_number" name="second_number" type="number" step="any" value="{{ old('second_number', $secondNumber ?? '') }}" required>
        </label>
        <button type="submit">Calculer la somme</button>
    </form>

    @isset($result)
        <p class="result" aria-live="polite">
            {{ $firstNumber }} + {{ $secondNumber }} = <strong>{{ $result }}</strong>
        </p>
    @endisset
</main>
</body>
</html>
