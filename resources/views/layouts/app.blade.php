<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Meu Sistema')</title>
</head>
<body>

    <header>
        <h2>Meu Sistema Laravel</h2>
        <hr>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <hr>
        <p>Rodapé do sistema</p>
    </footer>

</body>
</html>


