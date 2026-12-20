<?php

namespace App\Services;

use App\Enums\PriorityLevel;
use App\Models\MooraCalculation;
use App\Models\MooraCalculationItem;

class MooraPdfExporter
{
    public function generate(
        MooraCalculation $calculation,
        bool $includeRanking = true,
        bool $includeDetails = true,
    ): string {
        if (! $includeRanking && ! $includeDetails) {
            $includeRanking = true;
        }

        $calculation->loadMissing(['items', 'rankedItems']);

        $pdf = new SimplePdfBuilder;
        $dateText = $calculation->calculated_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i').' WIB';
        $pdf->setFooterLeft('SPK Priority Procurement (MOORA Berbasis Data SAP) | Tanggal Hitung: '.$dateText);

        $this->renderHeaderBanner($pdf, $calculation, $dateText);

        if ($includeRanking) {
            $this->renderRankingTable($pdf, $calculation);
        }

        if ($includeDetails) {
            $this->renderCriteriaTable($pdf, $calculation);
            $this->renderStepTables($pdf, $calculation);
        }

        $this->renderSignatureBlock($pdf, $calculation, $dateText);

        return $pdf->output();
    }

    private function renderHeaderBanner(SimplePdfBuilder $pdf, MooraCalculation $calculation, string $dateText): void
    {
        $x = $pdf->marginLeft();
        $w = $pdf->contentWidth();
        $y = $pdf->cursorY();

        $pdf->drawRect($x, $y, $w, 56.0, [0.231, 0.157, 0.118]);
        $pdf->drawRect($x, $y + 52.0, $w, 4.0, [0.859, 0.353, 0.259]);

        $pdf->drawText(
            $x + 14.0,
            $y + 10.0,
            'LAPORAN PRIORITAS PENGADAAN SPAREPART - METODE MOORA',
            13.5,
            'F2',
            [1.0, 1.0, 1.0],
            $w - 28.0,
        );
        $pdf->drawText(
            $x + 14.0,
            $y + 30.0,
            'Sistem Pendukung Keputusan Pemilihan Prioritas Pengadaan Sparepart Berbasis Data SAP',
            8.8,
            'F1',
            [0.93, 0.89, 0.85],
            $w - 28.0,
        );

        $pdf->advanceY(64.0);

        $metaY = $pdf->cursorY();
        $colW = $w / 4.0;
        $metaItems = [
            ['Tanggal Perhitungan', $dateText],
            ['Dihitung Oleh', $calculation->calculated_by_label],
            ['Jumlah Sparepart', $calculation->spareparts_count.' item'],
            ['Prioritas #1', ($calculation->top_sparepart_name ?? '-').' (Yi: '.number_format((float) $calculation->top_yi_score, 4).')'],
        ];

        foreach ($metaItems as $idx => [$label, $value]) {
            $bx = $x + ($idx * $colW);
            $pdf->drawRect($bx, $metaY, $colW - 6.0, 32.0, [1.0, 1.0, 1.0], [0.918, 0.875, 0.835], 0.5);
            $pdf->drawText($bx + 8.0, $metaY + 5.0, $label, 7.2, 'F1', [0.478, 0.388, 0.337], $colW - 20.0);
            $pdf->drawText($bx + 8.0, $metaY + 16.5, $value, 8.6, 'F2', [0.176, 0.118, 0.090], $colW - 20.0);
        }

        $pdf->advanceY(42.0);
    }

    private function renderRankingTable(SimplePdfBuilder $pdf, MooraCalculation $calculation): void
    {
        $pdf->drawSectionHeading(
            'Urutan Prioritas Pengadaan Sparepart',
            'Rumus: Yi = Sigma Benefit - Sigma Cost. Nilai Yi terbesar menempati peringkat 1 (paling dahulu dibuatkan PR).',
        );

        $columns = [
            ['label' => 'Rank', 'width' => 34.0, 'align' => 'center'],
            ['label' => 'Alt.', 'width' => 34.0, 'align' => 'center'],
            ['label' => 'No. Material', 'width' => 68.0, 'align' => 'left'],
            ['label' => 'Deskripsi Sparepart', 'width' => 148.0, 'align' => 'left'],
            ['label' => 'Stok', 'width' => 36.0, 'align' => 'right'],
            ['label' => 'ROP', 'width' => 36.0, 'align' => 'right'],
            ['label' => 'Selisih', 'width' => 48.0, 'align' => 'right'],
            ['label' => 'Lead Time', 'width' => 54.0, 'align' => 'right'],
            ['label' => 'Pakai/Thn', 'width' => 52.0, 'align' => 'right'],
            ['label' => 'Harga Satuan', 'width' => 84.0, 'align' => 'right'],
            ['label' => 'Benefit', 'width' => 46.0, 'align' => 'right'],
            ['label' => 'Cost', 'width' => 42.0, 'align' => 'right'],
            ['label' => 'Skor Yi', 'width' => 48.0, 'align' => 'right'],
            ['label' => 'Prioritas', 'width' => 47.89, 'align' => 'center'],
        ];

        $rows = [];
        foreach ($calculation->rankedItems as $item) {
            /** @var MooraCalculationItem $item */
            [$fill, $color] = $this->priorityColors($item->priority);

            $rows[] = [
                ['text' => '#'.$item->rank, 'bold' => true],
                ['text' => $item->alt_code, 'bold' => true],
                $item->material_number,
                ['text' => $item->description, 'bold' => true],
                (string) $item->current_stock,
                (string) $item->rop,
                ['text' => (string) $item->rop_gap, 'bold' => true],
                $item->lead_time_days.' hr',
                (string) $item->annual_usage,
                'Rp '.number_format($item->unit_price, 0, ',', '.'),
                number_format($item->benefit_sum, 4, '.', ''),
                number_format($item->cost_sum, 4, '.', ''),
                ['text' => number_format($item->yi_score, 4, '.', ''), 'bold' => true],
                ['text' => $item->priority->value, 'bold' => true, 'fill' => $fill, 'color' => $color],
            ];
        }

        $pdf->drawTable($columns, $rows, 7.5, 18.0);
    }

    private function renderCriteriaTable(SimplePdfBuilder $pdf, MooraCalculation $calculation): void
    {
        $pdf->drawSectionHeading(
            'Kriteria dan Bobot yang Dipakai',
            'Angka ditampilkan 4 desimal. Sistem menghitung dengan presisi penuh pada setiap tahapan MOORA.',
        );

        $columns = [
            ['label' => 'Kode', 'width' => 55.0, 'align' => 'center'],
            ['label' => 'Nama Kriteria', 'width' => 195.0, 'align' => 'left'],
            ['label' => 'Keterangan', 'width' => 270.0, 'align' => 'left'],
            ['label' => 'Jenis', 'width' => 75.0, 'align' => 'center'],
            ['label' => 'Sumber Data', 'width' => 105.0, 'align' => 'left'],
            ['label' => 'Bobot (w)', 'width' => 77.89, 'align' => 'right'],
        ];

        $rows = [];
        foreach ($calculation->criteria_snapshot as $criterion) {
            $isBenefit = ($criterion['type'] ?? 'benefit') === 'benefit';
            $rows[] = [
                ['text' => (string) $criterion['code'], 'bold' => true],
                ['text' => (string) $criterion['name'], 'bold' => true],
                (string) ($criterion['description'] ?? ''),
                [
                    'text' => $isBenefit ? 'Benefit' : 'Cost',
                    'bold' => true,
                    'fill' => $isBenefit ? [0.910, 0.973, 0.941] : [1.0, 0.961, 0.894],
                    'color' => $isBenefit ? [0.086, 0.639, 0.416] : [0.706, 0.455, 0.071],
                ],
                (string) ($criterion['data_source'] ?? 'SAP'),
                ['text' => rtrim(rtrim(number_format((float) $criterion['weight'], 2, '.', ''), '0'), '.').'%', 'bold' => true],
            ];
        }

        $pdf->drawTable($columns, $rows, 7.8, 17.0);
    }

    private function renderStepTables(SimplePdfBuilder $pdf, MooraCalculation $calculation): void
    {
        $criteria = $calculation->criteria_snapshot;
        $critCount = max(1, count($criteria));
        $altWidth = 56.0;
        $nameWidth = 190.0;
        $critWidth = ($pdf->contentWidth() - $altWidth - $nameWidth) / $critCount;

        // Step 1: Decision Matrix
        $pdf->drawSectionHeading(
            'Langkah 1: Matriks Keputusan (x)',
            'Nilai awal tiap sparepart. Selisih ROP = ROP dikurangi stok saat ini.',
        );

        $step1Cols = [
            ['label' => 'Alt.', 'width' => $altWidth, 'align' => 'center'],
            ['label' => 'Sparepart', 'width' => $nameWidth, 'align' => 'left'],
        ];
        foreach ($criteria as $c) {
            $step1Cols[] = [
                'label' => $c['code'].($c['field_key'] === 'unit_price' ? ' (Rp)' : ''),
                'width' => $critWidth,
                'align' => 'right',
            ];
        }

        $step1Rows = [];
        foreach ($calculation->items as $item) {
            /** @var MooraCalculationItem $item */
            $row = [['text' => $item->alt_code, 'bold' => true], $item->description];
            foreach ($criteria as $c) {
                $val = (float) ($item->raw_values[$c['code']] ?? 0);
                $row[] = number_format($val, 0, ',', '.');
            }
            $step1Rows[] = $row;
        }
        $pdf->drawTable($step1Cols, $step1Rows, 7.8, 17.0);

        // Step 2: Normalization Divisors
        $pdf->drawSectionHeading(
            'Langkah 2: Pembagi Normalisasi',
            'Akar dari jumlah kuadrat tiap kolom kriteria (Akar Sigma x^2).',
        );

        $sqRow = [['text' => 'Sigma x^2', 'bold' => true], 'Jumlah kuadrat kolom'];
        $denomRow = [['text' => 'Akar', 'bold' => true], 'Pembagi normalisasi'];
        foreach ($criteria as $c) {
            $code = $c['code'];
            $sqVal = (float) ($calculation->sum_squares[$code] ?? 0);
            $dVal = (float) ($calculation->denominators[$code] ?? 0);
            $sqRow[] = number_format($sqVal, 0, ',', '.');
            $denomRow[] = ['text' => number_format($dVal, $c['field_key'] === 'unit_price' ? 2 : 4, '.', ','), 'bold' => true];
        }
        $pdf->drawTable($step1Cols, [$sqRow, $denomRow], 7.8, 17.0);

        // Step 3: Normalized Matrix
        $pdf->drawSectionHeading(
            'Langkah 3: Matriks Ternormalisasi (x*)',
            'Rumus: x* = x dibagi pembagi kolomnya (x / Akar Sigma x^2).',
        );

        $step3Cols = [
            ['label' => 'Alt.', 'width' => $altWidth, 'align' => 'center'],
            ['label' => 'Sparepart', 'width' => $nameWidth, 'align' => 'left'],
        ];
        foreach ($criteria as $c) {
            $step3Cols[] = ['label' => (string) $c['code'], 'width' => $critWidth, 'align' => 'right'];
        }

        $step3Rows = [];
        foreach ($calculation->items as $item) {
            /** @var MooraCalculationItem $item */
            $row = [['text' => $item->alt_code, 'bold' => true], $item->description];
            foreach ($criteria as $c) {
                $row[] = number_format((float) ($item->normalized_values[$c['code']] ?? 0), 4, '.', '');
            }
            $step3Rows[] = $row;
        }
        $pdf->drawTable($step3Cols, $step3Rows, 7.8, 17.0);

        // Step 4: Weighted Normalized Matrix
        $pdf->drawSectionHeading(
            'Langkah 4: Matriks Ternormalisasi Terbobot (w x x*)',
            'Setiap nilai x* dikalikan dengan bobot kriterianya.',
        );

        $step4Cols = [
            ['label' => 'Alt.', 'width' => $altWidth, 'align' => 'center'],
            ['label' => 'Sparepart', 'width' => $nameWidth, 'align' => 'left'],
        ];
        foreach ($criteria as $c) {
            $w = rtrim(rtrim(number_format((float) $c['weight'], 2, '.', ''), '0'), '.');
            $step4Cols[] = ['label' => "{$c['code']} (x{$w}%)", 'width' => $critWidth, 'align' => 'right'];
        }

        $step4Rows = [];
        foreach ($calculation->items as $item) {
            /** @var MooraCalculationItem $item */
            $row = [['text' => $item->alt_code, 'bold' => true], $item->description];
            foreach ($criteria as $c) {
                $row[] = number_format((float) ($item->weighted_values[$c['code']] ?? 0), 4, '.', '');
            }
            $step4Rows[] = $row;
        }
        $pdf->drawTable($step4Cols, $step4Rows, 7.8, 17.0);

        // Step 5: Yi & Ranking Summary
        $pdf->drawSectionHeading(
            'Langkah 5: Nilai Optimasi (Yi) dan Peringkat',
            'Yi = Sigma Benefit - Sigma Cost. Diurutkan dari peringkat 1 (tertinggi).',
        );

        $step5Cols = [
            ['label' => 'Alt.', 'width' => 56.0, 'align' => 'center'],
            ['label' => 'No. Material', 'width' => 95.0, 'align' => 'left'],
            ['label' => 'Sparepart', 'width' => 235.0, 'align' => 'left'],
            ['label' => 'Sigma Benefit', 'width' => 98.0, 'align' => 'right'],
            ['label' => 'Sigma Cost', 'width' => 90.0, 'align' => 'right'],
            ['label' => 'Nilai Yi', 'width' => 82.0, 'align' => 'right'],
            ['label' => 'Peringkat', 'width' => 56.0, 'align' => 'center'],
            ['label' => 'Prioritas', 'width' => 65.89, 'align' => 'center'],
        ];

        $step5Rows = [];
        foreach ($calculation->rankedItems as $item) {
            /** @var MooraCalculationItem $item */
            [$fill, $color] = $this->priorityColors($item->priority);

            $step5Rows[] = [
                ['text' => $item->alt_code, 'bold' => true],
                $item->material_number,
                ['text' => $item->description, 'bold' => true],
                number_format($item->benefit_sum, 4, '.', ''),
                number_format($item->cost_sum, 4, '.', ''),
                ['text' => number_format($item->yi_score, 4, '.', ''), 'bold' => true],
                ['text' => (string) $item->rank, 'bold' => true],
                ['text' => $item->priority->value, 'bold' => true, 'fill' => $fill, 'color' => $color],
            ];
        }
        $pdf->drawTable($step5Cols, $step5Rows, 7.8, 17.0);
    }

    private function renderSignatureBlock(SimplePdfBuilder $pdf, MooraCalculation $calculation, string $dateText): void
    {
        $pdf->ensureSpace(78.0);
        $y = $pdf->cursorY() + 6.0;
        $x = $pdf->marginLeft();
        $w = $pdf->contentWidth();
        $boxW = 220.0;

        $pdf->drawText($x, $y, 'Disusun oleh,', 8.5, 'F1', [0.478, 0.388, 0.337]);
        $pdf->drawText($x, $y + 42.0, '_______________________________', 8.5, 'F1', [0.478, 0.388, 0.337]);
        $pdf->drawText($x, $y + 54.0, $calculation->calculated_by_label, 8.8, 'F2', [0.176, 0.118, 0.090]);

        $rightX = $x + $w - $boxW;
        $pdf->drawText($rightX, $y, 'Mengetahui (Lampiran PR - '.$dateText.'),', 8.5, 'F1', [0.478, 0.388, 0.337]);
        $pdf->drawText($rightX, $y + 42.0, '_______________________________', 8.5, 'F1', [0.478, 0.388, 0.337]);
        $pdf->drawText($rightX, $y + 54.0, 'Penanggung Jawab Divisi', 8.8, 'F2', [0.176, 0.118, 0.090]);
    }

    /**
     * @return array{0: array{0: float, 1: float, 2: float}, 1: array{0: float, 1: float, 2: float}}
     */
    private function priorityColors(PriorityLevel $priority): array
    {
        return match ($priority) {
            PriorityLevel::Tinggi => [[0.988, 0.925, 0.910], [0.859, 0.353, 0.259]],
            PriorityLevel::Sedang => [[1.0, 0.961, 0.894], [0.706, 0.455, 0.071]],
            PriorityLevel::Rendah => [[0.945, 0.961, 0.976], [0.478, 0.388, 0.337]],
        };
    }
}
