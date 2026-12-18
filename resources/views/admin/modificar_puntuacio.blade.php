<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventPass - Modificar puntuació</title>
    <link href="{{ asset('css/estilos.css') }}" rel="stylesheet">
</head>
<body>
    <header>
        <a href="{{ route('admin.menu') }}" class="boto_general boto_tornar" aria-label="Tornar">&#8592;</a>
        <h1 id="titol" class="Webtitle">EventPass</h1>
    </header>

    <main>
        <header>
            <span class="permisionspacetext">ESPAI D'ADMINISTRACIÓ</span>
            <h2 class="nom_apartat">Modificar puntuació</h2>
            <p class="desc_apartat">Cerca un alumne pel seu nom i ajusta'n la puntuació.</p>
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

        <input
            type="search"
            id="cercador-puntuacio"
            class="input_general input_text"
            placeholder="Cerca un alumne per nom, cognom, classe o DNI..."
            autocomplete="off"
        >

        <section class="div_general div_llista">
            <header>
                <h3 class="text_fitxa text_indicacio">Alumnes</h3>
                <span id="comptador-puntuacio" class="badge comptador_de_indicacio">
                    {{ $alumnes->count() }} {{ $alumnes->count() === 1 ? 'alumne' : 'alumnes' }}
                </span>
            </header>

            <ul id="llista-puntuacio">
                @forelse ($alumnes as $alumne)
                    <li
                        class="objecte_llista objecte_llista_targeta"
                        style="cursor: default;"
                        data-cerca="{{ trim("{$alumne->Nom} {$alumne->Cognom} {$alumne->GrupClasse} {$alumne->DNI_NIE}") }}"
                    >
                        <div class="targeta_capcalera">
                            <div class="llista_info">
                                <h4>{{ $alumne->Nom }} {{ $alumne->Cognom }}</h4>
                                <span class="llista_subtext">{{ $alumne->GrupClasse ?: 'Sense grup' }} · {{ $alumne->DNI_NIE }}</span>
                            </div>
                            <span class="badge">{{ $alumne->Puntuacio }} {{ $alumne->Puntuacio === 1 ? 'punt' : 'punts' }}</span>
                        </div>

                        <form method="POST" action="{{ route('admin.modificar_puntuacio.update', $alumne) }}" class="puntuacio_form">
                            @csrf
                            @method('PUT')
                            <div class="puntuacio_controls">
                                <button
                                    type="button"
                                    class="boto_general boto_icona btn-restar-punt"
                                    aria-label="Restar 1 punt a {{ $alumne->Nom }} {{ $alumne->Cognom }}"
                                >&minus;</button>
                                <input
                                    type="number"
                                    name="Puntuacio"
                                    class="input_general puntuacio_input"
                                    value="{{ $alumne->Puntuacio }}"
                                    min="0"
                                    max="99999"
                                    aria-label="Puntuació de {{ $alumne->Nom }} {{ $alumne->Cognom }}"
                                    required
                                >
                                <button
                                    type="button"
                                    class="boto_general boto_icona btn-sumar-punt"
                                    aria-label="Sumar 1 punt a {{ $alumne->Nom }} {{ $alumne->Cognom }}"
                                >+</button>
                            </div>
                            <button type="submit" class="boto_general boto_continuar boto_compacte">Desar</button>
                        </form>
                    </li>
                @empty
                    <li class="alert_msg">No hi ha alumnes registrats.</li>
                @endforelse
            </ul>

            <p id="sense-resultats-puntuacio" class="alert_msg" aria-live="polite" hidden>No s'han trobat alumnes.</p>
        </section>
    </main>

    <p class="frase_estrella">Menys esperes. Més moments.</p>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const input = document.getElementById('cercador-puntuacio');
            const items = document.querySelectorAll('#llista-puntuacio > li.objecte_llista');
            const comptador = document.getElementById('comptador-puntuacio');
            const senseResultats = document.getElementById('sense-resultats-puntuacio');

            const normalitzar = (text) => text
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .toLowerCase();

            const filtrar = () => {
                if (!input) return;
                const terme = normalitzar(input.value.trim());
                let visibles = 0;

                items.forEach((item) => {
                    const text = normalitzar(item.dataset.cerca || item.textContent || '');
                    const coincideix = text.includes(terme);
                    item.style.display = coincideix ? '' : 'none';
                    if (coincideix) {
                        visibles++;
                    }
                });

                if (comptador) {
                    const paraula = visibles === 1 ? 'alumne' : 'alumnes';
                    comptador.textContent = `${visibles} ${paraula}`;
                }

                if (senseResultats) {
                    senseResultats.hidden = items.length === 0 || visibles > 0;
                }
            };

            if (input) {
                input.addEventListener('input', filtrar);
                input.addEventListener('search', filtrar);
            }

            document.querySelectorAll('.puntuacio_form').forEach((form) => {
                const camp = form.querySelector('.puntuacio_input');
                const btnRestar = form.querySelector('.btn-restar-punt');
                const btnSumar = form.querySelector('.btn-sumar-punt');

                if (!camp) return;

                if (btnRestar) {
                    btnRestar.addEventListener('click', () => {
                        const actual = parseInt(camp.value || '0', 10);
                        camp.value = String(Math.max(0, Number.isNaN(actual) ? 0 : actual - 1));
                    });
                }

                if (btnSumar) {
                    btnSumar.addEventListener('click', () => {
                        const actual = parseInt(camp.value || '0', 10);
                        camp.value = String(Math.min(99999, Number.isNaN(actual) ? 0 : actual + 1));
                    });
                }
            });
        });
    </script>
</body>
</html>
