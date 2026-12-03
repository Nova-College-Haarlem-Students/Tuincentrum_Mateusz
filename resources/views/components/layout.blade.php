@props(['title' => 'Groei & Bloei'])

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <link rel="stylesheet" href="{{ asset('css/stijl.css') }}">
</head>
<body>
    <header class="kop">
        <div class="kop-inhoud">
            <a href="/planten" class="logo">Groei &amp; Bloei</a>
            <nav>
                <a href="/planten">Planten</a>
                <a href="/afdelingen">Afdelingen</a>
                <a href="{{ route('planten.create') }}">Nieuwe plant</a>
            </nav>
        </div>
    </header>

    <main class="pagina">
        @if(session('success'))
            <div class="melding melding-succes">{{ session('success') }}</div>
        @endif
    </main>

    <footer>
        <p>&copy; {{ date('Y') }} Groei &amp; Bloei</p>
    </footer>
</body>
</html>