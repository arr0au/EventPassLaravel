<!DOCTYPE html>
<html lang="{{ $idioma }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventPass - Configuració</title>
    <link href="{{ asset('css/estilos.css') }}" rel="stylesheet">
</head>
<body>
    <header>
        <a href="{{ route('admin.menu') }}" class="boto_tornar">
            <button type="button" class="boto_general boto_tornar">&#8592;</button>
        </a>
        <h1 id="titol" class="Webtitle">EventPass</h1>
    </header>
    <main>
        <header>
            <span id="subtitol-titol" class="permisionspacetext">ESPAI D'ADMINISTRACIÓ</span>
            <h2 id="titolpetit" class="nom_apartat">Configuració</h2>
            <p id="text-petit-titol" class="desc_apartat">Gestiona l'accés d'administració i la interfície.</p>
        </header>

        @if (session('success'))
            <p class="alert_msg">{{ session('success') }}</p>
        @endif

        @if ($errors->any())
            <div class="error_alert">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <section class="div_general div_fitxa">
            <header>
                <h3 class="text_fitxa">Compte d'administració</h3>
                @if ($administrador)
                    <span class="badge">ID {{ $administrador->id }}</span>
                @endif
            </header>

            @if ($administradors->count() > 1)
                <form method="GET" action="{{ route('admin.configuracio') }}" class="div_formulari">
                    <label class="label_text" for="admin_id">Compte actiu</label>
                    <select id="admin_id" name="admin_id" class="selector_general desplegable" onchange="this.form.submit()">
                        @foreach ($administradors as $item)
                            <option value="{{ $item->id }}" @selected($administrador?->id === $item->id)>
                                {{ $item->Usuari }}
                            </option>
                        @endforeach
                    </select>
                </form>
            @endif

            @if ($administrador)
                <p><strong class="clau_text">Identificador d'administració:</strong> <span class="valor_text">{{ $administrador->Usuari }}</span></p>
                <p><strong class="clau_text">Contrasenya:</strong> <span class="valor_text">••••••••••••</span></p>
            @else
                <p class="alert_msg">No hi ha cap compte d'administració registrat.</p>
            @endif
        </section>

        @if ($administrador)
            <section class="div_general">
                <header>
                    <h3 class="text_fitxa">Canviar la contrasenya</h3>
                </header>
                <form class="div_formulari" method="POST" action="{{ route('admin.configuracio.contrasenya') }}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="administrador_id" value="{{ $administrador->id }}">

                    <label class="label_text" for="contrasenya_actual">Contrasenya actual</label>
                    <input id="contrasenya_actual" type="password" name="contrasenya_actual" class="input_general input_text" autocomplete="current-password" required>

                    <label class="label_text" for="nova_contrasenya">Nova contrasenya</label>
                    <input id="nova_contrasenya" type="password" name="nova_contrasenya" class="input_general input_text" minlength="4" autocomplete="new-password" required>

                    <label class="label_text" for="nova_contrasenya_confirmation">Confirmar la nova contrasenya</label>
                    <input id="nova_contrasenya_confirmation" type="password" name="nova_contrasenya_confirmation" class="input_general input_text" minlength="4" autocomplete="new-password" required>

                    <p class="alert_msg">Utilitza una clau que no facis servir en altres serveis. Les contrasenyes es desen xifrades.</p>
                    <button type="submit" class="boto_general boto_continuar">Desar la contrasenya</button>
                </form>
            </section>
        @endif

        <section class="div_general">
            <header>
                <h3 class="text_fitxa">Idioma de la interfície</h3>
                <span class="badge">Preferència d'interfície</span>
            </header>
            <form class="div_formulari" method="POST" action="{{ route('admin.configuracio.idioma') }}">
                @csrf
                @method('PUT')
                <label class="label_text" for="idioma">Idioma</label>
                <select id="idioma" name="idioma" class="selector_general desplegable">
                    @foreach ($idiomes as $codi => $etiqueta)
                        <option value="{{ $codi }}" @selected($idioma === $codi)>{{ $etiqueta }}</option>
                    @endforeach
                </select>
                <p class="alert_msg">Aquesta preferència es desa a la sessió i només afecta la llengua de la interfície.</p>
                <button type="submit" class="boto_general boto_continuar">Desar la preferència</button>
            </form>
        </section>

        <section class="div_general">
            <header>
                <h3 class="text_fitxa">Sessió</h3>
            </header>
            <p class="desc_apartat">En acabar, tanca la sessió per protegir l'accés a l'espai d'administració.</p>
            <form method="POST" action="{{ route('admin.configuracio.tancar_sessio') }}">
                @csrf
                <button type="submit" class="boto_general boto_vermell">Tancar sessió</button>
            </form>
        </section>
    </main>
</body>
</html>
