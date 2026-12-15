<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventPass - Importar o donar d'alta alumnes</title>
    <link href="{{ asset('css/estilos.css') }}" rel="stylesheet">
</head>
<body>

    <header>
        <a href="{{ route('alumne.index') }}" class="boto_general boto_tornar" aria-label="Tornar">&#8592;</a>
        <h1 class="Webtitle">EventPass</h1>
    </header>

    <main>
        <header>
            <span class="permisionspacetext">ESPAI D'ADMINISTRACIÓ</span>
            <h2 class="nom_apartat">Donar d'alta alumnes</h2>
            <p class="desc_apartat">Crea alumnes. </p>
        </header>

        <section class="div_general">
            <header>
                <h3 class="text_fitxa">Crear un alumne</h3>
                <span class="badge">Nova alta</span>
            </header>

            <form method="POST" class="div_formulari formulari_alta" action="{{ route('alumne.store') }}">
            @csrf
            @if ($errors->any())
                <div class="error_alert">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif
            <div class="fila_formulari">
                    <div class="camp_formulari_flex">
                        <label class="label_text">Nom</label>
                        <input type="text" class="input_general" name="Nom" value="{{ old('Nom') }}" required>
                    </div>
                    <div class="camp_formulari_flex">
                        <label class="label_text">Cognom</label>
                        <input type="text" class="input_general" name="Cognom" value="{{ old('Cognom') }}" required>
                    </div>
                </div>

                <div class="camp_formulari">
                    <label class="label_text">DNI/NIE · 9 caràcters</label>
                    <input type="text" class="input_general" name="DNI_NIE" value="{{ old('DNI_NIE') }}" maxlength="9" required>
                </div>

                <div class="camp_formulari">
                    <label class="label_text">Correu electrònic</label>
                    <input type="email" class="input_general" name="Correu" value="{{ old('Correu') }}" required>
                </div>

                <div class="camp_formulari">
                    <label class="label_text">Contrasenya inicial</label>
                    <input type="password" class="input_general" name="Contrasenya" required>
                </div>

                <div class="camp_formulari">
                    <label class="label_text">Grup / Classe</label>
                    <input type="text" class="input_general" name="GrupClasse" value="{{ old('GrupClasse') }}" placeholder="Ex: 2DAW">
                </div>

                <div class="fila_formulari fila_formulari_final">
                    {{-- <div class="camp_formulari_flex">
                        <label class="label_text">Invitacions · de 0 a 4</label>
                        <select class="selector_general" name="Invitacions_Disponibles">
                            @for ($i = 0; $i <= 4; $i++)
                                <option value="{{ $i }}" @selected((int) old('Invitacions_Disponibles', 4) === $i)>{{ $i }}</option>
                            @endfor
                        </select>
                    </div> --}}
                    <div class="camp_formulari_flex">
                        <label class="label_text">Puntuació</label>
                        <input type="number" class="input_general" name="Puntuacio" value="{{ old('Puntuacio', 0) }}">
                    </div>
                </div>

                <div class="camp_formulari">
                    <label class="label_text" for="acces_lliure_create">Accés lliure</label>
                    <div>
                        <input id="acces_lliure_create" type="checkbox" class="switch_general" name="Acces_Lliure" value="1" @checked(old('Acces_Lliure'))>
                        <span class="badge">Pot entrar a qualsevol acte</span>
                    </div>
                </div>

                <!-- Alerta d'informació -->
                <div class="alert_msg alert_amb_icona">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                    <span>QR personal: es generarà en crear la fitxa. Les dades escrites encara no s'han desat.</span>
                </div>

                <!-- Botó enviar -->
                <button type="submit" class="boto_general boto_continuar boto_ample">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
                    Crear alumne
                </button>
            </form>
        </section>

    </main>

    <p class="frase_estrella">Menys esperes. Més moments.</p>

</body>
</html>