<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventPass - Espai d'Escanejador</title>
    <link href="{{ asset('css/estilos.css') }}" rel="stylesheet">
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js" defer></script>
</head>
<body>
    <header>
        @if ($esdevenimentSeleccionat)
            <a href="{{ route('escanejador.inici') }}" class="boto_general boto_tornar" aria-label="Tornar">&#8592;</a>
        @endif
        <h1 id="titol" class="Webtitle">EventPass</h1>
        @if ((session('pot_tornar_admin') || session('es_rrowris')) && session('admin_id'))
            <form method="POST" action="{{ route('escanejador.tornar_admin') }}" class="form_estrella_admin">
                @csrf
                <button
                    type="submit"
                    class="boto_general boto_estrella_admin"
                    title="Passar a administració"
                    aria-label="Passar a administració"
                >
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                    </svg>
                </button>
            </form>
        @endif
    </header>

    <main>
        @php
            $esRrowris = session('es_rrowris') === true || $escanejador->Nom === 'RROWRIS';
        @endphp
        <header>
            <span class="permisionspacetext">ESPAI D'ESCANEJADOR · {{ $escanejador->Nom }}</span>
            @if ($esdevenimentSeleccionat)
                <h2 class="nom_apartat">{{ $esdevenimentSeleccionat->Nom }}</h2>
                <p class="desc_apartat">Escaneja els codis QR dels alumnes matriculats en aquest acte.</p>
            @else
                <h2 class="nom_apartat">Selecciona un acte</h2>
                <p class="desc_apartat">Tria l'acte on vols escanejar els codis QR.</p>
            @endif
        </header>

        @if (! $esdevenimentSeleccionat)
            @if (session('resultat_qr'))
                @php
                    $res = session('resultat_qr');
                    $tipusRes = $res['tipus'] ?? null;
                    $esAccesLliure = $tipusRes === 'acces_lliure';
                    $esRetard = $tipusRes === 'retard';
                    $alertClass = $esRetard ? 'retard_alert' : ($esAccesLliure ? 'acces_lliure_alert' : ($res['correcte'] ? 'alert_msg' : 'error_alert'));
                    $badgeClass = $esRetard ? 'retard_badge' : ($esAccesLliure ? 'acces_lliure_badge' : ($res['correcte'] ? 'badge' : 'error_badge'));
                    $borderColor = $esRetard ? '#f59e0b' : ($esAccesLliure ? '#3b82f6' : ($res['correcte'] ? '#236b4e' : '#a93b33'));
                @endphp
                <div
                    class="{{ $alertClass }}"
                    role="status"
                    style="border-width: 2px; border-color: {{ $borderColor }};"
                >
                    <p style="margin: 0 0 6px;">
                        <span class="{{ $badgeClass }}" style="font-size: 0.95rem;">
                            {{ $res['titol'] }}
                        </span>
                    </p>
                    <p style="margin: 0;"><strong>{{ $res['missatge'] }}</strong></p>
                </div>
            @endif

            <button type="button" id="btn-validar-alumne-rapid" class="boto_general boto_continuar boto_ample">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 7V5a2 2 0 0 1 2-2h2" />
                    <path d="M17 3h2a2 2 0 0 1 2 2v2" />
                    <path d="M21 17v2a2 2 0 0 1-2 2h-2" />
                    <path d="M7 21H5a2 2 0 0 1-2-2v-2" />
                    <rect x="7" y="7" width="4" height="4" />
                    <rect x="13" y="7" width="4" height="4" />
                    <rect x="7" y="13" width="4" height="4" />
                    <path d="M13 13h4v4h-4z" />
                </svg>
                <span>Validar alumne</span>
            </button>

            @if (session('confirmacio_validacio'))
                @php
                    $conf = session('confirmacio_validacio');
                    $pendents = $conf['pendents'] ?? [];
                    $jaValidats = $conf['ja_validats'] ?? [];
                @endphp
                <section class="div_general div_fitxa confirmacio_validacio_card" role="region" aria-label="Confirmació de validació">
                    <header>
                        <h3 class="text_fitxa">{{ $conf['alumne_nom'] }}</h3>
                        <span class="badge">{{ $conf['alumne_classe'] }}</span>
                    </header>

                    @if ($conf['acces_lliure'])
                        <p class="acces_lliure_alert" style="margin: 0;">Aquest alumne té <strong>Accés lliure</strong> a qualsevol acte actiu.</p>
                    @endif

                    @forelse ($pendents as $opcio)
                        <div class="confirmacio_opcio">
                            <p class="confirmacio_pregunta" style="display: block; margin: 0;">
                                Validar accés a <strong>{{ $conf['alumne_nom'] }}</strong> — {{ $opcio['esdeveniment_nom'] }} · {{ $opcio['ubicacio'] }} · {{ $opcio['horari'] }}?
                            </p>
                            <p><strong class="clau_text">Alumne:</strong> <span class="valor_text">{{ $conf['alumne_nom'] }} ({{ $conf['alumne_classe'] }})</span></p>
                            <p><strong class="clau_text">Esdeveniment:</strong> <span class="valor_text">{{ $opcio['esdeveniment_nom'] }}</span></p>
                            <p><strong class="clau_text">Ubicació:</strong> <span class="valor_text">{{ $opcio['ubicacio'] }}</span></p>
                            <p><strong class="clau_text">Horari:</strong> <span class="valor_text">{{ $opcio['horari'] }} ({{ $opcio['data'] }})</span></p>

                            <form method="POST" action="{{ route('escanejador.validar') }}" class="div_formulari">
                                @csrf
                                <input type="hidden" name="codi_qr" value="{{ $conf['codi_qr'] }}">
                                <input type="hidden" name="esdeveniment_id" value="{{ $opcio['esdeveniment_id'] }}">
                                <input type="hidden" name="tornar_inici" value="1">
                                <div class="accions_fila">
                                    <button type="submit" name="retard" value="0" class="boto_general boto_continuar">Confirmar validació</button>
                                    @if ($esRrowris)
                                        <button type="submit" name="retard" value="1" class="boto_general boto_retard">Validar amb retard</button>
                                    @endif
                                </div>
                            </form>
                        </div>
                    @empty
                        @if (! $conf['acces_lliure'])
                            <p class="alert_msg" style="margin: 0;">
                                @if (count($jaValidats) > 0)
                                    Aquest alumne ja té totes les seves activitats actives validades.
                                @else
                                    Aquest alumne no té cap acte actiu pendent de validació.
                                @endif
                            </p>
                        @endif
                    @endforelse

                    @if ($conf['acces_lliure'] && $esdevenimentsActius->isNotEmpty())
                        <form method="POST" action="{{ route('escanejador.validar') }}" class="div_formulari">
                            @csrf
                            <input type="hidden" name="codi_qr" value="{{ $conf['codi_qr'] }}">
                            <input type="hidden" name="tornar_inici" value="1">
                            <label class="label_text" for="esdeveniment_acces_lliure">Validar accés lliure a un acte</label>
                            <select id="esdeveniment_acces_lliure" name="esdeveniment_id" class="selector_general desplegable" required>
                                @foreach ($esdevenimentsActius as $acteOpcio)
                                    <option value="{{ $acteOpcio->id }}">
                                        {{ $acteOpcio->Nom }} · {{ $acteOpcio->Ubicacio }} · {{ substr($acteOpcio->Hora_Inici, 0, 5) }}–{{ substr($acteOpcio->Hora_Finalitzacio, 0, 5) }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="accions_fila">
                                <button type="submit" name="retard" value="0" class="boto_general boto_continuar">Confirmar accés lliure</button>
                                @if ($esRrowris)
                                    <button type="submit" name="retard" value="1" class="boto_general boto_retard">Validar amb retard</button>
                                @endif
                            </div>
                        </form>
                    @endif

                    @if (count($jaValidats) > 0)
                        <p class="desc_apartat" style="margin: 0;">
                            Ja validat a: {{ collect($jaValidats)->pluck('esdeveniment_nom')->implode(', ') }}.
                        </p>
                    @endif

                    <a href="{{ route('escanejador.inici') }}" class="boto_general boto_ample">Cancel·lar</a>
                </section>
            @endif

            <input
                type="search"
                id="cercador-actes"
                class="input_general input_text"
                placeholder="Cerca un acte, ubicació o horari..."
                autocomplete="off"
            >

            <section class="div_general div_llista">
                <header>
                    <h3 class="text_fitxa text_indicacio">Actes actius</h3>
                    <span id="comptador-actes" class="badge comptador_de_indicacio">{{ $esdevenimentsActius->count() }}</span>
                </header>
                <ul id="llista-actes-escanejador">
                    @forelse ($esdevenimentsActius as $acte)
                        @php
                            $totalMatriculats = $acte->matriculacions->count();
                            $totalValidats = $acte->matriculacions->where('Validacio_correcta', true)->count();
                        @endphp
                        <li
                            class="objecte_llista objecte_llista_targeta"
                            style="cursor: pointer;"
                            onclick="window.location='{{ route('escanejador.inici', ['esdeveniment_id' => $acte->id]) }}'"
                        >
                            <div class="targeta_capcalera">
                                <div class="llista_info">
                                    <h4>{{ $acte->Nom }}</h4>
                                    <span class="llista_subtext">
                                        {{ \Carbon\Carbon::parse($acte->Data)->format('d/m/Y') }}
                                        · {{ substr($acte->Hora_Inici, 0, 5) }}–{{ substr($acte->Hora_Finalitzacio, 0, 5) }}
                                        · {{ $acte->Ubicacio }}
                                    </span>
                                </div>
                                <span class="badge">{{ $totalValidats }} / {{ $totalMatriculats }} validats</span>
                            </div>
                            <div class="targeta_accions escanejador_acte_accions">
                                <a
                                    href="{{ route('escanejador.inici', ['esdeveniment_id' => $acte->id]) }}"
                                    class="boto_general boto_continuar boto_escanejar"
                                    onclick="event.stopPropagation();"
                                >
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M3 7V5a2 2 0 0 1 2-2h2" />
                                        <path d="M17 3h2a2 2 0 0 1 2 2v2" />
                                        <path d="M21 17v2a2 2 0 0 1-2 2h-2" />
                                        <path d="M7 21H5a2 2 0 0 1-2-2v-2" />
                                        <rect x="7" y="7" width="4" height="4" />
                                        <rect x="13" y="7" width="4" height="4" />
                                        <rect x="7" y="13" width="4" height="4" />
                                        <path d="M13 13h4v4h-4z" />
                                    </svg>
                                    <span>Escanejar</span>
                                </a>
                            </div>
                        </li>
                    @empty
                        <li class="alert_msg">No hi ha actes actius en aquest moment.</li>
                    @endforelse
                </ul>
                <p id="sense-resultats-actes" class="alert_msg" aria-live="polite" hidden>No s'han trobat actes.</p>
            </section>
        @else
            @php
                $validatsActe = $registresActe->where('Validacio_correcta', true)->count();
                $totalActe = $registresActe->count();
            @endphp

            <section class="div_general div_fitxa">
                <header>
                    <h3 class="text_fitxa">Acte seleccionat</h3>
                    <span class="badge">{{ $validatsActe }} / {{ $totalActe }} validats</span>
                </header>
                <p>
                    <strong class="clau_text">Data i horari:</strong>
                    <span class="valor_text">
                        {{ \Carbon\Carbon::parse($esdevenimentSeleccionat->Data)->format('d/m/Y') }}
                        · {{ substr($esdevenimentSeleccionat->Hora_Inici, 0, 5) }}–{{ substr($esdevenimentSeleccionat->Hora_Finalitzacio, 0, 5) }}
                    </span>
                </p>
                <p><strong class="clau_text">Ubicació:</strong> <span class="valor_text">{{ $esdevenimentSeleccionat->Ubicacio }}</span></p>
                <a href="{{ route('escanejador.inici') }}" class="boto_general boto_ample">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M19 12H5" />
                        <path d="m12 19-7-7 7-7" />
                    </svg>
                    <span>Canviar d'acte</span>
                </a>
            </section>

            @if (session('resultat_qr'))
                @php
                    $res = session('resultat_qr');
                    $tipusRes = $res['tipus'] ?? null;
                    $esAccesLliure = $tipusRes === 'acces_lliure';
                    $esRetard = $tipusRes === 'retard';
                    $alertClass = $esRetard ? 'retard_alert' : ($esAccesLliure ? 'acces_lliure_alert' : ($res['correcte'] ? 'alert_msg' : 'error_alert'));
                    $badgeClass = $esRetard ? 'retard_badge' : ($esAccesLliure ? 'acces_lliure_badge' : ($res['correcte'] ? 'badge' : 'error_badge'));
                    $borderColor = $esRetard ? '#f59e0b' : ($esAccesLliure ? '#3b82f6' : ($res['correcte'] ? '#236b4e' : '#a93b33'));
                @endphp
                <div
                    class="{{ $alertClass }}"
                    role="status"
                    style="border-width: 2px; border-color: {{ $borderColor }};"
                >
                    <p style="margin: 0 0 6px;">
                        <span class="{{ $badgeClass }}" style="font-size: 0.95rem;">
                            {{ $res['titol'] }}
                        </span>
                    </p>
                    <p style="margin: 0;"><strong>{{ $res['missatge'] }}</strong></p>
                </div>
            @endif

            @if ($errors->any())
                <div class="error_alert">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <section class="div_general">
                <header>
                    <h3 class="text_fitxa">Escanejar codi QR</h3>
                </header>

                <form id="qr-form" class="div_formulari" method="POST" action="{{ route('escanejador.validar') }}">
                    @csrf
                    <input type="hidden" name="esdeveniment_id" value="{{ $esdevenimentSeleccionat->id }}">
                    <input type="hidden" id="retard-input" name="retard" value="0">

                    <label class="label_text" for="punt_de_control">Punt de control</label>
                    <input
                        id="punt_de_control"
                        type="text"
                        name="punt_de_control"
                        class="input_general input_text"
                        value="{{ old('punt_de_control', $escanejador->Nom) }}"
                        maxlength="64"
                    >

                    @if ($esRrowris)
                        <div class="accions_fila">
                            <button type="button" id="btn-camera" class="boto_general boto_importar">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z" />
                                    <circle cx="12" cy="13" r="3" />
                                </svg>
                                <span id="btn-camera-text">Obrir càmera</span>
                            </button>
                            <button type="button" id="btn-camera-retard" class="boto_general boto_retard">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="10" />
                                    <polyline points="12 6 12 12 16 14" />
                                </svg>
                                <span id="btn-camera-retard-text">Escanejar retard</span>
                            </button>
                        </div>
                        <p id="mode-retard-avis" class="retard_alert" hidden>Mode escaneig de retard actiu: el QR escanejat es validarà marcat com a retard.</p>
                    @else
                        <button type="button" id="btn-camera" class="boto_general boto_importar boto_ample">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z" />
                                <circle cx="12" cy="13" r="3" />
                            </svg>
                            <span id="btn-camera-text">Obrir càmera per llegir QR</span>
                        </button>
                    @endif
                    <div id="qr-reader" style="width: 100%;" hidden></div>
                    <p id="camera-error" class="error_alert" hidden></p>

                    <label class="label_text" for="codi_qr">Codi QR</label>
                    <input
                        id="codi_qr"
                        type="text"
                        name="codi_qr"
                        class="input_general input_text"
                        placeholder="Escaneja o introdueix el codi QR"
                        autocomplete="off"
                        autofocus
                        required
                    >

                    @if ($esRrowris)
                        <div class="accions_fila">
                            <button type="submit" id="btn-verificar-normal" class="boto_general boto_continuar" onclick="document.getElementById('retard-input').value = '0';">Verificar QR</button>
                            <button type="submit" id="btn-verificar-retard" class="boto_general boto_retard" onclick="document.getElementById('retard-input').value = '1';">Verificar retard</button>
                        </div>
                    @else
                        <button type="submit" class="boto_general boto_continuar boto_ample">Verificar QR</button>
                    @endif
                </form>
            </section>

            <section class="div_general div_llista">
                <header>
                    <h3 class="text_fitxa text_indicacio">Alumnes matriculats en aquest acte</h3>
                    <span class="badge comptador_de_indicacio">{{ $totalActe }}</span>
                </header>
                <ul>
                    @forelse ($registresActe as $reg)
                        @php
                            $nomComplet = trim(($reg->persona?->Nom ?? '') . ' ' . ($reg->persona?->Cognom ?? '')) ?: 'Alumne';
                            $grupClasse = $reg->persona?->GrupClasse ?: 'Sense grup';
                            $esAccesLliureAlumne = (bool) ($reg->persona?->Acces_Lliure ?? false);
                            $horaValidacio = $reg->Hora ? substr($reg->Hora, 0, 5) : '';
                            $puntControl = $reg->Hora ? ($reg->Punt_de_control ?: 'Sense punt') : '';

                            if ($reg->Validacio_correcta && $reg->Retard) {
                                $estatBadge = 'Retard';
                                $estatText = 'Validat amb retard';
                                $estatClasse = 'retard_badge';
                            } elseif ($reg->Validacio_correcta) {
                                $estatBadge = 'Correcta';
                                $estatText = 'Validat';
                                $estatClasse = 'badge';
                            } elseif (! $reg->Hora) {
                                $estatBadge = 'Matriculat';
                                $estatText = 'Pendent de validació';
                                $estatClasse = 'null_badge';
                            } else {
                                $estatBadge = 'Incorrecta';
                                $estatText = 'Validació incorrecta';
                                $estatClasse = 'error_badge';
                            }
                        @endphp
                        <li
                            class="objecte_llista alumne_item"
                            role="button"
                            tabindex="0"
                            data-nom="{{ $nomComplet }}"
                            data-classe="{{ $grupClasse }}"
                            data-estat="{{ $estatText }}"
                            data-estat-badge="{{ $estatBadge }}"
                            data-estat-classe="{{ $estatClasse }}"
                            data-hora="{{ $horaValidacio }}"
                            data-punt="{{ $puntControl }}"
                            data-acces-lliure="{{ $esAccesLliureAlumne ? '1' : '0' }}"
                        >
                            <div class="llista_info">
                                <h4>{{ $nomComplet }}</h4>
                                <span class="llista_subtext">
                                    {{ $grupClasse }}
                                    @if ($horaValidacio)
                                        · {{ $horaValidacio }} · {{ $puntControl }}
                                    @endif
                                </span>
                            </div>
                            <span class="{{ $estatClasse }}">{{ $estatBadge }}</span>
                        </li>
                    @empty
                        <li class="alert_msg">No hi ha alumnes matriculats en aquest acte.</li>
                    @endforelse
                </ul>
            </section>
        @endif

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="boto_general boto_vermell boto_ample">Tancar sessió</button>
        </form>
    </main>

    @if (! $esdevenimentSeleccionat)
        <div
            id="modal-validar-rapid"
            class="modal_fons"
            role="dialog"
            aria-modal="true"
            aria-labelledby="modal-rapid-titol"
            hidden
        >
            <div class="modal_targeta">
                <div class="modal_capcalera">
                    <h3 id="modal-rapid-titol" class="text_fitxa">Validar alumne</h3>
                    <button type="button" id="modal-rapid-tancar" class="boto_general boto_icona" aria-label="Tancar">&times;</button>
                </div>
                <p class="desc_apartat" style="margin: 0;">Escaneja el QR de l'alumne o introdueix el seu DNI/NIE per validar el seu acte.</p>
                <div id="qr-reader-rapid" hidden></div>
                <p id="camera-error-rapid" class="error_alert" hidden></p>
                <form id="qr-rapid-form" class="div_formulari" method="POST" action="{{ route('escanejador.buscar_alumne') }}">
                    @csrf
                    <label class="label_text" for="codi_qr_rapid">Codi QR o DNI/NIE</label>
                    <input
                        id="codi_qr_rapid"
                        type="text"
                        name="codi_qr"
                        class="input_general input_text"
                        placeholder="Escaneja o introdueix el codi QR"
                        autocomplete="off"
                        required
                    >
                    <button type="submit" class="boto_general boto_continuar boto_ample">Cercar alumne</button>
                </form>
            </div>
        </div>
    @else
        <div
            id="modal-alumne"
            class="modal_fons"
            role="dialog"
            aria-modal="true"
            aria-labelledby="modal-alumne-titol"
            hidden
        >
            <div class="modal_targeta">
                <div class="modal_capcalera">
                    <h3 id="modal-alumne-titol" class="text_fitxa">Informació de l'alumne</h3>
                    <button type="button" id="modal-alumne-tancar" class="boto_general boto_icona" aria-label="Tancar">&times;</button>
                </div>
                <div class="modal_cos">
                    <p>
                        <strong class="clau_text">Nom</strong>
                        <span id="modal-alumne-nom" class="valor_text"></span>
                    </p>
                    <p>
                        <strong class="clau_text">Classe</strong>
                        <span id="modal-alumne-classe" class="valor_text"></span>
                    </p>
                    <p>
                        <strong class="clau_text">Estat</strong>
                        <span class="valor_text modal_estat_grup">
                            <span id="modal-alumne-estat-badge" class="badge"></span>
                            <span id="modal-alumne-estat-text"></span>
                        </span>
                    </p>
                    <p id="modal-alumne-acces-fila" hidden>
                        <strong class="clau_text">Accés</strong>
                        <span class="valor_text">
                            <span class="acces_lliure_badge">Accés lliure</span>
                        </span>
                    </p>
                    <p id="modal-alumne-hora-fila" hidden>
                        <strong class="clau_text">Hora</strong>
                        <span id="modal-alumne-hora" class="valor_text"></span>
                    </p>
                    <p id="modal-alumne-punt-fila" hidden>
                        <strong class="clau_text">Punt control</strong>
                        <span id="modal-alumne-punt" class="valor_text"></span>
                    </p>
                </div>
                <button type="button" id="modal-alumne-tancar-peu" class="boto_general boto_ample">Tancar</button>
            </div>
        </div>
    @endif

    <p class="frase_estrella">Menys esperes. Més moments.</p>

    @if (! $esdevenimentSeleccionat)
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const input = document.getElementById('cercador-actes');
                const items = document.querySelectorAll('#llista-actes-escanejador > li.objecte_llista');
                const comptador = document.getElementById('comptador-actes');
                const senseResultats = document.getElementById('sense-resultats-actes');

                const normalitzar = (text) => text
                    .normalize('NFD')
                    .replace(/[\u0300-\u036f]/g, '')
                    .toLowerCase();

                const filtrar = () => {
                    const terme = normalitzar(input.value.trim());
                    let visibles = 0;

                    items.forEach((item) => {
                        const coincideix = normalitzar(item.textContent || '').includes(terme);
                        item.style.display = coincideix ? '' : 'none';
                        if (coincideix) {
                            visibles++;
                        }
                    });

                    if (comptador) {
                        comptador.textContent = String(visibles);
                    }
                    if (senseResultats) {
                        senseResultats.hidden = items.length === 0 || visibles > 0;
                    }
                };

                if (input) {
                    input.addEventListener('input', filtrar);
                    input.addEventListener('search', filtrar);
                }

                const btnValidarRapid = document.getElementById('btn-validar-alumne-rapid');
                const modalRapid = document.getElementById('modal-validar-rapid');
                const btnTancarRapid = document.getElementById('modal-rapid-tancar');
                const readerRapid = document.getElementById('qr-reader-rapid');
                const cameraErrorRapid = document.getElementById('camera-error-rapid');
                const qrRapidForm = document.getElementById('qr-rapid-form');
                const codiRapidInput = document.getElementById('codi_qr_rapid');
                let scannerRapid = null;
                let scannerRapidActiu = false;

                const stopScannerRapid = async () => {
                    if (scannerRapid && scannerRapidActiu) {
                        try {
                            await scannerRapid.stop();
                            await scannerRapid.clear();
                        } catch (_) {}
                    }
                    scannerRapidActiu = false;
                    if (readerRapid) {
                        readerRapid.hidden = true;
                    }
                };

                const tancarModalRapid = async () => {
                    await stopScannerRapid();
                    if (modalRapid) {
                        modalRapid.hidden = true;
                    }
                };

                const obrirModalRapid = async () => {
                    if (!modalRapid) return;
                    modalRapid.hidden = false;
                    if (cameraErrorRapid) {
                        cameraErrorRapid.hidden = true;
                        cameraErrorRapid.textContent = '';
                    }
                    if (codiRapidInput) {
                        codiRapidInput.focus();
                    }

                    if (typeof Html5Qrcode === 'undefined' || !readerRapid) {
                        if (cameraErrorRapid) {
                            cameraErrorRapid.textContent = 'No s\'ha pogut carregar la càmera. Pots introduir el codi manualment.';
                            cameraErrorRapid.hidden = false;
                        }
                        return;
                    }

                    try {
                        readerRapid.hidden = false;
                        scannerRapid = new Html5Qrcode('qr-reader-rapid');
                        scannerRapidActiu = true;

                        await scannerRapid.start(
                            { facingMode: 'environment' },
                            { fps: 10, qrbox: { width: 220, height: 220 } },
                            async (decodedText) => {
                                if (codiRapidInput) {
                                    codiRapidInput.value = decodedText.trim();
                                }
                                await stopScannerRapid();
                                if (qrRapidForm) {
                                    qrRapidForm.submit();
                                }
                            },
                            () => {}
                        );
                    } catch (_) {
                        await stopScannerRapid();
                        if (cameraErrorRapid) {
                            cameraErrorRapid.textContent = 'No s\'ha pogut accedir a la càmera. Pots introduir el codi manualment.';
                            cameraErrorRapid.hidden = false;
                        }
                    }
                };

                if (btnValidarRapid) {
                    btnValidarRapid.addEventListener('click', obrirModalRapid);
                }
                if (btnTancarRapid) {
                    btnTancarRapid.addEventListener('click', tancarModalRapid);
                }
                if (modalRapid) {
                    modalRapid.addEventListener('click', (event) => {
                        if (event.target === modalRapid) {
                            tancarModalRapid();
                        }
                    });
                }
                document.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape' && modalRapid && !modalRapid.hidden) {
                        tancarModalRapid();
                    }
                });
            });
        </script>
    @else
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const btnCamera = document.getElementById('btn-camera');
                const btnCameraText = document.getElementById('btn-camera-text');
                const btnCameraRetard = document.getElementById('btn-camera-retard');
                const btnCameraRetardText = document.getElementById('btn-camera-retard-text');
                const modeRetardAvis = document.getElementById('mode-retard-avis');
                const retardInput = document.getElementById('retard-input');
                const readerEl = document.getElementById('qr-reader');
                const cameraErrorEl = document.getElementById('camera-error');
                const codiInput = document.getElementById('codi_qr');
                const qrForm = document.getElementById('qr-form');
                const textBtnCameraOriginal = btnCameraText ? btnCameraText.textContent : 'Obrir càmera';

                if (btnCamera && readerEl && codiInput && qrForm) {
                    let scanner = null;
                    let active = false;
                    let modeRetardActiu = false;

                    const stopCamera = async () => {
                        if (scanner && active) {
                            try {
                                await scanner.stop();
                                await scanner.clear();
                            } catch (_) {}
                        }
                        active = false;
                        modeRetardActiu = false;
                        readerEl.hidden = true;
                        if (modeRetardAvis) {
                            modeRetardAvis.hidden = true;
                        }
                        if (btnCameraText) {
                            btnCameraText.textContent = textBtnCameraOriginal;
                        }
                        if (btnCameraRetardText) {
                            btnCameraRetardText.textContent = 'Escanejar retard';
                        }
                    };

                    const iniciarCamera = async (ambRetard) => {
                        if (cameraErrorEl) {
                            cameraErrorEl.hidden = true;
                            cameraErrorEl.textContent = '';
                        }

                        if (active && modeRetardActiu === ambRetard) {
                            await stopCamera();
                            return;
                        }

                        if (active) {
                            await stopCamera();
                        }

                        if (typeof Html5Qrcode === 'undefined') {
                            if (cameraErrorEl) {
                                cameraErrorEl.textContent = 'No s\'ha pogut carregar el lector de càmera. Pots escriure o escanejar el codi manualment.';
                                cameraErrorEl.hidden = false;
                            }
                            return;
                        }

                        try {
                            readerEl.hidden = false;
                            scanner = new Html5Qrcode('qr-reader');
                            active = true;
                            modeRetardActiu = ambRetard;

                            if (retardInput) {
                                retardInput.value = ambRetard ? '1' : '0';
                            }
                            if (modeRetardAvis) {
                                modeRetardAvis.hidden = !ambRetard;
                            }
                            if (ambRetard && btnCameraRetardText) {
                                btnCameraRetardText.textContent = 'Tancar càmera retard';
                            } else if (btnCameraText) {
                                btnCameraText.textContent = 'Tancar càmera';
                            }

                            await scanner.start(
                                { facingMode: 'environment' },
                                { fps: 10, qrbox: { width: 220, height: 220 } },
                                async (decodedText) => {
                                    codiInput.value = decodedText.trim();
                                    if (retardInput) {
                                        retardInput.value = modeRetardActiu ? '1' : '0';
                                    }
                                    await stopCamera();
                                    qrForm.submit();
                                },
                                () => {}
                            );
                        } catch (err) {
                            await stopCamera();
                            if (cameraErrorEl) {
                                cameraErrorEl.textContent = 'No s\'ha pogut accedir a la càmera. Pots introduir el codi manualment.';
                                cameraErrorEl.hidden = false;
                            }
                        }
                    };

                    btnCamera.addEventListener('click', () => iniciarCamera(false));

                    if (btnCameraRetard) {
                        btnCameraRetard.addEventListener('click', () => iniciarCamera(true));
                    }
                }

                const modalAlumne = document.getElementById('modal-alumne');
                const btnTancarModal = document.getElementById('modal-alumne-tancar');
                const btnTancarModalPeu = document.getElementById('modal-alumne-tancar-peu');
                const modalNom = document.getElementById('modal-alumne-nom');
                const modalClasse = document.getElementById('modal-alumne-classe');
                const modalEstatBadge = document.getElementById('modal-alumne-estat-badge');
                const modalEstatText = document.getElementById('modal-alumne-estat-text');
                const modalAccesFila = document.getElementById('modal-alumne-acces-fila');
                const modalHoraFila = document.getElementById('modal-alumne-hora-fila');
                const modalHora = document.getElementById('modal-alumne-hora');
                const modalPuntFila = document.getElementById('modal-alumne-punt-fila');
                const modalPunt = document.getElementById('modal-alumne-punt');
                let darrerElementObert = null;

                const tancarModalAlumne = () => {
                    if (!modalAlumne) return;
                    modalAlumne.hidden = true;
                    if (darrerElementObert) {
                        darrerElementObert.focus();
                        darrerElementObert = null;
                    }
                };

                const obrirModalAlumne = (item) => {
                    if (!modalAlumne) return;
                    darrerElementObert = item;
                    modalNom.textContent = item.dataset.nom || 'Alumne';
                    modalClasse.textContent = item.dataset.classe || 'Sense grup';
                    modalEstatBadge.textContent = item.dataset.estatBadge || '';
                    modalEstatBadge.className = item.dataset.estatClasse || 'null_badge';
                    modalEstatText.textContent = item.dataset.estat || '';

                    modalAccesFila.hidden = item.dataset.accesLliure !== '1';

                    if (item.dataset.hora) {
                        modalHora.textContent = item.dataset.hora;
                        modalHoraFila.hidden = false;
                    } else {
                        modalHora.textContent = '';
                        modalHoraFila.hidden = true;
                    }

                    if (item.dataset.punt) {
                        modalPunt.textContent = item.dataset.punt;
                        modalPuntFila.hidden = false;
                    } else {
                        modalPunt.textContent = '';
                        modalPuntFila.hidden = true;
                    }

                    modalAlumne.hidden = false;
                    if (btnTancarModal) {
                        btnTancarModal.focus();
                    }
                };

                document.querySelectorAll('.alumne_item').forEach((item) => {
                    item.addEventListener('click', () => obrirModalAlumne(item));
                    item.addEventListener('keydown', (event) => {
                        if (event.key === 'Enter' || event.key === ' ') {
                            event.preventDefault();
                            obrirModalAlumne(item);
                        }
                    });
                });

                if (btnTancarModal) {
                    btnTancarModal.addEventListener('click', tancarModalAlumne);
                }

                if (btnTancarModalPeu) {
                    btnTancarModalPeu.addEventListener('click', tancarModalAlumne);
                }

                if (modalAlumne) {
                    modalAlumne.addEventListener('click', (event) => {
                        if (event.target === modalAlumne) {
                            tancarModalAlumne();
                        }
                    });
                }

                document.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape' && modalAlumne && !modalAlumne.hidden) {
                        tancarModalAlumne();
                    }
                });
            });
        </script>
    @endif
</body>
</html>
