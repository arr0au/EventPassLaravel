<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventPass - Espai d'Alumne</title>
    <link href="{{ asset('css/estilos.css') }}" rel="stylesheet">
</head>
<body>
    <header>
        <h1 id="titol" class="Webtitle">EventPass</h1>
    </header>

    <main>
        <header>
            <span class="permisionspacetext">ESPAI D'ALUMNE</span>
            <h2 class="nom_apartat">Hola, {{ $alumne->Nom }} {{ $alumne->Cognom }}</h2>
            <p class="desc_apartat">Consulta les teves dades{{-- , invitacions --}} i assistències.</p>
        </header>

        <section class="div_general div_fitxa">
            <header>
                <h3 class="text_fitxa">La meva fitxa</h3>
                <span class="badge">{{ $alumne->Puntuacio }} punts</span>
            </header>
            <p><strong class="clau_text">DNI/NIE:</strong> <span class="valor_text">{{ $alumne->DNI_NIE }}</span></p>
            <p><strong class="clau_text">Classe:</strong> <span class="valor_text">{{ $alumne->GrupClasse }}</span></p>
            <p><strong class="clau_text">Correu:</strong> <span class="valor_text">{{ $alumne->Correu }}</span></p>
            {{-- <p><strong class="clau_text">Invitacions disponibles:</strong> <span class="valor_text">{{ $alumne->Invitacions_Disponibles }} de 4</span></p> --}}
            <p><strong class="clau_text">QR personal:</strong> <span class="valor_text">{{ $alumne->QR_Personal }}</span></p>
            <div class="qr_contenidor">
                <img
                    src="{{ route('qr.generar', $alumne->DNI_NIE) }}"
                    alt="Codi QR de {{ $alumne->Nom }}"
                    class="qr_imatge"
                    width="220"
                    height="220"
                >
                <small class="qr_peu">{{ $alumne->DNI_NIE }}</small>
            </div>
        </section>

        {{-- <section class="div_general div_llista">
            <header>
                <h3 class="text_fitxa text_indicacio">Els meus convidats</h3>
                <span class="badge comptador_de_indicacio">{{ $alumne->convidats->count() }}</span>
            </header>
            <ul>
                @forelse ($alumne->convidats as $convidat)
                    <li class="objecte_llista">
                        <h4>{{ $convidat->Nom }} {{ $convidat->Cognom }}</h4>
                        <span>{{ $convidat->DNI_NIE }} · {{ $convidat->Correu }}</span>
                    </li>
                @empty
                    <li class="alert_msg">Encara no tens cap convidat registrat.</li>
                @endforelse
            </ul>
        </section> --}}

        <section class="div_general div_llista">
            <header>
                <h3 class="text_fitxa text_indicacio">Les meves assistències</h3>
                <span class="badge comptador_de_indicacio">{{ $alumne->matriculacions->count() }}</span>
            </header>
            <ul>
                @forelse ($alumne->matriculacions as $reg)
                    <li class="objecte_llista">
                        <div class="llista_info">
                            <h4>{{ $reg->esdeveniment?->Nom ?? 'Acte' }}</h4>
                            <span class="llista_subtext">
                                {{ $reg->Data ? \Carbon\Carbon::parse($reg->Data)->format('d/m/Y') : '—' }}
                                · {{ $reg->Hora ? substr($reg->Hora, 0, 5) : '—' }}
                                · {{ $reg->Punt_de_control ?: 'Sense punt' }}
                            </span>
                        </div>
                        @if ($reg->Validacio_correcta && $reg->Retard)
                            <span class="retard_badge">Retard</span>
                        @elseif ($reg->Validacio_correcta)
                            <span class="badge">Correcta</span>
                        @elseif (! $reg->Hora)
                            <span class="null_badge">Matriculat</span>
                        @else
                            <span class="error_badge">Incorrecta</span>
                        @endif
                    </li>
                @empty
                    <li class="alert_msg">Encara no tens cap assistència registrada.</li>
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
