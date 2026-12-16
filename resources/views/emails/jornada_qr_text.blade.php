Hola, {!! $nomComplet !!},

Aquest correu és per enviar-te el QR que necessitaràs sí o sí per accedir a la Jornada Solidària 2026-2027. A continuació tens informació sobre el teu registre:
@if ($partylanEnllacos !== [])

Si et ve de gust apuntar-te a la PartyLAN, un event on heu de portar els vostres ordinadors, i es jugarà a diversos jocs en la xarxa local. Hi ha places limitades; aquí tens un formulari d'inscripció. Recorda que només pots assistir a l'horari contrari al que fas l'activitat obligatòria.
@foreach ($partylanEnllacos as $enllac)
{!! $enllac['etiqueta'] !!}: {!! $enllac['url'] !!}
@endforeach
@endif
@if ($actes !== [] || $accesLliure)

@forelse ($actes as $acte)
@if (! empty($acte['nom']))
Activitat: {!! $acte['nom'] !!}
@endif
@if (! empty($acte['data']))
Data: {!! $acte['data'] !!}
@endif
Horari: {!! $acte['horari'] !!}
Ubicació: {!! $acte['ubicacio'] !!}
@if (! $loop->last)

@endif
@empty
@if ($accesLliure)
Horari: Accés lliure
Ubicació: Pots entrar a qualsevol activitat de la jornada.
@endif
@endforelse
@endif
@if ($usuari && $contrasenya)

Dades d'inici de sessió (escanejador)
Usuari: {!! $usuari !!}
Contrasenya: {!! $contrasenya !!}
Accés: {!! $loginUrl !!}
@endif
@if ($qrPng)

QR: adjunt com a imatge (QR-Jornada-Solidaria.png). És molt recomanable descarregar la imatge per no dependre de la connexió a la xarxa.

En entrar a l'institut us escanejaran el QR per poder accedir.
@endif

Moltes gràcies per la vostra atenció, esperem que gaudiu de l'event.
Bon Nadal :)
