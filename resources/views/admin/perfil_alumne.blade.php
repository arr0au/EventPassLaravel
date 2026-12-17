<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventPass - Perfil d'alumne</title>
    <link href="{{ asset('css/estilos.css') }}" rel="stylesheet">
</head>
<body>
    <header>
        <a href="{{ route('alumne.index') }}" class="boto_general boto_tornar" aria-label="Tornar">&#8592;</a>
        <h1 id="titol" class="Webtitle">EventPass</h1>
    </header>

    <main>
        <header>
            <span class="permisionspacetext">ESPAI D'ADMINISTRACIÓ</span>
            <h2 class="nom_apartat">{{ $alumne->Nom }} {{ $alumne->Cognom }}</h2>
            <p class="desc_apartat">Perfil d'alumne · Consulta les dades i l'historial d'assistència.</p>
        </header>

        <section class="div_general div_fitxa">
            <header>
                <h3 class="text_fitxa">Dades de l'alumne</h3>
                <span class="badge">{{ $alumne->Puntuacio }} {{ $alumne->Puntuacio === 1 ? 'punt' : 'punts' }}</span>
            </header>
            <p><strong class="clau_text">Nom i cognom:</strong> <span class="valor_text">{{ $alumne->Nom }} {{ $alumne->Cognom }}</span></p>
            <p><strong class="clau_text">DNI/NIE:</strong> <span class="valor_text">{{ $alumne->DNI_NIE }}</span></p>
            <p><strong class="clau_text">Classe:</strong> <span class="valor_text">{{ $alumne->GrupClasse ?: 'Sense grup' }}</span></p>
            <p><strong class="clau_text">Correu:</strong> <span class="valor_text">{{ $alumne->Correu ?: '—' }}</span></p>
            <p>
                <strong class="clau_text">Accés lliure:</strong>
                <span class="valor_text">
                    @if ($alumne->Acces_Lliure)
                        <span class="acces_lliure_badge">Sí</span>
                    @else
                        No
                    @endif
                </span>
            </p>
            <p><strong class="clau_text">QR personal:</strong> <span class="valor_text">{{ $alumne->QR_Personal }}</span></p>
            <div class="qr_contenidor">
                <img
                    src="{{ route('qr.generar', $alumne->DNI_NIE) }}"
                    alt="Codi QR de {{ $alumne->Nom }} {{ $alumne->Cognom }}"
                    class="qr_imatge"
                    width="220"
                    height="220"
                >
                <small class="qr_peu">{{ $alumne->DNI_NIE }}</small>
            </div>
            <div class="accions_fila">
                <a href="{{ route('alumne.edit', $alumne) }}" class="boto_general boto_continuar">Editar alumne</a>
                <a href="{{ route('alumne.index') }}" class="boto_general">Tornar a la llista</a>
            </div>
        </section>

        <section class="div_general div_llista">
            <header>
                <h3 class="text_fitxa text_indicacio">Assistències i matriculacions</h3>
                <span class="badge comptador_de_indicacio">{{ $alumne->matriculacions->count() }}</span>
            </header>
            <ul>
                @forelse ($alumne->matriculacions as $reg)
                    <li class="objecte_llista">
                        <div class="llista_info">
                            <h4>{{ $reg->esdeveniment?->Nom ?? 'Acte' }}</h4>
                            <span class="llista_subtext">
                                {{ $reg->Data ? \Carbon\Carbon::parse($reg->Data)->format('d/m/Y') : '—' }}
                                · {{ $reg->Hora ? substr($reg->Hora, 0, 5) : 'Sense hora' }}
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
                    <li class="alert_msg">Aquest alumne encara no té cap matriculació registrada.</li>
                @endforelse
            </ul>
        </section>
    </main>

    <p class="frase_estrella">Menys esperes. Més moments.</p>
</body>
</html>
