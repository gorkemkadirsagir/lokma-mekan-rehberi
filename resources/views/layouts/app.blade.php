<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="sayfa">
        <header class="nav">
            <a class="brand" href="{{ route('restaurants.index') }}">Lokma</a>
            <span>İyi mekânlar, gerçek yorumlar.</span>
        </header>
        <main>@yield('content')</main>
        <footer class="footer">Lokma · Şehrin güzel tatları, birlikte keşfedelim.</footer>
    </div>
</body>
</html>
