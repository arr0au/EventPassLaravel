Hola, {!! $nomComplet !!},

@if ($usuari && $contrasenya)
Aquí tens el teu QR personal i les credencials d'escanejador per a la Jornada Solidària 2026-2027.
@else
Aquí tens el teu QR personal (obligatori per accedir a la Jornada Solidària 2026-2027). Recomanem descarregar-lo abans de venir.
@endif
@if ($actes !== [] || $accesLliure)

@forelse ($actes as $acte)
@if (filled($acte['nom'] ?? null))
Activitat: {!! $acte['nom'] !!}
@endif
@if (filled($acte['ubicacio'] ?? null))
Ubicació: {!! $acte['ubicacio'] !!}
@endif
@if (filled($acte['data'] ?? null))
Data: {!! $acte['data'] !!}
@endif
@if (filled($acte['horari'] ?? null))
Horari: {!! $acte['horari'] !!}
@endif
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

Dades d'escanejador
Usuari: {!! $usuari !!}
Contrasenya: {!! $contrasenya !!}
Accés: {!! $loginUrl !!}
@endif
@if ($qrPng)

QR: adjunt com a imatge (QR-Jornada-Solidaria.png).
@endif
@if ($partylanEnllacos !== [])

Si vols participar a la partylan, aquí tens l'enllaç:
@foreach ($partylanEnllacos as $enllac)
{!! $enllac['etiqueta'] !!}: {!! $enllac['url'] !!}
@endforeach
@endif

Pots col·laborar amb donacions:
- 0,50 €: un tiquet, amb aportacions destinades a LAL-D o APRODEGA.
- 100 g d’aliments: un tiquet, per a L’Entorn. Es recolliran oli, llaunes de conserves, pasta, llegums secs o cuits i llet. També es podran aportar productes d’higiene femenina.
- 100 g de menjar per a gats: un tiquet, per a APRODEGA. Es podrà portar pinso o menjar humit.

Bon Nadal!
El QR és personal i intransferible.
