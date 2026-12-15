<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventPass - Tots els alumnes</title>
    <link href="{{ asset('css/estilos.css') }}" rel="stylesheet">
    <style>
        mark.cerca-highlight {
            background-color: #fde047;
            padding: 0 2px;
        }

        #llista-alumnes li:first-child:not(.seleccionat):not(:hover) {
            background-color: var(--bg-surface);
            border-color: var(--border-light);
        }

        #llista-alumnes li:hover,
        #llista-alumnes li.seleccionat {
            background-color: var(--bg-soft-green);
            border-color: var(--brand-green);
        }
    </style>
</head>

<body>
    <header>
        <a href="{{ route('admin.menu') }}" class="boto_general boto_tornar" aria-label="Tornar">&#8592;</a>
        <h1 id="titol" class="Webtitle">EVENT PASS</h1>
    </header>
    <main>
        <header>
            <span id="subtitol-titol" class="permisionspacetext">Espai d'administració</span>
            <h2 id="titolpetit" class="nom_apartat">Llista d'alumnes</h2>
            <p id="text-petit-titol" class="desc_apartat">Consulta l'alumnat i revisa les seves dades.</p>
        </header>

        @if (session('success'))
            <p class="alert_msg">{{ session('success') }}</p>
        @endif

        <input type="search" id="cercador" class="input_general input_text" placeholder="Cerca un alumne...">
        <a href="{{ route('alumne.create') }}" class="boto_general boto_continuar boto_ample">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                <circle cx="9" cy="7" r="4" />
                <line x1="19" y1="8" x2="19" y2="14" />
                <line x1="22" y1="11" x2="16" y2="11" />
            </svg>
            <span>Crear un alumne</span>
        </a>
        <section class="div_general div_llista" aria-labelledby="titol-cercador">
            <header>
                <h3 id="titol-cercador" class="text_fitxa text_indicacio">Alumnes</h3>
                <span id="comptador" class="badge comptador_de_indicacio">{{ count($alumnes) }} {{ count($alumnes) === 1 ? 'alumne' : 'alumnes' }}</span>
            </header>
            <ul id="llista-alumnes" aria-label="Llista d'alumnes">

@foreach ($alumnes as $alumne)
<li class="objecte_llista"
    style="cursor: pointer;"
    data-nom-complet="{{ $alumne->Nom }} {{ $alumne->Cognom }}"
    data-dni="{{ $alumne->DNI_NIE }}"
    data-correu="{{ $alumne->Correu }}"
    data-puntuacio="{{ $alumne->Puntuacio }}"
    data-grup="{{ $alumne->GrupClasse }}"
    data-invitacions="{{ $alumne->Invitacions_Disponibles }}"
    data-acces-lliure="{{ $alumne->Acces_Lliure ? 'Sí' : 'No' }}"
    data-qr="{{ $alumne->QR_Personal }}">
    <div class="llista_info">
        <strong>{{ $alumne->Nom }} {{ $alumne->Cognom }}</strong>
        <span class="llista_subtext">{{ $alumne->DNI_NIE }} · {{ $alumne->GrupClasse }} · {{ $alumne->Puntuacio }} {{ $alumne->Puntuacio === 1 ? 'punt' : 'punts' }}</span>
    </div>
    <div class="llista_accions">
        <a
            href="{{ route('alumne.edit', $alumne) }}"
            class="boto_general boto_continuar boto_accio"
            title="Editar"
            aria-label="Editar {{ $alumne->Nom }} {{ $alumne->Cognom }}"
        >
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 20h9" />
                <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z" />
            </svg>
            <span class="boto_accio_text">Editar</span>
        </a>
        <form action="{{ route('alumne.destroy', $alumne) }}" method="POST">
            @csrf
            @method('DELETE')
            <button
                type="submit"
                class="boto_general boto_vermell boto_accio"
                title="Eliminar"
                aria-label="Eliminar {{ $alumne->Nom }} {{ $alumne->Cognom }}"
                onclick="return confirm('Segur que vols eliminar aquest alumne?')"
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
@endforeach

            </ul>
            <p id="sense-resultats" class="alert_msg" aria-live="polite" @if (count($alumnes) > 0) hidden @endif>No s'han trobat alumnes.</p>
        </section>

        <section class="div_general div_fitxa">
            <header>
                <h3 class="text_fitxa">Fitxa d'Alumne</h3>
                <span class="badge" id="fitxa-estat">Seleccionada</span>
            </header>
            <p><strong class="clau_text">Nom i cognom:</strong> <span class="valor_text" id="fitxa-nom">—</span></p>
            <p><strong class="clau_text">DNI/NIE:</strong> <span class="valor_text" id="fitxa-dni">—</span></p>
            <p><strong class="clau_text">Classe:</strong> <span class="valor_text" id="fitxa-grup">—</span></p>
            <p><strong class="clau_text">Correu:</strong> <span class="valor_text" id="fitxa-correu">—</span></p>
            {{-- <p><strong class="clau_text">Invitacions disponibles:</strong> <span class="valor_text" id="fitxa-invitacions">—</span></p> --}}
            <p><strong class="clau_text">Accés lliure:</strong> <span class="valor_text" id="fitxa-acces-lliure">—</span></p>
            <p><strong class="clau_text">Puntuació:</strong> <span class="valor_text" id="fitxa-puntuacio">—</span></p>
            <p><strong class="clau_text">QR personal:</strong> <span class="valor_text" id="fitxa-qr">—</span></p>
            <div id="fitxa-qr-contenidor" class="qr_contenidor" hidden>
                <img id="fitxa-qr-img" src="" alt="Codi QR de l'alumne" class="qr_imatge" width="220" height="220">
            </div>
        </section>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const input = document.getElementById('cercador');
            const items = document.querySelectorAll('.div_llista ul li.objecte_llista');
            const comptador = document.getElementById('comptador');
            const senseResultats = document.getElementById('sense-resultats');

            const fitxaNom = document.getElementById('fitxa-nom');
            const fitxaDni = document.getElementById('fitxa-dni');
            const fitxaGrup = document.getElementById('fitxa-grup');
            const fitxaCorreu = document.getElementById('fitxa-correu');
            const fitxaInvitacions = document.getElementById('fitxa-invitacions');
            const fitxaAccesLliure = document.getElementById('fitxa-acces-lliure');
            const fitxaPuntuacio = document.getElementById('fitxa-puntuacio');
            const fitxaQr = document.getElementById('fitxa-qr');
            const fitxaQrContenidor = document.getElementById('fitxa-qr-contenidor');
            const fitxaQrImg = document.getElementById('fitxa-qr-img');

            const seleccionarItem = (item) => {
                if (!item || !fitxaNom) return;

                items.forEach((el) => {
                    el.classList.remove('seleccionat');
                });

                item.classList.add('seleccionat');

                const puntuacio = item.dataset.puntuacio ?? '0';
                const invitacions = item.dataset.invitacions ?? '0';
                const dni = item.dataset.dni || '';
                fitxaNom.textContent = (item.dataset.nomComplet || '').trim() || '—';
                fitxaDni.textContent = dni || '—';
                fitxaGrup.textContent = item.dataset.grup || '—';
                fitxaCorreu.textContent = item.dataset.correu || '—';
                if (fitxaInvitacions) {
                    fitxaInvitacions.textContent = `${invitacions} de 4`;
                }
                if (fitxaAccesLliure) {
                    fitxaAccesLliure.textContent = item.dataset.accesLliure || 'No';
                }
                fitxaPuntuacio.textContent = `${puntuacio} punts`;
                fitxaQr.textContent = item.dataset.qr || '—';
                if (fitxaQrImg && fitxaQrContenidor) {
                    if (dni) {
                        fitxaQrImg.src = `{{ url('/qr') }}/${encodeURIComponent(dni)}`;
                        fitxaQrContenidor.hidden = false;
                    } else {
                        fitxaQrImg.removeAttribute('src');
                        fitxaQrContenidor.hidden = true;
                    }
                }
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

            const actualitzarComptador = (visibles) => {
                if (!comptador) return;
                const paraula = visibles === 1 ? 'alumne' : 'alumnes';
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
                    senseResultats.hidden = visibles > 0;
                }
            };

            input.addEventListener('input', filtrar);
            input.addEventListener('search', filtrar);
        });
    </script>
</body>

</html>