<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Mascota</title>
    <link rel="stylesheet" href="{{ asset('css/animales.css') }}">
</head>
<body>
    <nav class="menu-superior">
        <ul>
            <li><a href="{{ url('/animales/inicio') }}">Mascotas</a></li>
            <li><a href="{{ url('/animales/crear') }}">Registrar nueva mascota</a></li>
        </ul>
    </nav>

    <main>
        @include($pagina)
    </main>

</body>
</html>
