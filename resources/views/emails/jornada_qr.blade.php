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
                            <p>Hola, {{ $nomComplet }},</p>

                            <p>
                                Aquest correu és per enviar-te el QR que necessitaràs
                                <strong>sí o sí</strong> per accedir a la Jornada Solidària 2026-2027.
                                A continuació tens informació sobre el teu registre:
                            </p>

                            @if ($partylanEnllacos !== [])
                                <p>
                                    Si et ve de gust apuntar-te a la <strong>PartyLAN</strong>, un event on heu de portar
                                    els vostres ordinadors, i es jugarà a diversos jocs en la xarxa local. Hi ha places
                                    limitades; aquí tens un formulari d'inscripció. Recorda que només pots assistir a
                                    l'horari contrari al que fas l'activitat obligatòria.
                                    @foreach ($partylanEnllacos as $enllac)
                                        <br>
                                        <a href="{{ $enllac['url'] }}" style="color:#236b4e;font-weight:bold;">{{ $enllac['etiqueta'] }}</a>
                                    @endforeach
                                </p>
                            @endif

                            @if ($actes !== [] || $accesLliure)
                                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#e6f0eb;border-radius:10px;margin:16px 0;">
                                    <tr>
                                        <td style="padding:14px 16px;font-size:14px;line-height:1.6;">
                                            @forelse ($actes as $acte)
                                                @if (! $loop->first)
                                                    <hr style="border:none;border-top:1px solid #c5ddd1;margin:10px 0;">
                                                @endif
                                                @if (! empty($acte['nom']))
                                                    <strong>Activitat:</strong> {{ $acte['nom'] }}<br>
                                                @endif
                                                @if (! empty($acte['data']))
                                                    <strong>Data:</strong> {{ $acte['data'] }}<br>
                                                @endif
                                                <strong>Horari:</strong> {{ $acte['horari'] }}<br>
                                                <strong>Ubicació:</strong> {{ $acte['ubicacio'] }}
                                            @empty
                                                @if ($accesLliure)
                                                    <strong>Horari:</strong> Accés lliure<br>
                                                    <strong>Ubicació:</strong> Pots entrar a qualsevol activitat de la jornada.
                                                @endif
                                            @endforelse
                                        </td>
                                    </tr>
                                </table>
                            @endif

                            @if ($usuari && $contrasenya)
                                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#eff6ff;border:1px solid #93c5fd;border-radius:10px;margin:16px 0;">
                                    <tr>
                                        <td style="padding:14px 16px;font-size:14px;line-height:1.6;">
                                            <strong>Dades d'inici de sessió (escanejador)</strong><br>
                                            <strong>Usuari:</strong> {{ $usuari }}<br>
                                            <strong>Contrasenya:</strong> <span style="font-family:Consolas,Menlo,monospace;">{{ $contrasenya }}</span><br>
                                            <strong>Accés:</strong> <a href="{{ $loginUrl }}" style="color:#1d4ed8;">{{ $loginUrl }}</a>
                                        </td>
                                    </tr>
                                </table>
                            @endif

                            @if ($qrPng)
                                <p>
                                    <strong>QR:</strong> adjunt com a imatge (<em>QR-Jornada-Solidaria.png</em>).
                                    És molt recomanable descarregar la imatge per no dependre de la connexió a la xarxa.
                                </p>
                                <p style="text-align:center;margin:18px 0;">
                                    <img src="{{ $message->embedData($qrPng, 'QR-Jornada-Solidaria.png', 'image/png') }}"
                                         alt="El teu codi QR personal" width="240" height="240"
                                         style="display:inline-block;width:240px;height:240px;border:1px solid #e1eae4;border-radius:10px;padding:8px;background:#ffffff;">
                                </p>
                                <p>En entrar a l'institut us escanejaran el QR per poder accedir.</p>
                            @endif

                            <p>
                                Moltes gràcies per la vostra atenció, esperem que gaudiu de l'event.<br>
                                Bon Nadal :)
                            </p>
                        </td>
                    </tr>
                </table>
                <p style="font-size:12px;color:#7b8a82;margin-top:14px;">El QR és personal i intransferible.</p>
            </td>
        </tr>
    </table>
</body>
</html>
