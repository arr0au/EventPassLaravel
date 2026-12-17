<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventPass - Consultar assistents</title>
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
            <h2 id="titolpetit" class="nom_apartat">Consultar assistents</h2>
            <p id="text-petit-titol" class="desc_apartat">Consulta les persones associades a cada acte.</p>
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

        <form method="GET" action="{{ route('admin.consultar_assistents') }}">
            <label class="label_text" for="esdeveniment_id">Acte</label>
            <select id="esdeveniment_id" name="esdeveniment_id" class="selector_general desplegable" onchange="this.form.submit()">
                @forelse ($esdeveniments as $esdeveniment)
                    <option value="{{ $esdeveniment->id }}" @selected($esdevenimentSeleccionat?->id === $esdeveniment->id)>
                        {{ $esdeveniment->Nom }} - {{ \Carbon\Carbon::parse($esdeveniment->Data)->format('d/m/Y') }}
                    </option>
                @empty
                    <option value="">No hi ha actes registrats</option>
                @endforelse
            </select>
            <input type="hidden" name="tipus" value="{{ $tipus }}">
        </form>

        {{-- <nav class="nav_petit">
            @foreach (['tots' => 'Tothom', 'alumne' => 'Alumnes', 'convidat' => 'Convidats'] as $valor => $etiqueta)
                <a href="{{ route('admin.consultar_assistents', ['esdeveniment_id' => $esdevenimentSeleccionat?->id, 'tipus' => $valor]) }}">
                    <button type="button" class="boto_general {{ $tipus === $valor ? 'active' : '' }}">{{ $etiqueta }}</button>
                </a>
            @endforeach
        </nav> --}}

        <div class="cartes">
            <article>
                <strong>{{ $totalPersonesUniques }}</strong>
                <span>persones úniques</span>
            </article>
            <article>
                <strong>{{ $totalRegistres }}</strong>
                <span>registres de validació</span>
            </article>
        </div>

        <section class="div_general">
            <header>
                <h3 class="text_fitxa">Exportar assistència (CSV)</h3>
            </header>
            <div class="accions_fila">
                <a
                    href="{{ route('admin.exportar.assistencia') }}"
                    class="boto_general boto_descarregar boto_compacte"
                >
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                        <polyline points="7 10 12 15 17 10" />
                        <line x1="12" y1="15" x2="12" y2="3" />
                    </svg>
                    <span>Exportar tots els alumnes (CSV)</span>
                </a>
                @if ($esdevenimentSeleccionat)
                    <a
                        href="{{ route('admin.exportar.assistencia', ['esdeveniment_id' => $esdevenimentSeleccionat->id]) }}"
                        class="boto_general boto_descarregar boto_compacte"
                    >
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                            <polyline points="7 10 12 15 17 10" />
                            <line x1="12" y1="15" x2="12" y2="3" />
                        </svg>
                        <span>Exportar aquest acte (CSV)</span>
                    </a>
                @endif
            </div>
            @if ($classes->isNotEmpty())
                <form class="exportar_classe_form" method="GET" action="{{ route('admin.exportar.assistencia') }}">
                    <select id="exportar_classe" name="classe" class="selector_general desplegable" aria-label="Selecciona una classe per exportar" required>
                        <option value="" disabled selected>Selecciona una classe...</option>
                        @foreach ($classes as $classeNom)
                            <option value="{{ $classeNom }}">{{ $classeNom }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="boto_general boto_continuar boto_compacte">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                            <polyline points="7 10 12 15 17 10" />
                            <line x1="12" y1="15" x2="12" y2="3" />
                        </svg>
                        <span>Exportar classe (CSV)</span>
                    </button>
                </form>
            @endif
        </section>

        <section class="div_general div_llista">
            <header>
                <h3 class="text_fitxa text_indicacio">Assistents</h3>
                <span class="badge comptador_de_indicacio">{{ $totalAlumnes }} alumnes{{-- - {{ $totalConvidats }} convidats --}}</span>
            </header>
            <p class="desc_apartat">Es mostra l'última validació registrada de cada persona.</p>
            <ul>
                @forelse ($assistents as $dni => $dades)
                    @php
                        $ultim = $dades['ultim'];
                        $persona = $dades['persona'];
                    @endphp
                    @continue($ultim->Tipus_Persona === 'convidat')
                    <li
                        class="objecte_llista {{ $assistentSeleccionat && $assistentSeleccionat['ultim']->persona_id === $dni ? 'seleccionat' : '' }}"
                        style="cursor: pointer;"
                        onclick="window.location='{{ route('admin.consultar_assistents', ['esdeveniment_id' => $esdevenimentSeleccionat?->id, 'tipus' => $tipus, 'persona_id' => $dni]) }}'"
                    >
                        <div class="llista_info">
                            <h4>{{ $persona?->Nom }} {{ $persona?->Cognom }}</h4>
                            <span class="llista_subtext">{{ $dni }} · {{ ucfirst($ultim->Tipus_Persona) }} · {{ $ultim->Hora ? substr($ultim->Hora, 0, 5) : 'Sense hora' }}</span>
                        </div>
                        @if ($ultim->Validacio_correcta && $ultim->Retard)
                            <span class="retard_badge">Retard</span>
                        @elseif ($ultim->Validacio_correcta)
                            <span class="badge">Correcta</span>
                        @elseif (! $ultim->Hora)
                            <span class="null_badge">Matriculat</span>
                        @else
                            <span class="error_badge">Incorrecta</span>
                        @endif
                    </li>
                @empty
                    <li class="alert_msg">No hi ha assistents registrats per a aquest acte.</li>
                @endforelse
            </ul>
        </section>

        @if ($assistentSeleccionat && $assistentSeleccionat['ultim']->Tipus_Persona !== 'convidat')
            @php
                $ultimSel = $assistentSeleccionat['ultim'];
                $personaSel = $assistentSeleccionat['persona'];
                $registresSel = $assistentSeleccionat['registres'];
            @endphp
            <section class="div_general">
                <header>
                    <h3 class="text_fitxa">Detall de l'assistent</h3>
                    <span class="badge">{{ ucfirst($ultimSel->Tipus_Persona) }}</span>
                </header>
                <p><strong class="clau_text">Nom i cognom:</strong> <span class="valor_text">{{ $personaSel?->Nom }} {{ $personaSel?->Cognom }}</span></p>
                <p><strong class="clau_text">DNI/NIE:</strong> <span class="valor_text">{{ $ultimSel->persona_id }}</span></p>
                <p><strong class="clau_text">Correu:</strong> <span class="valor_text">{{ $personaSel?->Correu ?? '—' }}</span></p>
                <p><strong class="clau_text">Acte:</strong> <span class="valor_text">{{ $esdevenimentSeleccionat?->Nom }} - ID {{ $esdevenimentSeleccionat?->id }}</span></p>

                <header>
                    <h4 class="text_indicacio">Registre de validació</h4>
                    <span class="null_badge">{{ $ultimSel->Data ? \Carbon\Carbon::parse($ultimSel->Data)->format('d/m/Y') : '—' }}</span>
                </header>
                <ul>
                    @foreach ($registresSel as $reg)
                        <li class="objecte_llista objecte_llista_targeta">
                            <div class="targeta_capcalera">
                                <div class="llista_info">
                                    <strong>{{ $reg->Hora ? substr($reg->Hora, 0, 5) : 'Sense hora' }}</strong>
                                    <span class="llista_subtext">{{ $reg->Punt_de_control ?? 'Sense punt' }}</span>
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
                            </div>
                            @if (! $reg->Validacio_correcta)
                                <form method="POST" action="{{ route('admin.consultar_assistents.validar', $reg) }}">
                                    @csrf
                                    <div class="targeta_accions">
                                        <button type="submit" name="retard" value="0" class="boto_general boto_continuar boto_compacte">
                                            Validar assistència
                                        </button>
                                        <button type="submit" name="retard" value="1" class="boto_general boto_retard boto_compacte">
                                            Validar amb retard
                                        </button>
                                    </div>
                                </form>
                            @endif
                        </li>
                    @endforeach
                </ul>
                <p class="alert_msg">
                    Dades de Matriculació: {{ $registresSel->count() }} {{ $registresSel->count() === 1 ? 'registre correspon' : 'registres corresponen' }} a una sola persona.
                </p>
            </section>
        @endif

        @if ($esdevenimentSeleccionat)
            <section class="div_general">
                <header>
                    <h3 class="text_fitxa">Matricular alumne a l'acte</h3>
                </header>
                @if ($alumnesDisponibles->isNotEmpty())
                    <form class="div_formulari" method="POST" action="{{ route('admin.consultar_assistents.store') }}">
                        @csrf
                        <input type="hidden" name="esdeveniment_id" value="{{ $esdevenimentSeleccionat->id }}">

                        <label class="label_text" for="persona_id">Alumne</label>
                        <select id="persona_id" name="persona_id" class="selector_general desplegable" required>
                            @foreach ($alumnesDisponibles as $alumne)
                                <option value="{{ $alumne->DNI_NIE }}">
                                    {{ $alumne->Nom }} {{ $alumne->Cognom }} ({{ $alumne->DNI_NIE }} · {{ $alumne->GrupClasse }})
                                </option>
                            @endforeach
                        </select>

                        <label class="label_text" for="punt_de_control">Punt de control (opcional)</label>
                        <input id="punt_de_control" type="text" name="punt_de_control" class="input_general input_text" placeholder="Ex: Inscripció" maxlength="64">

                        <div class="accions_fila">
                            <button type="submit" name="accio" value="matricular" class="boto_general boto_importar">+ Matricular</button>
                            <button type="submit" name="accio" value="afegir" class="boto_general boto_continuar">Afegir</button>
                        </div>
                        <p class="desc_apartat nota_estadistica">
                            <strong>Afegir</strong> matricula l'alumne i en valida l'assistència a l'acte immediatament (+1 punt).
                        </p>
                    </form>
                @else
                    <p class="alert_msg">Tots els alumnes registrats ja estan matriculats en aquest acte.</p>
                @endif
            </section>
        @endif
    </main>
</body>
</html>