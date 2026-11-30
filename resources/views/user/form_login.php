<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventPass - Login</title>
    <link href="{{ asset('css/estilos.css') }}" rel="stylesheet">
</head>
<body>
    <h1>Benvingut a EventPass!</h1>
        <form id="login-form" class="auth-form">
            <label for="email">Correo electrónico</label>
            <input id="email" name="email" type="email" autocomplete="email" placeholder="tu@correo.com" required>

            <label for="password">Contraseña</label>
            <input id="password" name="password" type="password" autocomplete="current-password" placeholder="Tu contraseña" required>

            <p id="form-message" class="form-message" role="status" aria-live="polite"></p>
            <button class="button button-primary button-full" type="submit">Entrar</button>
        </form>
</body>
</html>