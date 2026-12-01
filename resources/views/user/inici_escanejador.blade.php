<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventPass - Espai d'Escanejador</title>
    <link href="{{ asset('css/estilos.css') }}" rel="stylesheet">
</head>
<body>
    <header>
        <h1 id="titol" class="Webtitle">EventPass</h1>
    </header>

    <main>
        <header>
            <span class="permisionspacetext">ESPAI D'ESCANEJADOR</span>
            <h2 class="nom_apartat">{{ $escanejador->Nom }}</h2>
            <p class="desc_apartat">Control d'accessos i activitat d'aquest escanejador.</p>
        </header>

        <section class="div_general div_llista">
            <header>
                <h3 class="text_fitxa text_indicacio">Actes actius</h3>
                <span class="badge comptador_de_indicacio">{{ $esdevenimentsActius->count() }}</span>
            </header>
            <ul>
                @forelse ($esdevenimentsActius as $acte)
                    <li class="objecte_llista">
                        <h4>{{ $acte->Nom }}</h4>
                        <span>
                            {{ \Carbon\Carbon::parse($acte->Data)->format('d/m/Y') }}
                            · {{ substr($acte->Hora_Inici, 0, 5) }}–{{ substr($acte->Hora_Finalitzacio, 0, 5) }}
                            · {{ $acte->Ubicacio }}
                        </span>
                    </li>
                @empty
                    <li class="alert_msg">No hi ha actes actius en aquest moment.</li>
                @endforelse
            </ul>
        </section>

        <section class="div_general div_llista">
            <header>
                <h3 class="text_fitxa text_indicacio">Registres d'aquest escanejador</h3>
                <span class="badge comptador_de_indicacio">{{ $escanejador->matriculacions->count() }}</span>
            </header>
            <ul>
                @forelse ($escanejador->matriculacions as $reg)
                    @continue($reg->Tipus_Persona === 'convidat')
                    <li class="objecte_llista">
                        <h4>{{ trim(($reg->persona?->Nom ?? '') . ' ' . ($reg->persona?->Cognom ?? '')) ?: $reg->persona_id }}</h4>
                        <span>
                            {{ $reg->esdeveniment?->Nom ?? 'Acte' }}
                            · {{ $reg->Punt_de_control ?: 'Sense punt' }}
                            · {{ $reg->Data ? \Carbon\Carbon::parse($reg->Data)->format('d/m/Y') : '—' }}
                            {{ $reg->Hora ? substr($reg->Hora, 0, 5) : '' }}
                        </span>
                        <span class="{{ $reg->Validacio_correcta ? 'badge' : 'error_badge' }}">
                            {{ $reg->Validacio_correcta ? 'Correcta' : 'Incorrecta' }}
                        </span>
                    </li>
                @empty
                    <li class="alert_msg">Aquest escanejador encara no té registres.</li>
                @endforelse
            </ul>
        </section>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="boto_general boto_vermell boto_ample">Tancar sessió</button>
        </form>
    </main>

    <p class="frase_estrella">Menys esperes. Més moments.</p>
</body>
</html>
