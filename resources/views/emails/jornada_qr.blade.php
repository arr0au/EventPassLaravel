<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jornada Solidària 2026-2027</title>
</head>
<body style="margin:0;padding:0;background-color:#f3f7f4;font-family:Arial,Helvetica,sans-serif;color:#1c2b24;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f3f7f4;padding:24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;background-color:#ffffff;border:1px solid #e1eae4;border-radius:14px;">
                    <tr>
                        <td style="padding:22px 24px 8px;">
                            <h1 style="margin:0;font-size:20px;color:#236b4e;">EventPass · Jornada Solidària 2026-2027</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:8px 24px 24px;font-size:15px;line-height:1.5;">
                            <p style="margin:0 0 10px;">Hola, {{ $nomComplet }},</p>

                            <p style="margin:0 0 14px;">
                                @if ($usuari && $contrasenya)
                                    Aquí tens el teu QR personal i les credencials d'escanejador per a la Jornada Solidària 2026-2027.
                                @else
                                    Aquí tens el teu QR personal (obligatori per accedir a la Jornada Solidària 2026-2027). Recomanem descarregar-lo abans de venir.
                                @endif
                            </p>

                            @php
                                $teInfo = $actes !== [] || $accesLliure || ($usuari && $contrasenya);
                            @endphp

                            @if ($teInfo || $qrPng)
                                <div style="margin:14px 0;font-size:0;text-align:center;">
                                    @if ($teInfo)
                                        <div style="display:inline-block;vertical-align:top;width:100%;max-width:295px;text-align:left;font-size:14px;line-height:1.5;box-sizing:border-box;padding:0 10px 12px 0;">
                                            @if ($actes !== [] || $accesLliure)
                                                <div style="background-color:{{ $infoCardStyle['bg'] }};border:1px solid {{ $infoCardStyle['border'] }};border-radius:10px;padding:12px 14px;">
                                                    @forelse ($actes as $acte)
                                                        @if (! $loop->first)
                                                            <hr style="border:none;border-top:1px solid {{ $infoCardStyle['divider'] }};margin:8px 0;">
                                                        @endif
                                                        @php
                                                            $liniesActe = [];
                                                            if (filled($acte['nom'] ?? null)) {
                                                                $liniesActe[] = ['Activitat', $acte['nom']];
                                                            }
                                                            if (filled($acte['ubicacio'] ?? null)) {
                                                                $liniesActe[] = ['Ubicació', $acte['ubicacio']];
                                                            }
                                                            if (filled($acte['data'] ?? null)) {
                                                                $liniesActe[] = ['Data', $acte['data']];
                                                            }
                                                            if (filled($acte['horari'] ?? null)) {
                                                                $liniesActe[] = ['Horari', $acte['horari']];
                                                            }
                                                        @endphp
                                                        @foreach ($liniesActe as [$etiqueta, $valor])
                                                            <strong>{{ $etiqueta }}:</strong> {{ $valor }}@if (! $loop->last)<br>@endif
                                                        @endforeach
                                                    @empty
                                                        @if ($accesLliure)
                                                            <strong>Horari:</strong> Accés lliure<br>
                                                            <strong>Ubicació:</strong> Pots entrar a qualsevol activitat de la jornada.
                                                        @endif
                                                    @endforelse
                                                </div>
                                            @endif

                                            @if ($usuari && $contrasenya)
                                                <div style="background-color:#eff6ff;border:1px solid #93c5fd;border-radius:10px;padding:12px 14px;{{ ($actes !== [] || $accesLliure) ? 'margin-top:10px;' : '' }}">
                                                    <strong>Dades d'escanejador</strong><br>
                                                    <strong>Usuari:</strong> {{ $usuari }}<br>
                                                    <strong>Contrasenya:</strong> <span style="font-family:Consolas,Menlo,monospace;">{{ $contrasenya }}</span><br>
                                                    <strong>Accés:</strong> <a href="{{ $loginUrl }}" style="color:#1d4ed8;">{{ $loginUrl }}</a>
                                                </div>
                                            @endif
                                        </div>
                                    @endif

                                    @if ($qrPng)
                                        <div style="display:inline-block;vertical-align:top;width:100%;max-width:205px;text-align:center;font-size:12px;color:#52635a;box-sizing:border-box;padding:0 0 12px;">
                                            <div style="border:1px solid #e1eae4;border-radius:10px;background:#ffffff;padding:8px;display:inline-block;">
                                                <img src="cid:{{ $qrCid }}"
                                                     alt="El teu codi QR personal" width="180" height="180"
                                                     style="display:block;width:180px;height:180px;border:0;">
                                            </div>
                                            <div style="margin-top:6px;font-size:11px;color:#52635a;">QR-Jornada-Solidaria.png</div>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            @if ($partylanEnllacos !== [])
                                <p style="margin:0 0 14px;">
                                    Si vols participar a la partylan, aquí tens l'enllaç:
                                    @if (count($partylanEnllacos) === 1)
                                        <a href="{{ $partylanEnllacos[0]['url'] }}" style="color:#236b4e;font-weight:bold;">{{ $partylanEnllacos[0]['etiqueta'] }}</a>
                                    @else
                                        @foreach ($partylanEnllacos as $enllac)
                                            <br>
                                            <a href="{{ $enllac['url'] }}" style="color:#236b4e;font-weight:bold;">{{ $enllac['etiqueta'] }}</a>
                                        @endforeach
                                    @endif
                                </p>
                            @endif

                            <div style="background-color:#f8faf9;border:1px solid #e1eae4;border-radius:10px;padding:12px 14px;margin:14px 0;font-size:13px;line-height:1.5;">
                                <p style="margin:0 0 6px;font-weight:bold;color:#1c2b24;">Pots col·laborar amb donacions:</p>
                                <ul style="margin:0;padding-left:18px;">
                                    <li><strong>0,50 €:</strong> un tiquet, amb aportacions destinades a LAL-D o APRODEGA.</li>
                                    <li><strong>100 g d’aliments:</strong> un tiquet, per a L’Entorn. Es recolliran oli, llaunes de conserves, pasta, llegums secs o cuits i llet. També es podran aportar productes d’higiene femenina.</li>
                                    <li><strong>100 g de menjar per a gats:</strong> un tiquet, per a APRODEGA. Es podrà portar pinso o menjar humit.</li>
                                </ul>
                            </div>

                            <p style="margin:14px 0 0;">Bon Nadal!</p>
                        </td>
                    </tr>
                </table>
                <p style="font-size:12px;color:#7b8a82;margin-top:14px;">El QR és personal i intransferible.</p>
            </td>
        </tr>
    </table>
</body>
</html>
