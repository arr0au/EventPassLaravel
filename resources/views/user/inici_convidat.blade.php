<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventPass - Espai de Convidat</title>
    <link href="{{ asset('css/estilos.css') }}" rel="stylesheet">
</head>
<body>
    <header>
        <h1 id="titol" class="Webtitle">EventPass</h1>
    </header>

    <main>
        <header>
            <span class="permisionspacetext">ESPAI DE CONVIDAT</span>
            <h2 class="nom_apartat">Hola, {{ $convidat->Nom }} {{ $convidat->Cognom }}</h2>
            <p class="desc_apartat">Consulta la teva invitació i els teus accessos als actes.</p>
        </header>

        <section class="div_general div_fitxa">
            <header>
                <h3 class="text_fitxa">Les meves dades</h3>
                <span class="badge">Convidat</span>
            </header>
            <p><strong class="clau_text">DNI/NIE:</strong> <span class="valor_text">{{ $convidat->DNI_NIE }}</span></p>
            <p><strong class="clau_text">Correu:</strong> <span class="valor_text">{{ $convidat->Correu }}</span></p>
            <p><strong class="clau_text">QR personal:</strong> <span class="valor_text">{{ $convidat->QR_Personal }}</span></p>
            <div class="qr_contenidor">
                <img
                    src="{{ route('qr.generar', $convidat->DNI_NIE) }}"
                    alt="Codi QR de {{ $convidat->Nom }}"
                    class="qr_imatge"
                    width="220"
                    height="220"
                >
                <small class="qr_peu">{{ $convidat->DNI_NIE }}</small>
            </div>
            @if ($convidat->alumne)
                <p>
                    <strong class="clau_text">Convidat per:</strong>
                    <span class="valor_text">{{ $convidat->alumne->Nom }} {{ $convidat->alumne->Cognom }} ({{ $convidat->alumne->GrupClasse }})</span>
                </p>
            @endif
        </section>

        <section class="div_general div_llista">
            <header>
                <h3 class="text_fitxa text_indicacio">Les meves assistències</h3>
                <span class="badge comptador_de_indicacio">{{ $convidat->matriculacions->count() }}</span>
            </header>
            <ul>
                @forelse ($convidat->matriculacions as $reg)
                    <li class="objecte_llista">
                        <div class="llista_info">
                            <h4>{{ $reg->esdeveniment?->Nom ?? 'Acte' }}</h4>
                            <span class="llista_subtext">
                                {{ $reg->Data ? \Carbon\Carbon::parse($reg->Data)->format('d/m/Y') : '—' }}
                                · {{ $reg->Hora ? substr($reg->Hora, 0, 5) : '—' }}
                                · {{ $reg->Punt_de_control ?: 'Sense punt' }}
                            </span>
                        </div>
                        @if ($reg->Validacio_correcta)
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
