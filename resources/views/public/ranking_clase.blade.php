<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventPass - Rànquing per classes</title>
    <link href="{{ asset('css/estilos.css') }}" rel="stylesheet">
</head>
<body>
    <header>
        <h1 id="titol" class="Webtitle">EventPass</h1>
    </header>
    <main>
        <header>
            <span id="subtitol-titol" class="permisionspacetext">RÀNQUING PÚBLIC</span>
            <h2 id="titolpetit" class="nom_apartat">Rànquing per classes</h2>
            <p id="text-petit-titol" class="desc_apartat">Classificació de les classes segons la puntuació acumulada.</p>
        </header>

        <form method="GET" action="{{ route('ranking.clase') }}" class="div_formulari">
            <input
                type="search"
                name="classe"
                value="{{ $classe }}"
                class="input_general input_text"
                placeholder="Filtra per classe (ex: 2DAW, DAW...)"
            >
            <button type="submit" class="boto_general boto_continuar boto_ample">Filtrar</button>
        </form>

        @if ($millorClasse)
            <section class="div_general">
                <header>
                    <span class="permisionspacetext">MILLOR CLASSE</span>
                    <span class="badge">{{ $millorClasse->total_punts }} {{ (int) $millorClasse->total_punts === 1 ? 'punt' : 'punts' }}</span>
                </header>
                <h3 class="text_fitxa">{{ $millorClasse->GrupClasse }}</h3>
            </section>
        @endif

        <section class="div_general div_llista">
            <header>
                <h3 class="text_fitxa text_indicacio">Classificació per classes</h3>
                <span class="badge comptador_de_indicacio">
                    {{ $classesRanquing->count() }} {{ $classesRanquing->count() === 1 ? 'classe' : 'classes' }}
                </span>
            </header>
            <ol>
                @forelse ($classesRanquing as $aula)
                    <li class="objecte_llista">
                        <span class="posicio_cercle">{{ $aula['posicio'] }}</span>
                        <div class="llista_info">
                            <strong>{{ $aula['grup'] }}</strong>
                            <span class="llista_subtext">
                                {{ $aula['total_alumnes'] }} {{ $aula['total_alumnes'] === 1 ? 'alumne' : 'alumnes' }}
                                · Mitjana: {{ number_format($aula['mitjana_punts'], 2, ',', '.') }} pts
                            </span>
                        </div>
                        <span class="badge">{{ $aula['total_punts'] }} {{ $aula['total_punts'] === 1 ? 'punt' : 'punts' }}</span>
                    </li>
                @empty
                    <li class="alert_msg">No s'han trobat classes.</li>
                @endforelse
            </ol>
        </section>
    </main>
</body>
</html>
