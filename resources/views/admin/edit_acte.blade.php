<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventPass - Gestionar actes i activitats</title>
    <link href="{{ asset('css/estilos.css') }}" rel="stylesheet">
</head>
<body>
    <header>
        <a href="{{ route('esdeveniment.index') }}" class="boto_general boto_tornar" aria-label="Tornar">&#8592;</a>
        <h1 id="titol" class="Webtitle">EventPass</h1>
    </header>
    <main>
        <header>
            <span id="subtitol-titol" class="permisionspacetext">ESPAI D'ADMINISTRACIÓ</span>
            <h2 id="titolpetit" class="nom_apartat">Gestionar actes i activitats</h2>
            <p id="text-petit-titol" class="desc_apartat">Organitza els actes, els horaris i la puntuació.</p>
        </header>
        <form class="div_formulari" action="{{ route('esdeveniment.update', $esdeveniment) }}" method="POST">
            @csrf
            @method('PUT')
            @if ($errors->any())
                <div class="error_alert">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif
            <label class="label_text">Nom de l'acte</label>
            <input type="text" class="input_general input_text" value="{{ old('nom', $esdeveniment->Nom) }}" name="nom" required>

                <label class="label_text">Descripció</label>
                <textarea class="input_general input_text" name="descripcio" required>{{ old('descripcio', $esdeveniment->Descripcio) }}</textarea>

                <label class="label_text">Ubicació</label>
                <input type="text" class="input_general input_text" value="{{ old('ubicacio', $esdeveniment->Ubicacio) }}" name="ubicacio" required>

                <label class="label_text">Data</label>
                <input type="date" class="input_general" value="{{ old('data', $esdeveniment->Data) }}" name="data" required>

                <label class="label_text">Hora d'inici</label>
                <input type="time" class="input_general" value="{{ old('hora_inici', $esdeveniment->Hora_Inici ? substr((string) $esdeveniment->Hora_Inici, 0, 5) : '') }}" name="hora_inici" required>

                <label class="label_text">Hora de finalització</label>
                <input type="time" class="input_general" value="{{ old('hora_finalitzacio', $esdeveniment->Hora_Finalitzacio ? substr((string) $esdeveniment->Hora_Finalitzacio, 0, 5) : '') }}" name="hora_finalitzacio" required>

                <label class="label_text">Puntuació de l'activitat</label>
                <input type="number" class="input_general" value="{{ old('puntuacio', $esdeveniment->Puntuacio) }}" name="puntuacio" required>

                <label class="label_text" for="estat_switch">Estat</label>
                @php($estatActiu = (bool) old('estat', $esdeveniment->Estat))
                <div>
                    <input id="estat_switch" type="checkbox" class="switch_general" {{ $estatActiu ? 'checked' : '' }} name="estat" value="1">
                    <span id="estat_badge" class="{{ $estatActiu ? 'badge' : 'null_badge' }}">{{ $estatActiu ? 'Actiu' : 'Inactiu' }}</span>
                </div>

                <button type="submit" class="boto_general boto_continuar boto_ample">Desar els canvis</button>
            </form>
            </main>
            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    const switchInput = document.getElementById('estat_switch');
                    const badge = document.getElementById('estat_badge');
                    if (!switchInput || !badge) return;

                    const actualitzarBadge = () => {
                        const actiu = switchInput.checked;
                        badge.textContent = actiu ? 'Actiu' : 'Inactiu';
                        badge.className = actiu ? 'badge' : 'null_badge';
                    };

                    switchInput.addEventListener('change', actualitzarBadge);
                });
            </script>
            </body>
            </html>