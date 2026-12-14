<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventPass - Gestionar actes i activitats</title>
    <link href="{{ asset('css/estilos.css') }}" rel="stylesheet">
    <style>
        mark.cerca-highlight {
            background-color: #fde047;
            color: inherit;
            padding: 0 2px;
            border-radius: 2px;
        }

        .div_llista ul li.objecte_llista:hover,
        .div_llista ul li.objecte_llista.seleccionat {
            background-color: var(--bg-soft-green);
            border-color: var(--brand-green);
        }
    </style>
</head>
<body>
    <header>
        <a href="{{ route('admin.menu') }}" class="boto_general boto_tornar" aria-label="Tornar">&#8592;</a>
        <h1 id="titol" class="Webtitle">EventPass</h1>
    </header>
    <main>
        <header>
            <span id="subtitol-titol" class="permisionspacetext">ESPAI D'ADMINISTRACIÓ</span>
            <h2 id="titolpetit" class="nom_apartat">Gestionar actes i activitats</h2>
            <p id="text-petit-titol" class="desc_apartat">Organitza els actes, els horaris i la puntuació.</p>
        </header>

        @if (session('success'))
            <p class="alert_msg">{{ session('success') }}</p>
        @endif

        <input
            type="search"
            id="cercador"
            class="input_general input_text"
            placeholder="Cerca un acte o una activitat"
        >
        <a href="{{ route('esdeveniment.create') }}" class="boto_general boto_continuar boto_ample">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="12" y1="5" x2="12" y2="19" />
                <line x1="5" y1="12" x2="19" y2="12" />
            </svg>
            <span>Crear un acte</span>
        </a>

        <section class="div_general div_llista">
            <header>
                <h3 class="text_fitxa text_indicacio">Actes i activitats</h3>
                <span
                    id="comptador"
                    data-singular="acte"
                    data-plural="actes"
                    class="badge comptador_de_indicacio"
                >
                    {{ count($esdeveniments) }} {{ count($esdeveniments) === 1 ? 'acte' : 'actes' }}
                </span>
            </header>
            <ul>
            @forelse ($esdeveniments as $esdeveniment)
                @php
                    $horaInici = $esdeveniment->Hora_Inici ? substr($esdeveniment->Hora_Inici, 0, 5) : '—';
                    $horaFi = $esdeveniment->Hora_Finalitzacio ? substr($esdeveniment->Hora_Finalitzacio, 0, 5) : '—';
                    $estatText = $esdeveniment->Estat ? 'Actiu' : 'Inactiu';
                @endphp
                <li
                    class="objecte_llista objecte_llista_targeta"
                    style="cursor: pointer;"
                    data-id="{{ $esdeveniment->id ?? '' }}"
                    data-nom="{{ $esdeveniment->Nom }}"
                    data-descripcio="{{ $esdeveniment->Descripcio }}"
                    data-inici="{{ $horaInici }}"
                    data-fi="{{ $horaFi }}"
                    data-estat="{{ $estatText }}"
                >
                    <div class="targeta_capcalera">
                        <div class="llista_info">
                            <strong>{{ $esdeveniment->Nom }}</strong>
                            <span class="llista_subtext">{{ $horaInici }} – {{ $horaFi }} · {{ $esdeveniment->Ubicacio }}</span>
                        </div>
                        <span class="{{ $esdeveniment->Estat ? 'badge' : 'null_badge' }}">{{ $estatText }}</span>
                    </div>
                    <div class="targeta_accions">
                        <a
                            href="{{ route('esdeveniment.edit', $esdeveniment) }}"
                            class="boto_general boto_continuar boto_accio"
                            title="Editar"
                            aria-label="Editar {{ $esdeveniment->Nom }}"
                        >
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 20h9" />
                                <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z" />
                            </svg>
                            <span class="boto_accio_text">Editar</span>
                        </a>
                        <a
                            href="{{ route('admin.consultar_assistents', ['esdeveniment_id' => $esdeveniment->id]) }}"
                            class="boto_general boto_accio"
                            title="Assistents"
                            aria-label="Assistents de {{ $esdeveniment->Nom }}"
                        >
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                                <circle cx="9" cy="7" r="4" />
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                            </svg>
                            <span class="boto_accio_text">Assistents</span>
                        </a>
                        <form action="{{ route('esdeveniment.destroy', $esdeveniment) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button
                                type="submit"
                                class="boto_general boto_vermell boto_accio"
                                title="Eliminar"
                                aria-label="Eliminar {{ $esdeveniment->Nom }}"
                                onclick="return confirm('Segur que vols eliminar aquest acte?')"
                            >
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="3 6 5 6 21 6" />
                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                    <line x1="10" y1="11" x2="10" y2="17" />
                                    <line x1="14" y1="11" x2="14" y2="17" />
                                </svg>
                                <span class="boto_accio_text">Eliminar</span>
                            </button>
                        </form>
                    </div>
                </li>
            @empty
                <li class="alert_msg">No hi ha actes registrats.</li>
            @endforelse
            </ul>
            <p id="sense-resultats" class="alert_msg" aria-live="polite" hidden>No s'han trobat actes.</p>
        </section>

        <section class="div_general div_fitxa">
            <header>
                <h3 class="text_fitxa">Detall de l'acte</h3>
                <span class="badge" id="fitxa-id">ID —</span>
            </header>
            <p><strong class="clau_text">Nom:</strong> <span class="valor_text" id="fitxa-nom">—</span></p>
            <p><strong class="clau_text">Descripció:</strong> <span class="valor_text" id="fitxa-descripcio">—</span></p>
            <p><strong class="clau_text">Hora d'inici:</strong> <span class="valor_text" id="fitxa-inici">—</span></p>
            <p><strong class="clau_text">Hora de finalització:</strong> <span class="valor_text" id="fitxa-fi">—</span></p>
            <p><strong class="clau_text">Estat:</strong> <span class="valor_text" id="fitxa-estat">—</span></p>
            <p class="alert_msg">Abans d'eliminar-lo, revisa els registres de matriculació associats a l'acte.</p>
        </section>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const input = document.getElementById('cercador');
            const items = document.querySelectorAll('.div_llista ul li.objecte_llista');
            const comptador = document.getElementById('comptador');
            const senseResultats = document.getElementById('sense-resultats');

            const fitxaId = document.getElementById('fitxa-id');
            const fitxaNom = document.getElementById('fitxa-nom');
            const fitxaDescripcio = document.getElementById('fitxa-descripcio');
            const fitxaInici = document.getElementById('fitxa-inici');
            const fitxaFi = document.getElementById('fitxa-fi');
            const fitxaEstat = document.getElementById('fitxa-estat');

            const seleccionarItem = (item) => {
    if (!item) return;

    items.forEach((el) => {
        el.classList.remove('seleccionat');
    });
    item.classList.add('seleccionat');

    if (fitxaId) fitxaId.textContent = item.dataset.id ? `ID ${item.dataset.id}` : 'Seleccionat';
    if (fitxaNom) fitxaNom.textContent = item.dataset.nom || '—';
    if (fitxaDescripcio) fitxaDescripcio.textContent = item.dataset.descripcio || '—';
    if (fitxaInici) fitxaInici.textContent = item.dataset.inici || '—';
    if (fitxaFi) fitxaFi.textContent = item.dataset.fi || '—';
    if (fitxaEstat) fitxaEstat.textContent = item.dataset.estat || '—';
};

items.forEach((item) => {
    item.dataset.htmlOriginal = item.innerHTML;

    item.addEventListener('click', (event) => {
        if (event.target.closest('button, form, a')) return;
        seleccionarItem(item);
    });
});

            if (items.length > 0) {
                seleccionarItem(items[0]);
            }

            if (!input) return;

            const singular = comptador?.dataset.singular || 'acte';
            const plural = comptador?.dataset.plural || 'actes';

            const actualitzarComptador = (visibles) => {
                if (!comptador) return;
                const paraula = visibles === 1 ? singular : plural;
                comptador.textContent = `${visibles} ${paraula}`;
            };

            const netejarHighlight = (item) => {
                item.innerHTML = item.dataset.htmlOriginal;
            };

            const aplicarHighlight = (item, terme) => {
                netejarHighlight(item);
                if (!terme) return;

                const escaped = terme.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
                const regex = new RegExp(`(${escaped})`, 'gi');

                const walker = document.createTreeWalker(item, NodeFilter.SHOW_TEXT, null);
                const textNodes = [];
                let node;
                while ((node = walker.nextNode())) {
                    if (node.nodeValue.trim() !== '' && !node.parentElement.closest('button, form, a, svg, script, style')) {
                        textNodes.push(node);
                    }
                }

                textNodes.forEach((textNode) => {
                    if (!regex.test(textNode.nodeValue)) return;
                    regex.lastIndex = 0;

                    const spanWrapper = document.createElement('span');
                    spanWrapper.innerHTML = textNode.nodeValue.replace(
                        regex,
                        '<mark class="cerca-highlight">$1</mark>'
                    );

                    const fragment = document.createDocumentFragment();
                    while (spanWrapper.firstChild) {
                        fragment.appendChild(spanWrapper.firstChild);
                    }
                    textNode.parentNode.replaceChild(fragment, textNode);
                });
            };

            const filtrar = () => {
                const terme = input.value.trim();
                const termeLower = terme.toLowerCase();
                let visibles = 0;

                items.forEach((item) => {
                    const text = item.textContent.toLowerCase();
                    const coincideix = text.includes(termeLower);

                    item.style.display = coincideix ? '' : 'none';

                    if (coincideix) {
                        visibles++;
                        aplicarHighlight(item, terme);
                    } else {
                        netejarHighlight(item);
                    }
                });

                actualitzarComptador(visibles);
                if (senseResultats) {
                    senseResultats.hidden = items.length === 0 || visibles > 0;
                }
            };

            input.addEventListener('input', filtrar);
            input.addEventListener('search', filtrar);
        });
    </script>
</body>
</html>