<?php

namespace App\Console\Commands;

use App\Mail\JornadaQrMail;
use App\Models\Alumne;
use App\Models\Convidat;
use App\Models\Escanejador;
use App\Models\Matriculacio;
use BaconQrCode\Common\ErrorCorrectionLevel;
use BaconQrCode\Encoder\Encoder;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Throwable;

#[Signature('jornada:enviar-correus
    {--tipus=tots : alumnes, convidats, escanejadors o tots}
    {--demo : Envia 1 correu de prova de cada cas (requereix --test-to)}
    {--dry-run : Mostra a qui s\'enviaria sense enviar res}
    {--test-to= : Envia els correus a aquesta adreça en lloc de a les persones reals}
    {--limit= : Màxim de correus a enviar}
    {--only= : Envia només a aquest correu concret}
    {--pausa=400 : Mil·lisegons d\'espera entre correus (límits de l\'SMTP)}
    {--incloure-sense-acte : Envia també als alumnes sense activitat assignada ni accés lliure}
    {--escanejadors-csv= : CSV (;) amb columnes Nom;Correu;Ubicacio;Horari (i Activitat opcional) dels escanejadors}
    {--credencials= : CSV de credencials (per defecte storage/app/private/credencials_jornada.csv)}')]
#[Description('Envia per SMTP el correu amb el QR i les dades de la Jornada Solidària a tots els usuaris')]
class EnviarCorreusJornada extends Command
{
    public function handle(): int
    {
        if (! function_exists('imagecreatetruecolor')) {
            $this->error("Falta l'extensió PHP GD (sudo apt install php-gd) per generar el QR en PNG.");

            return self::FAILURE;
        }

        $testTo = trim((string) $this->option('test-to'));

        if ($this->option('demo')) {
            if ($testTo === '' || ! filter_var($testTo, FILTER_VALIDATE_EMAIL)) {
                $this->error('Per seguretat, --demo requereix un correu vàlid a --test-to=el_teu@correu.com');

                return self::FAILURE;
            }

            $destinataris = $this->destinatarisDemo($testTo);
        } else {
            $tipus = (string) $this->option('tipus');
            $teTipus = fn (string $nom): bool => in_array($tipus, ['tots', $nom], true);

            $destinataris = [];

            if ($teTipus('alumnes')) {
                array_push($destinataris, ...$this->destinatarisAlumnes());
            }

            if ($teTipus('convidats')) {
                array_push($destinataris, ...$this->destinatarisConvidats());
            }

            if ($teTipus('escanejadors')) {
                array_push($destinataris, ...$this->destinatarisEscanejadors());
            }

            $only = mb_strtolower(trim((string) $this->option('only')));
            if ($only !== '') {
                $destinataris = array_values(array_filter(
                    $destinataris,
                    fn (array $d): bool => mb_strtolower($d['correu']) === $only
                ));
            }

            $limit = $this->option('limit') !== null ? (int) $this->option('limit') : null;
            if ($testTo !== '' && $limit === null) {
                $limit = 1;
            }

            if ($limit !== null) {
                $destinataris = array_slice($destinataris, 0, $limit);
            }
        }

        $this->info(count($destinataris).' correu(s) preparats.');

        if ($this->option('dry-run')) {
            foreach ($destinataris as $destinatari) {
                $this->line("[{$destinatari['tipus']}] {$destinatari['correu']}");
            }

            return self::SUCCESS;
        }

        $enviats = 0;
        $fallits = 0;
        $pausa = max(0, (int) $this->option('pausa'));

        foreach ($destinataris as $destinatari) {
            try {
                $mailable = new JornadaQrMail(
                    nomComplet: $destinatari['nom'],
                    actes: $destinatari['actes'],
                    accesLliure: $destinatari['acces_lliure'],
                    qrPng: $destinatari['qr'] !== null ? $this->generarQrPng($destinatari['qr']) : null,
                    usuari: $destinatari['usuari'],
                    contrasenya: $destinatari['contrasenya'],
                    partylanEnllacos: $destinatari['partylan_enllacos'],
                    assumpte: $destinatari['assumpte'] ?? null,
                );

                Mail::to($testTo !== '' ? $testTo : $destinatari['correu'])->send($mailable);
                $enviats++;
                $this->line("OK  [{$destinatari['tipus']}] {$destinatari['correu']}");
            } catch (Throwable $e) {
                $fallits++;
                $this->error("ERROR [{$destinatari['tipus']}] {$destinatari['correu']}: {$e->getMessage()}");
            }

            if ($pausa > 0) {
                usleep($pausa * 1000);
            }
        }

        $this->info("Enviats: {$enviats} · Fallits: {$fallits}");

        return $fallits > 0 ? self::FAILURE : self::SUCCESS;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function destinatarisDemo(string $correuDesti): array
    {
        $actesPrimerTorn = [[
            'nom' => 'Presentació 1 (Primera Hora)',
            'data' => '18/12/2026',
            'horari' => '15:00 – 16:00',
            'ubicacio' => 'A17',
        ]];

        $actesSegonTorn = [[
            'nom' => 'Presentació 4 (Segona Hora)',
            'data' => '18/12/2026',
            'horari' => '16:00 – 17:00',
            'ubicacio' => 'A21',
        ]];

        $actesOrganitzacio = [[
            'nom' => 'DEF 1 (A17)',
            'data' => '18/12/2026',
            'horari' => '15:00 – 18:00',
            'ubicacio' => 'A17',
        ]];

        $actesEscanejador = [[
            'nom' => 'CONTROL ACCÉS',
            'data' => null,
            'horari' => '15:00 – 18:00',
            'ubicacio' => 'Entrada',
        ]];

        $actesConvidat = [[
            'nom' => 'Presentació 2 (Primera Hora)',
            'data' => '18/12/2026',
            'horari' => '15:00 – 16:00',
            'ubicacio' => 'A18',
        ]];

        return [
            [
                'tipus' => 'demo:visitant-1r-torn',
                'correu' => $correuDesti,
                'nom' => 'Laura Exemple',
                'actes' => $actesPrimerTorn,
                'acces_lliure' => false,
                'qr' => 'DEMO-QR-VISITANT-1R-TORN',
                'usuari' => null,
                'contrasenya' => null,
                'partylan_enllacos' => $this->enllacosPartylanPerAlumne($actesPrimerTorn, false),
                'assumpte' => '[PROVA 1/6 · Visitant 1r torn 15:00] El teu QR per a la Jornada Solidària 2026-2027',
            ],
            [
                'tipus' => 'demo:visitant-2n-torn',
                'correu' => $correuDesti,
                'nom' => 'Marc Exemple',
                'actes' => $actesSegonTorn,
                'acces_lliure' => false,
                'qr' => 'DEMO-QR-VISITANT-2N-TORN',
                'usuari' => null,
                'contrasenya' => null,
                'partylan_enllacos' => $this->enllacosPartylanPerAlumne($actesSegonTorn, false),
                'assumpte' => '[PROVA 2/6 · Visitant 2n torn 16:00] El teu QR per a la Jornada Solidària 2026-2027',
            ],
            [
                'tipus' => 'demo:acces-lliure',
                'correu' => $correuDesti,
                'nom' => 'Paula Exemple',
                'actes' => [],
                'acces_lliure' => true,
                'qr' => 'DEMO-QR-ACCES-LLIURE',
                'usuari' => null,
                'contrasenya' => null,
                'partylan_enllacos' => $this->enllacosPartylanPerAlumne([], true),
                'assumpte' => '[PROVA 3/6 · Accés lliure] El teu QR per a la Jornada Solidària 2026-2027',
            ],
            [
                'tipus' => 'demo:organitzacio',
                'correu' => $correuDesti,
                'nom' => 'Pau Exemple',
                'actes' => $actesOrganitzacio,
                'acces_lliure' => false,
                'qr' => 'DEMO-QR-ORGANITZACIO',
                'usuari' => null,
                'contrasenya' => null,
                'partylan_enllacos' => $this->enllacosPartylanPerAlumne($actesOrganitzacio, false),
                'assumpte' => '[PROVA 4/6 · Alumne Organització] El teu QR per a la Jornada Solidària 2026-2027',
            ],
            [
                'tipus' => 'demo:escanejador',
                'correu' => $correuDesti,
                'nom' => 'Alex Exemple',
                'actes' => $actesEscanejador,
                'acces_lliure' => false,
                'qr' => 'DEMO-QR-ESCANEJADOR',
                'usuari' => 'Alex Exemple',
                'contrasenya' => 'Ab3X9kLm',
                'partylan_enllacos' => [],
                'assumpte' => '[PROVA 5/6 · Escanejador] El teu QR per a la Jornada Solidària 2026-2027',
            ],
            [
                'tipus' => 'demo:convidat',
                'correu' => $correuDesti,
                'nom' => 'Marta Exemple',
                'actes' => $actesConvidat,
                'acces_lliure' => false,
                'qr' => 'DEMO-QR-CONVIDAT',
                'usuari' => null,
                'contrasenya' => null,
                'partylan_enllacos' => [],
                'assumpte' => '[PROVA 6/6 · Convidat] El teu QR per a la Jornada Solidària 2026-2027',
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function destinatarisAlumnes(): array
    {
        $actesPerDni = $this->actesPerPersona('alumne');
        $destinataris = [];
        $sensActe = 0;
        $senseCorreu = 0;

        foreach (Alumne::orderBy('id')->get() as $alumne) {
            if (! filter_var($alumne->Correu, FILTER_VALIDATE_EMAIL)) {
                $senseCorreu++;

                continue;
            }

            $actes = $actesPerDni[$alumne->DNI_NIE] ?? [];

            if ($actes === [] && ! $alumne->Acces_Lliure && ! $this->option('incloure-sense-acte')) {
                $sensActe++;

                continue;
            }

            $esAccesLliure = (bool) $alumne->Acces_Lliure;

            $destinataris[] = [
                'tipus' => $this->subtipusAlumne($actes, $esAccesLliure),
                'correu' => $alumne->Correu,
                'nom' => trim("{$alumne->Nom} {$alumne->Cognom}"),
                'actes' => $actes,
                'acces_lliure' => $esAccesLliure,
                'qr' => filled($alumne->QR_Personal) ? $alumne->QR_Personal : $alumne->DNI_NIE,
                'usuari' => null,
                'contrasenya' => null,
                'partylan_enllacos' => $this->enllacosPartylanPerAlumne($actes, $esAccesLliure),
            ];
        }

        $this->avisos('alumnes', $senseCorreu, $sensActe);

        return $destinataris;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function destinatarisConvidats(): array
    {
        $actesPerDni = $this->actesPerPersona('convidat');
        $destinataris = [];
        $sensActe = 0;
        $senseCorreu = 0;

        foreach (Convidat::orderBy('id')->get() as $convidat) {
            if (! filter_var($convidat->Correu, FILTER_VALIDATE_EMAIL)) {
                $senseCorreu++;

                continue;
            }

            $actes = $actesPerDni[$convidat->DNI_NIE] ?? [];

            if ($actes === [] && ! $this->option('incloure-sense-acte')) {
                $sensActe++;

                continue;
            }

            $destinataris[] = [
                'tipus' => 'convidat',
                'correu' => $convidat->Correu,
                'nom' => trim("{$convidat->Nom} {$convidat->Cognom}"),
                'actes' => $actes,
                'acces_lliure' => false,
                'qr' => filled($convidat->QR_Personal) ? $convidat->QR_Personal : $convidat->DNI_NIE,
                'usuari' => null,
                'contrasenya' => null,
                'partylan_enllacos' => [],
            ];
        }

        $this->avisos('convidats', $senseCorreu, $sensActe);

        return $destinataris;
    }

    /**
     * Els escanejadors no tenen correu a la base de dades: es llegeix d'un CSV
     * (Nom;Correu;Ubicacio;Horari, i Activitat opcional) i la contrasenya del CSV de credencials.
     *
     * @return array<int, array<string, mixed>>
     */
    private function destinatarisEscanejadors(): array
    {
        $rutaContactes = trim((string) $this->option('escanejadors-csv'));

        if ($rutaContactes === '') {
            $rutaPerDefecte = storage_path('app/private/escanejadors_jornada.csv');
            if (is_readable($rutaPerDefecte)) {
                $rutaContactes = $rutaPerDefecte;
            }
        }

        if ($rutaContactes === '') {
            $this->warn('Escanejadors omesos: cal --escanejadors-csv=ruta amb les columnes Nom;Correu;Ubicacio;Horari (i Activitat opcional).');

            return [];
        }

        $contactes = collect($this->llegirCsv($rutaContactes))->keyBy(fn (array $fila): string => trim($fila['Nom'] ?? ''));
        $credencials = collect($this->llegirCsv($this->rutaCredencials()))
            ->where('Rol', 'Escanejador')
            ->keyBy(fn (array $fila): string => trim($fila['Identificador'] ?? ''));

        $destinataris = [];

        foreach (Escanejador::orderBy('id')->get() as $escanejador) {
            $contacte = $contactes->get($escanejador->Nom);

            if ($contacte === null || ! filter_var($contacte['Correu'] ?? '', FILTER_VALIDATE_EMAIL)) {
                continue;
            }

            $contrasenya = $credencials->get($escanejador->Nom)['Contrasenya'] ?? null;

            if ($contrasenya === null) {
                $this->warn("Escanejador sense contrasenya al CSV de credencials, omès: {$escanejador->Nom}");

                continue;
            }

            $activitat = trim((string) ($contacte['Activitat'] ?? ''));
            $ubicacio = trim((string) ($contacte['Ubicacio'] ?? ''));
            $horari = trim((string) ($contacte['Horari'] ?? ''));

            $actes = [];
            if ($activitat !== '' || $ubicacio !== '' || $horari !== '') {
                $actes[] = [
                    'nom' => $activitat !== '' ? $activitat : null,
                    'data' => null,
                    'horari' => $horari !== '' ? $horari : null,
                    'ubicacio' => $ubicacio !== '' ? $ubicacio : null,
                ];
            }

            $destinataris[] = [
                'tipus' => 'escanejador',
                'correu' => trim($contacte['Correu']),
                'nom' => $escanejador->Nom,
                'actes' => $actes,
                'acces_lliure' => false,
                'qr' => $escanejador->QR_Personal,
                'usuari' => $escanejador->Nom,
                'contrasenya' => $contrasenya,
                'partylan_enllacos' => [],
            ];
        }

        return $destinataris;
    }

    /**
     * @return array<string, array<int, array{nom: ?string, data: ?string, horari: ?string, ubicacio: ?string}>>
     */
    private function actesPerPersona(string $tipusPersona): array
    {
        $resultat = [];

        $matriculacions = Matriculacio::with('esdeveniment')
            ->where('Tipus_Persona', $tipusPersona)
            ->get()
            ->filter(fn (Matriculacio $m): bool => $m->esdeveniment !== null)
            ->sortBy(fn (Matriculacio $m): string => $m->esdeveniment->Data.$m->esdeveniment->Hora_Inici);

        foreach ($matriculacions as $matriculacio) {
            $acte = $matriculacio->esdeveniment;

            $resultat[$matriculacio->persona_id][] = [
                'nom' => filled($acte->Nom) ? trim((string) $acte->Nom) : null,
                'data' => date('d/m/Y', strtotime((string) $acte->Data)),
                'horari' => substr((string) $acte->Hora_Inici, 0, 5).' – '.substr((string) $acte->Hora_Finalitzacio, 0, 5),
                'ubicacio' => filled($acte->Ubicacio) ? trim((string) $acte->Ubicacio) : null,
            ];
        }

        return $resultat;
    }

    /**
     * @param  array<int, array{nom: ?string, data: ?string, horari: ?string, ubicacio: ?string}>  $actes
     */
    private function subtipusAlumne(array $actes, bool $accesLliure): string
    {
        foreach ($actes as $acte) {
            if (str_starts_with((string) ($acte['nom'] ?? ''), 'Presentació')) {
                $horari = (string) ($acte['horari'] ?? '');

                if (str_starts_with($horari, '15:')) {
                    return 'alumne:visitant-1r-torn';
                }

                if (str_starts_with($horari, '16:')) {
                    return 'alumne:visitant-2n-torn';
                }
            }
        }

        if ($accesLliure) {
            return 'alumne:acces-lliure';
        }

        return $actes !== [] ? 'alumne:organitzacio' : 'alumne:sense-acte';
    }

    /**
     * @param  array<int, array{nom: ?string, data: ?string, horari: ?string, ubicacio: ?string}>  $actes
     * @return array<int, array{etiqueta: string, url: string}>
     */
    private function enllacosPartylanPerAlumne(array $actes, bool $accesLliure): array
    {
        $primerTornUrl = (string) config('services.jornada.partylan_primer_torn_url');
        $segonTornUrl = (string) config('services.jornada.partylan_segon_torn_url');

        foreach ($actes as $acte) {
            if (! str_starts_with((string) ($acte['nom'] ?? ''), 'Presentació')) {
                continue;
            }

            $horari = (string) ($acte['horari'] ?? '');

            if (str_starts_with($horari, '15:') && $primerTornUrl !== '') {
                return [[
                    'etiqueta' => "Formulari d'inscripció a la PartyLAN",
                    'url' => $primerTornUrl,
                ]];
            }

            if (str_starts_with($horari, '16:') && $segonTornUrl !== '') {
                return [[
                    'etiqueta' => "Formulari d'inscripció a la PartyLAN",
                    'url' => $segonTornUrl,
                ]];
            }
        }

        if ($accesLliure) {
            $enllacos = [];

            if ($primerTornUrl !== '') {
                $enllacos[] = [
                    'etiqueta' => "Formulari d'inscripció a la PartyLAN (primer torn, 15:00)",
                    'url' => $primerTornUrl,
                ];
            }

            if ($segonTornUrl !== '') {
                $enllacos[] = [
                    'etiqueta' => "Formulari d'inscripció a la PartyLAN (segon torn, 16:00)",
                    'url' => $segonTornUrl,
                ];
            }

            return $enllacos;
        }

        return [];
    }

    private function avisos(string $grup, int $senseCorreu, int $senseActe): void
    {
        if ($senseCorreu > 0) {
            $this->warn("{$grup}: {$senseCorreu} sense correu vàlid (omesos).");
        }

        if ($senseActe > 0) {
            $this->warn("{$grup}: {$senseActe} sense activitat ni accés lliure (omesos; usa --incloure-sense-acte per incloure'ls).");
        }
    }

    private function rutaCredencials(): string
    {
        return (string) ($this->option('credencials') ?: storage_path('app/private/credencials_jornada.csv'));
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function llegirCsv(string $ruta): array
    {
        if (! is_readable($ruta)) {
            throw new RuntimeException("No es pot llegir el fitxer: {$ruta}");
        }

        $handle = fopen($ruta, 'rb');
        $capcalera = fgetcsv($handle, 0, ';', escape: '');

        if ($capcalera === false) {
            fclose($handle);

            return [];
        }

        $capcalera[0] = ltrim((string) $capcalera[0], "\xEF\xBB\xBF");
        $capcalera = array_map('trim', $capcalera);
        $files = [];

        while (($fila = fgetcsv($handle, 0, ';', escape: '')) !== false) {
            if ($fila === [null] || count($fila) !== count($capcalera)) {
                continue;
            }

            $files[] = array_combine($capcalera, $fila);
        }

        fclose($handle);

        return $files;
    }

    private function generarQrPng(string $contingut, int $escala = 8, int $marge = 4): string
    {
        $matriu = Encoder::encode($contingut, ErrorCorrectionLevel::M())->getMatrix();
        $moduls = $matriu->getWidth();
        $mida = ($moduls + 2 * $marge) * $escala;

        $imatge = imagecreatetruecolor($mida, $mida);
        $blanc = imagecolorallocate($imatge, 255, 255, 255);
        $negre = imagecolorallocate($imatge, 0, 0, 0);
        imagefill($imatge, 0, 0, $blanc);

        for ($y = 0; $y < $moduls; $y++) {
            for ($x = 0; $x < $moduls; $x++) {
                if ($matriu->get($x, $y) === 1) {
                    imagefilledrectangle(
                        $imatge,
                        ($x + $marge) * $escala,
                        ($y + $marge) * $escala,
                        ($x + $marge + 1) * $escala - 1,
                        ($y + $marge + 1) * $escala - 1,
                        $negre
                    );
                }
            }
        }

        ob_start();
        imagepng($imatge);

        return (string) ob_get_clean();
    }
}
