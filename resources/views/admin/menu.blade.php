<!DOCTYPE html>
    <html lang="ca">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>EventPass - Pàgina d'Administració</title>
        <link href="{{ asset('css/estilos.css') }}" rel="stylesheet">
    </head>
    <body>
        <header>
            <h1 id="titol" class="Webtitle">EventPass</h1>
        </header>
        <main>
            <header>
                <span id="subtitol-titol" class="permisionspacetext">Espai d'administració</span>
                <h2 id="titolpetit" class="nom_apartat">Gestió</h2>
                <p id="text-petit-titol" class="desc_apartat">Totes les eines per organitzar els teus actes.</p>
            </header>

            @if (session('success'))
                <p class="alert_msg">{{ session('success') }}</p>
            @endif

            <div class="botons">
                <a href="{{ route('alumne.index') }}" class="boto_general boto_menu">
                    <svg class="icone_petit" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                    <span>Gestionar alumnes</span>
                </a>

                <a href="{{ route('alumne.create') }}" class="boto_general boto_menu">
                    <svg class="icone_petit" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <line x1="19" y1="8" x2="19" y2="14" />
                        <line x1="22" y1="11" x2="16" y2="11" />
                    </svg>
                    <span>Donar d'alta alumnes</span>
                </a>

                <a href="{{ route('esdeveniment.index') }}" class="boto_general boto_menu">
                    <svg class="icone_petit" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                        <line x1="16" y1="2" x2="16" y2="6" />
                        <line x1="8" y1="2" x2="8" y2="6" />
                        <line x1="3" y1="10" x2="21" y2="10" />
                    </svg>
                    <span>Gestionar actes i activitats</span>
                </a>

                {{-- <a href="{{ route('convidat.index') }}" class="boto_general boto_menu">
                    <span>Consultar invitacions</span>
                </a> --}}

                <a href="{{ route('admin.consultar_assistents') }}" class="boto_general boto_menu">
                    <svg class="icone_petit" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 11l3 3L22 4" />
                        <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                    </svg>
                    <span>Consultar assistents</span>
                </a>

                <a href="{{ route('admin.gestio_punts') }}" class="boto_general boto_menu">
                    <svg class="icone_petit" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                        <circle cx="12" cy="10" r="3" />
                    </svg>
                    <span>Gestionar punts de control</span>
                </a>

                <a href="{{ route('admin.consultar_registres') }}" class="boto_general boto_menu">
                    <svg class="icone_petit" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                        <polyline points="14 2 14 8 20 8" />
                        <line x1="16" y1="13" x2="8" y2="13" />
                        <line x1="16" y1="17" x2="8" y2="17" />
                    </svg>
                    <span>Consultar registres d'accés</span>
                </a>

                <a href="{{ route('admin.consultar_ranquing') }}" class="boto_general boto_menu">
                    <svg class="icone_petit" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6" />
                        <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18" />
                        <path d="M4 22h16" />
                        <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22" />
                        <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22" />
                        <path d="M18 2H6v7a6 6 0 0 0 12 0V2z" />
                    </svg>
                    <span>Consultar el rànquing</span>
                </a>

                <a href="{{ route('admin.modificar_puntuacio') }}" class="boto_general boto_menu">
                    <svg class="icone_petit" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                    </svg>
                    <span>Modificar puntuació</span>
                </a>

                <a href="{{ route('admin.consultar_estadistiques') }}" class="boto_general boto_menu">
                    <svg class="icone_petit" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="18" y1="20" x2="18" y2="10" />
                        <line x1="12" y1="20" x2="12" y2="4" />
                        <line x1="6" y1="20" x2="6" y2="14" />
                    </svg>
                    <span>Consultar estadístiques</span>
                </a>

                <a href="{{ route('admin.configuracio') }}" class="boto_general boto_menu">
                    <svg class="icone_petit" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="3" />
                        <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z" />
                    </svg>
                    <span>Configuració</span>
                </a>
            </div>

            @if (in_array(session('usuari_nom'), ['RROWRIS', 'profeschupiguaisJS26'], true))
                <form method="POST" action="{{ route('admin.canviar_a_escanejador') }}">
                    @csrf
                    <button type="submit" class="boto_general boto_continuar boto_ample">Passar a escanejador</button>
                </form>
            @endif

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="boto_general boto_vermell boto_ample">Tancar sessió</button>
            </form>
        </main>
        <p id="text-petit" class="frase_estrella">Menys esperes. Més moments.</p>
    </body>
    </html>