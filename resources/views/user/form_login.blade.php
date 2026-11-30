<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventPass - Iniciar sessió</title>
    <link href="{{ asset('css/estilos.css') }}" rel="stylesheet">
</head>
<body>
    <header>
        <h1 id="titol" class="Webtitle">EventPass</h1>
    </header>

    <main>
        <header>
            <span id="subtitol-titol" class="permisionspacetext">ACCÉS D'USUARI</span>
            <h2 id="titolpetit" class="nom_apartat">Benvingut a EventPass!</h2>
            <p id="text-petit-titol" class="desc_apartat">Introdueix les teves credencials per iniciar sessió.</p>
        </header>

        <section class="div_general">
            <header>
                <h3 class="text_fitxa">Inici de sessió</h3>
            </header>

            <form id="login-form" class="div_formulari formulari_alta">
                <div class="camp_formulari">
                    <label class="label_text" for="email">Correu electrònic</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        class="input_general input_text"
                        autocomplete="email"
                        placeholder="tu@correu.com"
                        required
                    >
                </div>

                <div class="camp_formulari">
                    <label class="label_text" for="password">Contrasenya</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        class="input_general input_text"
                        autocomplete="current-password"
                        placeholder="La teva contrasenya"
                        required
                    >
                </div>

                <p id="form-message" class="error_alert" role="status" aria-live="polite" hidden></p>

                <button class="boto_general boto_continuar boto_ample" type="submit">Entrar</button>
            </form>
        </section>
    </main>

    <p id="text-petit" class="frase_estrella">Menys esperes. Més moments.</p>
</body>
</html>