<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventPass - Espai d'Escanejador</title>
    <link href="{{ asset('css/estilos.css') }}" rel="stylesheet">
    @if ($esdevenimentSeleccionat)
        <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js" defer></script>
    @endif
</head>
<body>
    <header>
        @if ($esdevenimentSeleccionat)
            <a href="{{ route('escanejador.inici') }}" class="boto_general boto_tornar" aria-label="Tornar">&#8592;</a>
        @endif
        <h1 id="titol" class="Webtitle">EventPass</h1>
    </header>

    <main>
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
                    $esAccesLliure = ($res['tipus'] ?? null) === 'acces_lliure';
                @endphp
                <div
                    class="{{ $esAccesLliure ? 'acces_lliure_alert' : ($res['correcte'] ? 'alert_msg' : 'error_alert') }}"
                    role="status"
                    style="border-width: 2px; border-color: {{ $esAccesLliure ? '#3b82f6' : ($res['correcte'] ? '#236b4e' : '#a93b33') }};"
                >
                    <p style="margin: 0 0 6px;">
                        <span class="{{ $esAccesLliure ? 'acces_lliure_badge' : ($res['correcte'] ? 'badge' : 'error_badge') }}" style="font-size: 0.95rem;">
                            {{ $res['titol'] }}
                        </span>
                    </p>
                    <p style="margin: 0;"><strong>{{ $res['missatge'] }}</strong></p>
                </div>
            @endif

            <section class="div_general div_llista">
                <header>
                    <h3 class="text_fitxa text_indicacio">Actes actius</h3>
                    <span class="badge comptador_de_indicacio">{{ $esdevenimentsActius->count() }}</span>
                </header>
                <ul>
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
                    $esAccesLliure = ($res['tipus'] ?? null) === 'acces_lliure';
                @endphp
                <div
                    class="{{ $esAccesLliure ? 'acces_lliure_alert' : ($res['correcte'] ? 'alert_msg' : 'error_alert') }}"
                    role="status"
                    style="border-width: 2px; border-color: {{ $esAccesLliure ? '#3b82f6' : ($res['correcte'] ? '#236b4e' : '#a93b33') }};"
                >
                    <p style="margin: 0 0 6px;">
                        <span class="{{ $esAccesLliure ? 'acces_lliure_badge' : ($res['correcte'] ? 'badge' : 'error_badge') }}" style="font-size: 0.95rem;">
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

                    <label class="label_text" for="punt_de_control">Punt de control</label>
                    <input
                        id="punt_de_control"
                        type="text"
                        name="punt_de_control"
                        class="input_general input_text"
                        value="{{ old('punt_de_control', $escanejador->Nom) }}"
                        maxlength="64"
                    >

                    <button type="button" id="btn-camera" class="boto_general boto_importar boto_ample">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z" />
                            <circle cx="12" cy="13" r="3" />
                        </svg>
                        <span id="btn-camera-text">Obrir càmera per llegir QR</span>
                    </button>
                    <div id="qr-reader" style="width: 100%;" hidden></div>
                    <p id="camera-error" class="error_alert" hidden></p>

                    <label class="label_text" for="codi_qr">Codi QR o DNI/NIE</label>
                    <input
                        id="codi_qr"
                        type="text"
                        name="codi_qr"
                        class="input_general input_text"
                        placeholder="Escaneja el QR o escriu el DNI/NIE"
                        autocomplete="off"
                        autofocus
                        required
                    >

                    <button type="submit" class="boto_general boto_continuar boto_ample">Verificar QR</button>
                </form>
            </section>

            <section class="div_general div_llista">
                <header>
                    <h3 class="text_fitxa text_indicacio">Alumnes matriculats en aquest acte</h3>
                    <span class="badge comptador_de_indicacio">{{ $totalActe }}</span>
                </header>
                <ul>
                    @forelse ($registresActe as $reg)
                        <li class="objecte_llista">
                            <div class="llista_info">
                                <h4>{{ trim(($reg->persona?->Nom ?? '') . ' ' . ($reg->persona?->Cognom ?? '')) ?: $reg->persona_id }}</h4>
                                <span class="llista_subtext">
                                    {{ $reg->persona_id }}
                                    @if ($reg->Hora)
                                        · {{ substr($reg->Hora, 0, 5) }} · {{ $reg->Punt_de_control ?: 'Sense punt' }}
                                    @endif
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

    <p class="frase_estrella">Menys esperes. Més moments.</p>

    @if ($esdevenimentSeleccionat)
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const btnCamera = document.getElementById('btn-camera');
                const btnCameraText = document.getElementById('btn-camera-text');
                const readerEl = document.getElementById('qr-reader');
                const cameraErrorEl = document.getElementById('camera-error');
                const codiInput = document.getElementById('codi_qr');
                const qrForm = document.getElementById('qr-form');

                if (!btnCamera || !readerEl || !codiInput || !qrForm) return;

                let scanner = null;
                let active = false;

                const stopCamera = async () => {
                    if (scanner && active) {
                        try {
                            await scanner.stop();
                            await scanner.clear();
                        } catch (_) {}
                    }
                    active = false;
                    readerEl.hidden = true;
                    (btnCameraText || btnCamera).textContent = 'Obrir càmera per llegir QR';
                };

                btnCamera.addEventListener('click', async () => {
                    if (cameraErrorEl) {
                        cameraErrorEl.hidden = true;
                        cameraErrorEl.textContent = '';
                    }

                    if (active) {
                        await stopCamera();
                        return;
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
                        (btnCameraText || btnCamera).textContent = 'Tancar càmera';

                        await scanner.start(
                            { facingMode: 'environment' },
                            { fps: 10, qrbox: { width: 220, height: 220 } },
                            async (decodedText) => {
                                codiInput.value = decodedText.trim();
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
                });
            });
        </script>
    @endif
</body>
</html>
