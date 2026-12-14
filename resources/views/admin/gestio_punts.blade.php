<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventPass - Gestionar punts de control</title>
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
            <h2 id="titolpetit" class="nom_apartat">Gestionar punts de control</h2>
            <p id="text-petit-titol" class="desc_apartat">Organitza els noms dels punts que consten als registres.</p>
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

        <form method="GET" action="{{ route('admin.gestio_punts') }}">
            <input
                type="search"
                name="buscar"
                value="{{ $buscar }}"
                class="input_general input_text"
                placeholder="Cerca un acte o un punt de control"
            >
            @if ($esdevenimentSeleccionat)
                <input type="hidden" name="esdeveniment_id" value="{{ $esdevenimentSeleccionat->id }}">
            @endif
        </form>

        <form method="GET" action="{{ route('admin.gestio_punts') }}">
            <label class="label_text" for="esdeveniment_id">Acte per editar</label>
            <select id="esdeveniment_id" name="esdeveniment_id" class="selector_general desplegable" onchange="this.form.submit()">
                @forelse ($esdeveniments as $esdeveniment)
                    <option value="{{ $esdeveniment->id }}" @selected($esdevenimentSeleccionat?->id === $esdeveniment->id)>
                        {{ $esdeveniment->Nom }} - ID {{ $esdeveniment->id }}
                    </option>
                @empty
                    <option value="">No hi ha actes registrats</option>
                @endforelse
            </select>
            @if ($buscar !== '')
                <input type="hidden" name="buscar" value="{{ $buscar }}">
            @endif
        </form>

        <section class="div_general div_llista">
            @forelse ($actesFiltrats as $item)
                @php($acte = $item['acte'])
                <header>
                    <h3 class="text_fitxa text_indicacio">{{ $acte->Nom }}</h3>
                    <span class="badge comptador_de_indicacio">
                        {{ $item['total_registres'] }} {{ $item['total_registres'] === 1 ? 'registre' : 'registres' }}
                    </span>
                </header>
                <ul>
                    @forelse ($item['punts'] as $nomPunt => $quantitat)
                        <li
                            class="objecte_llista {{ $esdevenimentSeleccionat?->id === $acte->id && $puntSeleccionat === $nomPunt ? 'seleccionat' : '' }}"
                            style="cursor: pointer;"
                            onclick="window.location='{{ route('admin.gestio_punts', ['esdeveniment_id' => $acte->id, 'punt' => $nomPunt, 'buscar' => $buscar]) }}'"
                        >
                            <div class="llista_info">
                                <h4>{{ $nomPunt }}</h4>
                            </div>
                            <span>{{ $quantitat }} {{ $quantitat === 1 ? 'registre' : 'registres' }}</span>
                        </li>
                    @empty
                        <li class="alert_msg">Sense punts de control assignats.</li>
                    @endforelse
                </ul>
            @empty
                <p class="alert_msg">No s'han trobat actes ni punts de control.</p>
            @endforelse

            <p class="alert_msg">Els punts són valors de text (Punt de control) a Matriculació. Els comptadors corresponen a registres, no a dispositius ni a persones úniques.</p>
        </section>

        @if ($esdevenimentSeleccionat && $puntSeleccionat)
            <section class="div_general">
                <header>
                    <h3 class="text_fitxa">Canviar el nom del punt</h3>
                </header>
                <form class="div_formulari" method="POST" action="{{ route('admin.gestio_punts.update') }}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="esdeveniment_id" value="{{ $esdevenimentSeleccionat->id }}">
                    <input type="hidden" name="punt_actual" value="{{ $puntSeleccionat }}">

                    <label class="label_text">Acte</label>
                    <input type="text" class="input_general input_text" value="{{ $esdevenimentSeleccionat->Nom }}" readonly>

                    <label class="label_text" for="nou_nom">Nom del punt seleccionat</label>
                    <input id="nou_nom" type="text" name="nou_nom" class="input_general input_text" value="{{ old('nou_nom', $puntSeleccionat) }}" maxlength="64" required>

                    <p class="alert_msg">
                        El canvi s'aplicarà {{ $totalRegistresPunt === 1 ? 'a 1 registre' : "als {$totalRegistresPunt} registres" }} d'aquest acte que tenen aquest valor.
                    </p>
                    <button type="submit" class="boto_general boto_continuar boto_ample">Canviar nom</button>
                </form>
            </section>
        @endif

        @if ($esdevenimentSeleccionat)
            <section class="div_general">
                <header>
                    <h3 class="text_fitxa">Afegir un punt</h3>
                </header>
                @if ($registresActe->isNotEmpty())
                    <form class="div_formulari" method="POST" action="{{ route('admin.gestio_punts.store') }}">
                        @csrf
                        <input type="hidden" name="esdeveniment_id" value="{{ $esdevenimentSeleccionat->id }}">

                        <label class="label_text" for="nou_punt">Nou valor del punt de control</label>
                        <input id="nou_punt" type="text" name="nou_punt" class="input_general input_text" value="{{ old('nou_punt') }}" placeholder="Ex: Accés lateral" maxlength="64" required>

                        <label class="label_text" for="matriculacio_id">Registre on s'assignarà</label>
                        <select id="matriculacio_id" name="matriculacio_id" class="selector_general desplegable" required>
                            @foreach ($registresActe as $registre)
                                <option value="{{ $registre->id }}">
                                    {{ trim(($registre->persona?->Nom ?? '') . ' ' . ($registre->persona?->Cognom ?? '')) ?: $registre->persona_id }}
                                    - {{ $registre->Data ? \Carbon\Carbon::parse($registre->Data)->format('d/m/Y') : '—' }}
                                    - {{ $registre->Hora ? substr($registre->Hora, 0, 5) : '—' }}
                                    ({{ $registre->Punt_de_control ?: 'Sense punt' }})
                                </option>
                            @endforeach
                        </select>

                        <p class="alert_msg">S'assigna el nou nom al registre seleccionat; no es crea cap punt independent.</p>
                        <button type="submit" class="boto_general boto_continuar boto_ample">+ Afegir i assignar punt</button>
                    </form>
                @else
                    <p class="alert_msg">Aquest acte encara no té registres de matriculació als quals assignar un punt.</p>
                @endif
            </section>
        @endif

        @if ($esdevenimentSeleccionat && $puntSeleccionat)
            <section class="div_general">
                <header>
                    <h3 class="text_fitxa">Eliminar el punt seleccionat</h3>
                </header>
                <form class="div_formulari" method="POST" action="{{ route('admin.gestio_punts.destroy') }}" onsubmit="return confirm('Segur que vols retirar aquest punt de control?')">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="esdeveniment_id" value="{{ $esdevenimentSeleccionat->id }}">
                    <input type="hidden" name="punt_actual" value="{{ $puntSeleccionat }}">

                    <p class="desc_apartat">
                        Per retirar «{{ $puntSeleccionat }}», reassigna {{ $totalRegistresPunt === 1 ? 'el seu registre' : "els seus {$totalRegistresPunt} registres" }} a un altre punt del mateix acte.
                    </p>

                    <label class="label_text" for="punt_substitucio">Punt de substitució</label>
                    <select id="punt_substitucio" name="punt_substitucio" class="selector_general desplegable">
                        @foreach ($altresPunts as $altrePunt)
                            <option value="{{ $altrePunt }}">{{ $altrePunt }}</option>
                        @endforeach
                        <option value="">Sense punt de control (deixar buit)</option>
                    </select>

                    <p class="error_alert">S'eliminarà aquest nom de l'acte, però es conservaran tots els registres d'accés.</p>
                    <button type="submit" class="boto_general boto_vermell boto_ample">Eliminar el punt</button>
                </form>
            </section>
        @endif
    </main>
</body>
</html>
