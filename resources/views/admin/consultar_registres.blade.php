<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventPass - Consultar registres d'accés</title>
    <link href="{{ asset('css/estilos.css') }}" rel="stylesheet">
</head>
<body>
    <header>
        <a href="{{ route('admin.menu') }}" class="boto_tornar">
            <button type="button" class="boto_general boto_tornar">&#8592;</button>
        </a>
        <h1 id="titol" class="Webtitle">EventPass</h1>
    </header>
    <main>
        <header>
            <span id="subtitol-titol" class="permisionspacetext">ESPAI D'ADMINISTRACIÓ</span>
            <h2 id="titolpetit" class="nom_apartat">Consultar registres d'accés</h2>
            <p id="text-petit-titol" class="desc_apartat">Revisa l'historial de validacions de Matriculació.</p>
        </header>

        <form class="div_formulari" method="GET" action="{{ route('admin.consultar_registres') }}">
            <fieldset>
                <legend>Filtres de consulta</legend>

                <label class="label_text" for="esdeveniment_id">Acte</label>
                <select id="esdeveniment_id" name="esdeveniment_id" class="selector_general desplegable" onchange="this.form.submit()">
                    <option value="">Tots els actes</option>
                    @foreach ($esdeveniments as $esdeveniment)
                        <option value="{{ $esdeveniment->id }}" @selected($esdevenimentId == $esdeveniment->id)>
                            {{ $esdeveniment->Nom }}
                        </option>
                    @endforeach
                </select>

                <label class="label_text" for="data">Data</label>
                <input id="data" type="date" name="data" class="input_general" value="{{ $data }}" onchange="this.form.submit()">

                <label class="label_text" for="resultat">Resultat</label>
                <select id="resultat" name="resultat" class="selector_general desplegable" onchange="this.form.submit()">
                    <option value="tots" @selected($resultat === 'tots')>Tots</option>
                    <option value="correcta" @selected($resultat === 'correcta')>Correcta</option>
                    <option value="incorrecta" @selected($resultat === 'incorrecta')>Incorrecta</option>
                </select>

                <label class="label_text" for="punt">Punt de control</label>
                <select id="punt" name="punt" class="selector_general desplegable" onchange="this.form.submit()">
                    <option value="">Tots els punts</option>
                    @foreach ($puntsDisponibles as $nomPunt)
                        <option value="{{ $nomPunt }}" @selected($punt === $nomPunt)>{{ $nomPunt }}</option>
                    @endforeach
                </select>

                <input type="hidden" name="ordre" value="{{ $ordre }}">
            </fieldset>
        </form>

        <section class="div_general div_llista">
            <header>
                <h3 class="text_fitxa text_indicacio">
                    {{ $totalRegistres }} {{ $totalRegistres === 1 ? 'registre' : 'registres' }} ·
                    {{ $totalPersones }} {{ $totalPersones === 1 ? 'persona' : 'persones' }}
                </h3>
                @if ($esdevenimentSeleccionat)
                    <span class="badge">
                        {{ $esdevenimentSeleccionat->Nom }} - {{ \Carbon\Carbon::parse($esdevenimentSeleccionat->Data)->format('d/m/Y') }}
                    </span>
                @endif
                <a href="{{ route('admin.consultar_registres', [
                    'esdeveniment_id' => $esdevenimentId,
                    'data' => $data,
                    'resultat' => $resultat,
                    'punt' => $punt,
                    'ordre' => $ordre === 'desc' ? 'asc' : 'desc',
                ]) }}">
                    <button type="button" class="boto_general">
                        {{ $ordre === 'desc' ? 'Més recents primer' : 'Més antics primer' }}
                    </button>
                </a>
            </header>
            <ul>
                @forelse ($registres as $reg)
                    @continue($reg->Tipus_Persona === 'convidat')
                    <li
                        class="objecte_llista {{ $registreSeleccionat?->id === $reg->id ? 'seleccionat' : '' }}"
                        style="cursor: pointer;"
                        onclick="window.location='{{ route('admin.consultar_registres', [
                            'esdeveniment_id' => $esdevenimentId,
                            'data' => $data,
                            'resultat' => $resultat,
                            'punt' => $punt,
                            'ordre' => $ordre,
                            'seleccionat' => $reg->id,
                        ]) }}'"
                    >
                        <h4>{{ trim(($reg->persona?->Nom ?? '') . ' ' . ($reg->persona?->Cognom ?? '')) ?: $reg->persona_id }}</h4>
                        <span>
                            {{ $reg->persona_id }}
                            - {{ $reg->Hora ? substr($reg->Hora, 0, 5) : '—' }}
                            - {{ $reg->Punt_de_control ?: 'Sense punt' }}
                        </span>
                        <span class="{{ $reg->Validacio_correcta ? 'badge' : 'error_badge' }}">
                            {{ $reg->Validacio_correcta ? 'Correcta' : 'Incorrecta' }}
                        </span>
                    </li>
                @empty
                    <li class="alert_msg">No s'han trobat registres amb els filtres actuals.</li>
                @endforelse
            </ul>
        </section>

        @if ($registreSeleccionat && $registreSeleccionat->Tipus_Persona !== 'convidat')
            <section class="div_general">
                <header>
                    <h3 class="text_fitxa">Detall del registre</h3>
                    <span class="badge">Seleccionat</span>
                </header>
                <p>
                    <strong class="clau_text">Persona:</strong>
                    <span class="valor_text">
                        {{ trim(($registreSeleccionat->persona?->Nom ?? '') . ' ' . ($registreSeleccionat->persona?->Cognom ?? '')) ?: '—' }}
                        - {{ ucfirst($registreSeleccionat->Tipus_Persona) }}
                    </span>
                </p>
                <p><strong class="clau_text">DNI/NIE:</strong> <span class="valor_text">{{ $registreSeleccionat->persona_id }}</span></p>
                <p>
                    <strong class="clau_text">Acte:</strong>
                    <span class="valor_text">
                        {{ $registreSeleccionat->esdeveniment?->Nom ?? '—' }} - ID {{ $registreSeleccionat->esdeveniment_id }}
                    </span>
                </p>
                <p><strong class="clau_text">Punt de control:</strong> <span class="valor_text">{{ $registreSeleccionat->Punt_de_control ?: 'Sense punt' }}</span></p>
                <p><strong class="clau_text">Escanejador:</strong> <span class="valor_text">{{ $registreSeleccionat->escanejador?->Nom ?? '—' }}</span></p>
                <p>
                    <strong class="clau_text">Data:</strong>
                    <span class="valor_text">{{ $registreSeleccionat->Data ? \Carbon\Carbon::parse($registreSeleccionat->Data)->format('d/m/Y') : '—' }}</span>
                </p>
                <p>
                    <strong class="clau_text">Hora:</strong>
                    <span class="valor_text">{{ $registreSeleccionat->Hora ? substr($registreSeleccionat->Hora, 0, 5) : '—' }}</span>
                </p>
                <p>
                    <strong class="clau_text">Validació:</strong>
                    <span class="{{ $registreSeleccionat->Validacio_correcta ? 'badge' : 'error_badge' }}">
                        {{ $registreSeleccionat->Validacio_correcta ? 'Correcta' : 'Incorrecta' }}
                    </span>
                </p>

                <p class="alert_msg">Es mostra el resultat registrat. No es dedueix cap motiu de la validació incorrecta.</p>
            </section>
        @endif
    </main>
</body>
</html>
