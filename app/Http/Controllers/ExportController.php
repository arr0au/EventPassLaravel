<?php

namespace App\Http\Controllers;

use App\Models\Alumne;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function assistencia(Request $request): StreamedResponse
    {
        $validated = $request->validate([
            'classe' => 'nullable|string|max:32',
            'esdeveniment_id' => 'nullable|integer|exists:esdeveniment,id',
        ]);

        $classe = trim((string) ($validated['classe'] ?? ''));
        $esdevenimentId = $validated['esdeveniment_id'] ?? null;

        $alumnes = Alumne::query()
            ->with([
                'matriculacions' => fn ($query) => $query
                    ->with('esdeveniment')
                    ->when($esdevenimentId, fn ($q) => $q->where('esdeveniment_id', $esdevenimentId))
                    ->orderBy('Data')
                    ->orderBy('Hora'),
            ])
            ->when($classe !== '', fn ($q) => $q->where('GrupClasse', $classe))
            ->orderBy('GrupClasse')
            ->orderBy('Cognom')
            ->orderBy('Nom')
            ->get();

        if ($classe !== '') {
            $nomFitxer = 'assistencia_classe_'.Str::slug($classe, '_').'_'.now()->format('Ymd_His').'.csv';
        } elseif ($esdevenimentId !== null) {
            $nomFitxer = "assistencia_acte_{$esdevenimentId}_".now()->format('Ymd_His').'.csv';
        } else {
            $nomFitxer = 'assistencia_total_alumnes_'.now()->format('Ymd_His').'.csv';
        }

        return $this->streamCsv(
            $nomFitxer,
            [
                'GrupClasse',
                'DNI_NIE',
                'Cognom',
                'Nom',
                'Correu',
                'Acces_Lliure',
                'Acte_Assignat',
                'Ubicacio',
                'Horari',
                'Estat_Assistencia',
                'Retard',
                'Hora_Validacio',
                'Punt_de_Control',
                'Puntuacio',
            ],
            function ($handle) use ($alumnes, $esdevenimentId): void {
                foreach ($alumnes as $alumne) {
                    if ($alumne->matriculacions->isEmpty()) {
                        if ($esdevenimentId !== null) {
                            continue;
                        }

                        $this->writeCsvRow($handle, [
                            $alumne->GrupClasse,
                            $alumne->DNI_NIE,
                            $alumne->Cognom,
                            $alumne->Nom,
                            $alumne->Correu,
                            $alumne->Acces_Lliure ? 'Sí' : 'No',
                            '—',
                            '—',
                            '—',
                            $alumne->Acces_Lliure ? 'Accés lliure (sense assistències)' : 'Sense acte assignat',
                            '—',
                            '—',
                            '—',
                            $alumne->Puntuacio,
                        ]);

                        continue;
                    }

                    foreach ($alumne->matriculacions as $matriculacio) {
                        $acte = $matriculacio->esdeveniment;
                        $horari = $acte && $acte->Hora_Inici && $acte->Hora_Finalitzacio
                            ? substr((string) $acte->Hora_Inici, 0, 5).' - '.substr((string) $acte->Hora_Finalitzacio, 0, 5)
                            : '—';
                        $estatAssistencia = $matriculacio->Validacio_correcta
                            ? ($matriculacio->Retard ? 'Presentat (Retard)' : 'Presentat')
                            : 'NO PRESENTAT';
                        $retardText = $matriculacio->Validacio_correcta
                            ? ($matriculacio->Retard ? 'Sí' : 'No')
                            : '—';

                        $this->writeCsvRow($handle, [
                            $alumne->GrupClasse,
                            $alumne->DNI_NIE,
                            $alumne->Cognom,
                            $alumne->Nom,
                            $alumne->Correu,
                            $alumne->Acces_Lliure ? 'Sí' : 'No',
                            $acte?->Nom ?? '—',
                            $acte?->Ubicacio ?? '—',
                            $horari,
                            $estatAssistencia,
                            $retardText,
                            $matriculacio->Hora ? substr((string) $matriculacio->Hora, 0, 5) : '—',
                            $matriculacio->Punt_de_control ?: '—',
                            $alumne->Puntuacio,
                        ]);
                    }
                }
            },
        );
    }

    public function ranquingAlumnes(Request $request): StreamedResponse
    {
        $classe = trim((string) $request->input('classe'));

        $alumnes = Alumne::query()
            ->withCount([
                'matriculacions as assistencies_validades_count' => fn ($q) => $q->where('Validacio_correcta', true),
            ])
            ->when($classe !== '', fn ($q) => $q->where('GrupClasse', 'like', "%{$classe}%"))
            ->orderByDesc('Puntuacio')
            ->orderBy('Cognom')
            ->orderBy('Nom')
            ->get()
            ->values();

        $nomFitxer = 'ranquing_alumnes_'.now()->format('Ymd_His').'.csv';

        return $this->streamCsv(
            $nomFitxer,
            [
                'Posicio',
                'GrupClasse',
                'DNI_NIE',
                'Cognom',
                'Nom',
                'Correu',
                'Puntuacio',
                'Assistencies_Validades',
                'Acces_Lliure',
            ],
            function ($handle) use ($alumnes): void {
                foreach ($alumnes as $index => $alumne) {
                    $this->writeCsvRow($handle, [
                        $index + 1,
                        $alumne->GrupClasse,
                        $alumne->DNI_NIE,
                        $alumne->Cognom,
                        $alumne->Nom,
                        $alumne->Correu,
                        $alumne->Puntuacio,
                        $alumne->assistencies_validades_count,
                        $alumne->Acces_Lliure ? 'Sí' : 'No',
                    ]);
                }
            },
        );
    }

    public function ranquingClasses(Request $request): StreamedResponse
    {
        $classe = trim((string) $request->input('classe'));

        $alumnes = Alumne::query()
            ->with([
                'matriculacions' => fn ($q) => $q->select(['id', 'persona_id', 'Tipus_Persona', 'Validacio_correcta']),
            ])
            ->when($classe !== '', fn ($q) => $q->where('GrupClasse', 'like', "%{$classe}%"))
            ->get(['id', 'DNI_NIE', 'GrupClasse', 'Puntuacio']);

        $classes = $alumnes
            ->groupBy('GrupClasse')
            ->map(function ($grup, string $nomClasse): array {
                $totalAlumnes = $grup->count();
                $alumnesPresentats = $grup->filter(
                    fn (Alumne $alumne): bool => $alumne->matriculacions->contains('Validacio_correcta', true)
                )->count();
                $puntuacioTotal = (int) $grup->sum('Puntuacio');

                return [
                    'grup' => $nomClasse,
                    'total_alumnes' => $totalAlumnes,
                    'alumnes_presentats' => $alumnesPresentats,
                    'alumnes_no_presentats' => $totalAlumnes - $alumnesPresentats,
                    'puntuacio_total' => $puntuacioTotal,
                    'mitjana_punts' => $totalAlumnes > 0 ? number_format($puntuacioTotal / $totalAlumnes, 2, '.', '') : '0.00',
                ];
            })
            ->sort(function (array $a, array $b): int {
                if ($a['puntuacio_total'] !== $b['puntuacio_total']) {
                    return $b['puntuacio_total'] <=> $a['puntuacio_total'];
                }

                return strcmp($a['grup'], $b['grup']);
            })
            ->values();

        $nomFitxer = 'ranquing_classes_'.now()->format('Ymd_His').'.csv';

        return $this->streamCsv(
            $nomFitxer,
            [
                'Posicio',
                'GrupClasse',
                'Total_Alumnes',
                'Alumnes_Presentats',
                'Alumnes_No_Presentats',
                'Puntuacio_Total',
                'Mitjana_Punts',
            ],
            function ($handle) use ($classes): void {
                foreach ($classes as $index => $fila) {
                    $this->writeCsvRow($handle, [
                        $index + 1,
                        $fila['grup'],
                        $fila['total_alumnes'],
                        $fila['alumnes_presentats'],
                        $fila['alumnes_no_presentats'],
                        $fila['puntuacio_total'],
                        $fila['mitjana_punts'],
                    ]);
                }
            },
        );
    }

    /**
     * @param  array<int, string>  $headers
     */
    private function streamCsv(string $filename, array $headers, callable $writeRows): StreamedResponse
    {
        return response()->streamDownload(function () use ($headers, $writeRows): void {
            $handle = fopen('php://output', 'wb');
            if ($handle === false) {
                return;
            }

            fwrite($handle, "\xEF\xBB\xBF");
            $this->writeCsvRow($handle, $headers);
            $writeRows($handle);
            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * @param  resource  $handle
     * @param  array<int, mixed>  $row
     */
    private function writeCsvRow($handle, array $row): void
    {
        $sanitized = array_map(fn (mixed $cell): string => $this->sanitizeCell($cell), $row);
        fputcsv($handle, $sanitized, ';');
    }

    private function sanitizeCell(mixed $value): string
    {
        $text = (string) ($value ?? '');
        if ($text !== '' && in_array($text[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'".$text;
        }

        return $text;
    }
}
