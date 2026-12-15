<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventPass - Editar alumne</title>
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
            <h2 class="nom_apartat">Editar alumne</h2>
            <p class="desc_apartat">Actualitza les dades de la fitxa de l'alumne.</p>
        </header>

        <section class="div_general">
            <header>
                <h3 class="text_fitxa">Editar un alumne</h3>
                <span class="badge">Edita alumne</span>
            </header>

        <form class="div_formulari" action="{{ route('alumne.update', $alumne) }}" method="POST">
            @csrf
            @method('PUT')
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
                        <input type="text" class="input_general input_text" value="{{ old('Nom', $alumne->Nom) }}" name="Nom" required>
                    </div>
                    <div class="camp_formulari_flex">
                        <label class="label_text">Cognom</label>
                        <input type="text" class="input_general input_text" value="{{ old('Cognom', $alumne->Cognom) }}" name="Cognom" required>
                    </div>
                </div>

                <div class="camp_formulari">
                    <label class="label_text">DNI/NIE · 9 caràcters</label>
                    <input type="text" class="input_general input_text" value="{{ old('DNI_NIE', $alumne->DNI_NIE) }}" name="DNI_NIE" required>
                </div>

                <div class="camp_formulari">
                    <label class="label_text">Correu electrònic</label>
                    <input type="email" class="input_general input_text" value="{{ old('Correu', $alumne->Correu) }}" name="Correu">
                </div>

                <div class="camp_formulari">
                    <label class="label_text">Nova contrasenya (deixa-ho buit per mantenir l'actual)</label>
                    <input type="password" class="input_general input_text" name="Contrasenya" value="">
                </div>

                <div class="camp_formulari">
                    <label class="label_text">Grup / Classe</label>
                    <input type="text" class="input_general input_text" value="{{ old('GrupClasse', $alumne->GrupClasse) }}" name="GrupClasse">
                </div>

                <div class="fila_formulari fila_formulari_final">
                    {{-- <div class="camp_formulari_flex">
                        <label class="label_text">Invitacions · de 0 a 4</label>
                        <select class="selector_general" name="Invitacions_Disponibles">
                            @for ($i = 0; $i <= 4; $i++)
                                <option value="{{ $i }}" @selected((int) old('Invitacions_Disponibles', $alumne->Invitacions_Disponibles) === $i)>{{ $i }}</option>
                            @endfor
                        </select>
                    </div> --}}
                    <div class="camp_formulari_flex">
                        <label class="label_text">Puntuació</label>
                        <input type="number" class="input_general input_text" value="{{ old('Puntuacio', $alumne->Puntuacio) }}" name="Puntuacio">
                    </div>
                </div>

                <div class="camp_formulari">
                    <label class="label_text" for="acces_lliure_edit">Accés lliure</label>
                    <div>
                        <input id="acces_lliure_edit" type="checkbox" class="switch_general" name="Acces_Lliure" value="1" @checked(old('Acces_Lliure', $alumne->Acces_Lliure))>
                        <span class="badge">Pot entrar a qualsevol acte</span>
                    </div>
                </div>

                <!-- Alerta d'informació -->
                <div class="alert_msg alert_amb_icona">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                    <span>El codi QR personal actual es mantindrà en desar els canvis.</span>
                </div>

                <!-- Botó enviar -->
                <button type="submit" class="boto_general boto_continuar boto_ample">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"/></svg>
                    Desar canvis
                </button>
            </form>
        </section>

    </main>

    <p class="frase_estrella">Menys esperes. Més moments.</p>

</body>
</html>