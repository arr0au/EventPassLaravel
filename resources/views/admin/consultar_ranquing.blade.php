<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventPass - Consultar el rànquing</title>
    <link href="{{ asset('css/estilos.css') }}" rel="stylesheet">
</head>
<body>
    <header>
        <a href="{{ route('admin.menu') }}" class="boto_general boto_tornar" aria-label="Tornar">&#8592;</a>
        <h1 id="titol" class="Webtitle">EventPass</h1>
    </header>
    <main>
        <header>
            <span id="subtitol-titol" class="permisionspacetext">ESPAI D'ADMINISTRACIÓ</span>
            <h2 id="titolpetit" class="nom_apartat">Consultar el rànquing</h2>
            <p id="text-petit-titol" class="desc_apartat">La classificació segons la puntuació de cada alumne.</p>
        </header>

        <form method="GET" action="{{ route('admin.consultar_ranquing') }}" class="div_formulari">
            <input type="hidden" name="vista" value="{{ $vista }}">
            <input
                type="search"
                name="buscar"
                value="{{ $buscar }}"
                class="input_general input_text"
                placeholder="Cerca per nom o DNI/NIE"
            >
            <input
                type="search"
                name="classe"
                value="{{ $classe }}"
                class="input_general input_text"
                placeholder="Filtra per classe (ex: 2DAW, DAW...)"
            >
            <button type="submit" class="boto_general boto_continuar boto_ample">Filtrar</button>
        </form>

        <nav class="nav_petit" aria-label="Tipus de rànquing">
            <a
                href="{{ route('admin.consultar_ranquing', ['vista' => 'alumnes', 'buscar' => $buscar, 'classe' => $classe]) }}"
                class="{{ $vista === 'alumnes' ? 'active' : '' }}"
            >
                Per alumnes
            </a>
            <a
                href="{{ route('admin.consultar_ranquing', ['vista' => 'classes', 'buscar' => $buscar, 'classe' => $classe]) }}"
                class="{{ $vista === 'classes' ? 'active' : '' }}"
            >
                Per aules
            </a>
        </nav>

        <div class="targeta_accions">
            <a
                href="{{ route('admin.exportar.ranquing_alumnes', ['classe' => $classe]) }}"
                class="boto_general boto_descarregar boto_compacte"
            >
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                    <polyline points="7 10 12 15 17 10" />
                    <line x1="12" y1="15" x2="12" y2="3" />
                </svg>
                <span>Exportar rànquing alumnes</span>
            </a>
            <a
                href="{{ route('admin.exportar.ranquing_classes', ['classe' => $classe]) }}"
                class="boto_general boto_descarregar boto_compacte"
            >
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                    <polyline points="7 10 12 15 17 10" />
                    <line x1="12" y1="15" x2="12" y2="3" />
                </svg>
                <span>Exportar rànquing aules</span>
            </a>
        </div>

        @if ($millorClasse)
            <section class="div_general">
                <header>
                    <span class="permisionspacetext">MILLOR CLASSE</span>
                    <span class="badge">{{ $millorClasse->total_punts }} punts</span>
                </header>
                <h3 class="text_fitxa">{{ $millorClasse->GrupClasse }}</h3>
            </section>
        @endif

        @if ($primer)
            <section class="div_general">
                <header>
                    <span class="permisionspacetext">PRIMERA POSICIÓ</span>
                    <span class="badge">{{ $primer->Puntuacio }} punts</span>
                </header>
                <h3 class="text_fitxa">{{ $primer->Nom }} {{ $primer->Cognom }}</h3>
            </section>
        @endif

        @if ($vista === 'classes')
            <section class="div_general div_llista">
                <header>
                    <h3 class="text_fitxa text_indicacio">Classificació per aules</h3>
                    <span class="badge comptador_de_indicacio">
                        {{ $classesRanquing->count() }} {{ $classesRanquing->count() === 1 ? 'aula' : 'aules' }}
                    </span>
                </header>
                <ol>
                    @forelse ($classesRanquing as $aula)
                        <li
                            class="objecte_llista {{ ($classeSeleccionada['grup'] ?? null) === $aula['grup'] ? 'seleccionat' : '' }}"
                            style="cursor: pointer;"
                            onclick="window.location='{{ route('admin.consultar_ranquing', ['vista' => 'classes', 'buscar' => $buscar, 'classe' => $classe, 'classe_seleccionada' => $aula['grup']]) }}'"
                        >
                            <span class="posicio_cercle">{{ $aula['posicio'] }}</span>
                            <div class="llista_info">
                                <strong>{{ $aula['grup'] }}</strong>
                                <span class="llista_subtext">{{ $aula['total_alumnes'] }} {{ $aula['total_alumnes'] === 1 ? 'alumne' : 'alumnes' }} · Mitjana: {{ number_format($aula['mitjana_punts'], 2, ',', '.') }} pts</span>
                            </div>
                            <span class="badge">{{ $aula['total_punts'] }} {{ $aula['total_punts'] === 1 ? 'punt' : 'punts' }}</span>
                        </li>
                    @empty
                        <li class="alert_msg">No s'han trobat aules.</li>
                    @endforelse
                </ol>
            </section>

            @if ($classeSeleccionada)
                <section class="div_general div_llista">
                    <header>
                        <h3 class="text_fitxa">Alumnes de {{ $classeSeleccionada['grup'] }}</h3>
                        <span class="badge">{{ $classeSeleccionada['total_punts'] }} punts</span>
                    </header>
                    <ol>
                        @forelse ($alumnesClasse as $index => $alumne)
                            <li class="objecte_llista">
                                <span class="posicio_cercle">{{ $index + 1 }}</span>
                                <div class="llista_info">
                                    <strong>{{ $alumne->Nom }} {{ $alumne->Cognom }}</strong>
                                    <span class="llista_subtext">{{ $alumne->DNI_NIE }} · {{ $alumne->Correu }}</span>
                                </div>
                                <span class="badge">{{ $alumne->Puntuacio }} {{ $alumne->Puntuacio === 1 ? 'punt' : 'punts' }}</span>
                            </li>
                        @empty
                            <li class="alert_msg">No hi ha alumnes en aquesta aula.</li>
                        @endforelse
                    </ol>
                </section>
            @endif
        @else
            <section class="div_general div_llista">
                <header>
                    <h3 class="text_fitxa text_indicacio">Classificació general</h3>
                    <span class="badge comptador_de_indicacio">
                        {{ $alumnes->count() }} {{ $alumnes->count() === 1 ? 'alumne' : 'alumnes' }}
                    </span>
                </header>
                <ol>
                    @forelse ($alumnes as $alumne)
                        <li
                            class="objecte_llista {{ $seleccionat?->id === $alumne->id ? 'seleccionat' : '' }}"
                            style="cursor: pointer;"
                            onclick="window.location='{{ route('admin.consultar_ranquing', ['vista' => 'alumnes', 'buscar' => $buscar, 'classe' => $classe, 'seleccionat' => $alumne->id]) }}'"
                        >
                            <span class="posicio_cercle">{{ $posicions[$alumne->id] }}</span>
                            <div class="llista_info">
                                <strong>{{ $alumne->Nom }} {{ $alumne->Cognom }}</strong>
                                <span class="llista_subtext">{{ $alumne->GrupClasse }} · {{ $alumne->DNI_NIE }}</span>
                            </div>
                            <span class="badge">{{ $alumne->Puntuacio }} {{ $alumne->Puntuacio === 1 ? 'punt' : 'punts' }}</span>
                        </li>
                    @empty
                        <li class="alert_msg">No s'han trobat alumnes.</li>
                    @endforelse
                </ol>
            </section>

            @if ($seleccionat)
                <section class="div_general">
                    <header>
                        <h3 class="text_fitxa">Resum de l'alumne</h3>
                        <span class="badge">{{ $posicioSeleccionat }}a posició</span>
                    </header>
                    <p><strong class="clau_text">Nom i cognom:</strong> <span class="valor_text">{{ $seleccionat->Nom }} {{ $seleccionat->Cognom }}</span></p>
                    <p><strong class="clau_text">DNI/NIE:</strong> <span class="valor_text">{{ $seleccionat->DNI_NIE }}</span></p>
                    <p><strong class="clau_text">Classe:</strong> <span class="valor_text">{{ $seleccionat->GrupClasse }}</span></p>
                    <p><strong class="clau_text">Correu:</strong> <span class="valor_text">{{ $seleccionat->Correu }}</span></p>
                    <p><strong class="clau_text">Puntuació:</strong> <span class="valor_text">{{ $seleccionat->Puntuacio }} punts</span></p>

                    <p class="alert_msg">El rànquing utilitza la puntuació acumulada de cada alumne (+1 punt per validació correcta).</p>
                </section>
            @endif
        @endif
    </main>
</body>
</html>
