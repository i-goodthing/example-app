<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
<link rel="stylesheet" href="{{ asset('css/form.css') }}"></head>
<body>
    <form action="/register" method="post">
           <h2>Formulario de Registro</h2>
        <label for="name">Nombre completo:</label><br>
        <input type="text" id="name" name="name" required
               pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ ]{3,}"><br><br>

        <label for="username">Usuario:</label><br>
        <input type="text" id="username" name="username" required
               pattern="[A-Za-z0-9]{4,}"><br><br>

        <label for="password">Contraseña:</label><br>
        <input type="password" id="password" name="password" required
               pattern="(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{6,}"><br><br>

        <label for="confirm_password">Repetir Contraseña:</label><br>
        <input type="password" id="confirm_password" name="confirm_password" required
               pattern="(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{6,}"><br><br>

        <input type="submit" value="Registrarse">
    </form>
</body>
</html>
