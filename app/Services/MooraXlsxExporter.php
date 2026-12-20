<?php

namespace App\Services;

use App\Enums\PriorityLevel;
use App\Models\MooraCalculation;
use App\Models\MooraCalculationItem;
use RuntimeException;
use ZipArchive;

class MooraXlsxExporter
{
    /** @var array<string, int> */
    private array $sharedStringMap = [];

    /** @var array<int, string> */
    private array $sharedStrings = [];

    /**
     * Build a real OOXML .xlsx binary string for the given calculation.
     */
    public function generate(
        MooraCalculation $calculation,
        bool $includeRanking = true,
        bool $includeDetails = true,
    ): string {
        if (! $includeRanking && ! $includeDetails) {
            $includeRanking = true;
        }

        $this->sharedStringMap = [];
        $this->sharedStrings = [];

        $calculation->loadMissing(['items', 'rankedItems']);

        $sheets = [];
        if ($includeRanking) {
            $sheets[] = [
                'name' => 'Hasil Prioritas',
                'xml' => $this->buildRankingSheetXml($calculation),
            ];
        }

        if ($includeDetails) {
            $sheets[] = [
                'name' => 'Rincian MOORA',
                'xml' => $this->buildDetailsSheetXml($calculation),
            ];
        }

        $tempPath = tempnam(sys_get_temp_dir(), 'spk_moora_xlsx_');
        if ($tempPath === false) {
            throw new RuntimeException('Gagal membuat file sementara untuk ekspor Excel.');
        }

        $zip = new ZipArchive;
        $opened = $zip->open($tempPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        if ($opened !== true) {
            @unlink($tempPath);
            throw new RuntimeException('Gagal membuka arsip XLSX.');
        }

        $zip->addFromString('[Content_Types].xml', $this->buildContentTypesXml(count($sheets)));
        $zip->addFromString('_rels/.rels', $this->buildRootRelsXml());
        $zip->addFromString('xl/workbook.xml', $this->buildWorkbookXml($sheets));
        $zip->addFromString('xl/_rels/workbook.xml.rels', $this->buildWorkbookRelsXml(count($sheets)));
        $zip->addFromString('xl/styles.xml', $this->buildStylesXml());
        $zip->addFromString('xl/sharedStrings.xml', $this->buildSharedStringsXml());

        foreach ($sheets as $index => $sheet) {
            $zip->addFromString('xl/worksheets/sheet'.($index + 1).'.xml', $sheet['xml']);
        }

        $zip->close();

        $binary = file_get_contents($tempPath);
        @unlink($tempPath);

        if ($binary === false) {
            throw new RuntimeException('Gagal membaca hasil ekspor Excel.');
        }

        return $binary;
    }

    private function buildRankingSheetXml(MooraCalculation $calculation): string
    {
        $rows = [];
        $rows[] = [$this->textCell('LAPORAN PRIORITAS PENGADAAN SPAREPART (METODE MOORA)', 1)];
        $rows[] = [$this->textCell('Sistem Pendukung Keputusan Berbasis Data SAP', 2)];
        $rows[] = [];
        $rows[] = [
            $this->textCell('Tanggal Hitung', 3),
            $this->textCell($calculation->calculated_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i').' WIB', 5),
            $this->textCell('Dihitung Oleh', 3),
            $this->textCell($calculation->calculated_by_label, 5),
            $this->textCell('Jumlah Sparepart', 3),
            $this->intCell($calculation->spareparts_count, 6),
        ];
        $rows[] = [];
        $rows[] = [$this->textCell('URUTAN PRIORITAS PENGADAAN (Yi = Sigma Benefit - Sigma Cost)', 3)];

        $headers = [
            'Peringkat',
            'Alt.',
            'No. Material',
            'Deskripsi Sparepart',
            'Stok',
            'ROP',
            'Selisih ROP',
            'Lead Time (Hari)',
            'Pemakaian / Thn',
            'Harga Satuan (Rp)',
            'Kritikalitas',
            'Sigma Benefit',
            'Sigma Cost',
            'Skor Yi',
            'Prioritas',
        ];
        $rows[] = array_map(fn (string $header): array => $this->textCell($header, 4), $headers);

        foreach ($calculation->rankedItems as $item) {
            /** @var MooraCalculationItem $item */
            $priorityStyle = match ($item->priority) {
                PriorityLevel::Tinggi => 10,
                PriorityLevel::Sedang => 11,
                PriorityLevel::Rendah => 12,
            };

            $rows[] = [
                $this->intCell($item->rank, 9),
                $this->textCell($item->alt_code, 9),
                $this->textCell($item->material_number, 5),
                $this->textCell($item->description, 5),
                $this->intCell($item->current_stock, 6),
                $this->intCell($item->rop, 6),
                $this->intCell($item->rop_gap, 6),
                $this->intCell($item->lead_time_days, 6),
                $this->intCell($item->annual_usage, 6),
                $this->intCell($item->unit_price, 7),
                $this->intCell($item->criticality, 6),
                $this->floatCell($item->benefit_sum, 8),
                $this->floatCell($item->cost_sum, 8),
                $this->floatCell($item->yi_score, 8),
                $this->textCell($item->priority->value, $priorityStyle),
            ];
        }

        $colWidths = [11, 8, 16, 28, 9, 9, 12, 16, 16, 18, 12, 14, 14, 13, 13];

        return $this->renderWorksheetXml($rows, $colWidths);
    }

    private function buildDetailsSheetXml(MooraCalculation $calculation): string
    {
        $criteria = $calculation->criteria_snapshot;
        $rows = [];

        $rows[] = [$this->textCell('RINCIAN LANGKAH PERHITUNGAN MOORA', 1)];
        $rows[] = [$this->textCell('Tanggal: '.$calculation->calculated_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i').' WIB | Dihitung oleh: '.$calculation->calculated_by_label, 2)];
        $rows[] = [];

        $rows[] = [$this->textCell('KETERANGAN KRITERIA (C1-C5) DAN BOBOT YANG DIPAKAI', 3)];
        $rows[] = [
            $this->textCell('Kode', 4),
            $this->textCell('Nama Kriteria', 4),
            $this->textCell('Keterangan', 4),
            $this->textCell('Jenis', 4),
            $this->textCell('Sumber Data', 4),
            $this->textCell('Bobot (%)', 4),
        ];

        foreach ($criteria as $criterion) {
            $rows[] = [
                $this->textCell((string) $criterion['code'], 9),
                $this->textCell((string) $criterion['name'], 5),
                $this->textCell((string) ($criterion['description'] ?? '-'), 5),
                $this->textCell(ucfirst((string) $criterion['type']), 5),
                $this->textCell((string) $criterion['data_source'], 5),
                $this->floatCell((float) $criterion['weight'], 6),
            ];
        }

        $rows[] = [];
        $rows[] = [$this->textCell('1. MATRIKS KEPUTUSAN (x)', 3)];
        $headerRow = [$this->textCell('Alt.', 4), $this->textCell('Sparepart', 4)];
        foreach ($criteria as $criterion) {
            $label = $criterion['code'].($criterion['field_key'] === 'unit_price' ? ' (Rp)' : '');
            $headerRow[] = $this->textCell($label, 4);
        }
        $rows[] = $headerRow;

        foreach ($calculation->items as $item) {
            /** @var MooraCalculationItem $item */
            $row = [$this->textCell($item->alt_code, 9), $this->textCell($item->description, 5)];
            foreach ($criteria as $criterion) {
                $code = $criterion['code'];
                $style = $criterion['field_key'] === 'unit_price' ? 7 : 6;
                $row[] = $this->floatCell((float) ($item->raw_values[$code] ?? 0), $style);
            }
            $rows[] = $row;
        }

        $rows[] = [];
        $rows[] = [$this->textCell('2. PEMBAGI NORMALISASI (Akar Jumlah Kuadrat Kolom)', 3)];
        $rows[] = $headerRow;

        $sqRow = [$this->textCell('Sigma x^2', 9), $this->textCell('Jumlah kuadrat kolom', 5)];
        $denomRow = [$this->textCell('Akar Sigma x^2', 9), $this->textCell('Pembagi normalisasi', 5)];
        foreach ($criteria as $criterion) {
            $code = $criterion['code'];
            $sqRow[] = $this->floatCell((float) ($calculation->sum_squares[$code] ?? 0), 6);
            $denomRow[] = $this->floatCell((float) ($calculation->denominators[$code] ?? 0), 8);
        }
        $rows[] = $sqRow;
        $rows[] = $denomRow;

        $rows[] = [];
        $rows[] = [$this->textCell('3. MATRIKS TERNORMALISASI (x* = x / Akar Sigma x^2)', 3)];
        $normHeader = [$this->textCell('Alt.', 4), $this->textCell('Sparepart', 4)];
        foreach ($criteria as $criterion) {
            $normHeader[] = $this->textCell((string) $criterion['code'], 4);
        }
        $rows[] = $normHeader;

        foreach ($calculation->items as $item) {
            /** @var MooraCalculationItem $item */
            $row = [$this->textCell($item->alt_code, 9), $this->textCell($item->description, 5)];
            foreach ($criteria as $criterion) {
                $code = $criterion['code'];
                $row[] = $this->floatCell((float) ($item->normalized_values[$code] ?? 0), 8);
            }
            $rows[] = $row;
        }

        $rows[] = [];
        $rows[] = [$this->textCell('4. MATRIKS TERNORMALISASI TERBOBOT (w x x*)', 3)];
        $weightedHeader = [$this->textCell('Alt.', 4), $this->textCell('Sparepart', 4)];
        foreach ($criteria as $criterion) {
            $w = rtrim(rtrim(number_format((float) $criterion['weight'], 2, '.', ''), '0'), '.');
            $weightedHeader[] = $this->textCell("{$criterion['code']} (x{$w}%)", 4);
        }
        $rows[] = $weightedHeader;

        foreach ($calculation->items as $item) {
            /** @var MooraCalculationItem $item */
            $row = [$this->textCell($item->alt_code, 9), $this->textCell($item->description, 5)];
            foreach ($criteria as $criterion) {
                $code = $criterion['code'];
                $row[] = $this->floatCell((float) ($item->weighted_values[$code] ?? 0), 8);
            }
            $rows[] = $row;
        }

        $rows[] = [];
        $rows[] = [$this->textCell('5. NILAI OPTIMASI (Yi) DAN PERINGKAT', 3)];
        $rows[] = [
            $this->textCell('Alt.', 4),
            $this->textCell('Sparepart', 4),
            $this->textCell('Sigma Benefit', 4),
            $this->textCell('Sigma Cost', 4),
            $this->textCell('Nilai Yi', 4),
            $this->textCell('Peringkat', 4),
            $this->textCell('Prioritas', 4),
        ];

        foreach ($calculation->rankedItems as $item) {
            /** @var MooraCalculationItem $item */
            $priorityStyle = match ($item->priority) {
                PriorityLevel::Tinggi => 10,
                PriorityLevel::Sedang => 11,
                PriorityLevel::Rendah => 12,
            };

            $rows[] = [
                $this->textCell($item->alt_code, 9),
                $this->textCell($item->description, 5),
                $this->floatCell($item->benefit_sum, 8),
                $this->floatCell($item->cost_sum, 8),
                $this->floatCell($item->yi_score, 8),
                $this->intCell($item->rank, 9),
                $this->textCell($item->priority->value, $priorityStyle),
            ];
        }

        $colWidths = [16, 30, 16, 16, 16, 16, 20];

        return $this->renderWorksheetXml($rows, $colWidths);
    }

    /**
     * @param  array<int, array<int, array{type: string, value: string|int|float, style: int}>>  $rows
     * @param  array<int, int>  $colWidths
     */
    private function renderWorksheetXml(array $rows, array $colWidths): string
    {
        $colsXml = '<cols>';
        foreach ($colWidths as $index => $width) {
            $colNum = $index + 1;
            $colsXml .= '<col min="'.$colNum.'" max="'.$colNum.'" width="'.$width.'" customWidth="1"/>';
        }
        $colsXml .= '</cols>';

        $sheetDataXml = '<sheetData>';
        foreach ($rows as $rowIndex => $cells) {
            $r = $rowIndex + 1;
            if ($cells === []) {
                $sheetDataXml .= '<row r="'.$r.'"/>';

                continue;
            }

            $sheetDataXml .= '<row r="'.$r.'">';
            foreach ($cells as $colIndex => $cell) {
                $colLetter = $this->columnLetter($colIndex + 1);
                $ref = $colLetter.$r;
                $style = $cell['style'];

                if ($cell['type'] === 's') {
                    $sharedIdx = $this->internSharedString((string) $cell['value']);
                    $sheetDataXml .= '<c r="'.$ref.'" t="s" s="'.$style.'"><v>'.$sharedIdx.'</v></c>';
                } else {
                    $sheetDataXml .= '<c r="'.$ref.'" s="'.$style.'"><v>'.$cell['value'].'</v></c>';
                }
            }
            $sheetDataXml .= '</row>';
        }
        $sheetDataXml .= '</sheetData>';

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .$colsXml
            .$sheetDataXml
            .'</worksheet>';
    }

    /**
     * @return array{type: string, value: string, style: int}
     */
    private function textCell(string $value, int $style): array
    {
        return ['type' => 's', 'value' => $value, 'style' => $style];
    }

    /**
     * @return array{type: string, value: int, style: int}
     */
    private function intCell(int $value, int $style): array
    {
        return ['type' => 'n', 'value' => $value, 'style' => $style];
    }

    /**
     * @return array{type: string, value: float, style: int}
     */
    private function floatCell(float $value, int $style): array
    {
        return ['type' => 'n', 'value' => $value, 'style' => $style];
    }

    private function internSharedString(string $value): int
    {
        if (isset($this->sharedStringMap[$value])) {
            return $this->sharedStringMap[$value];
        }

        $idx = count($this->sharedStrings);
        $this->sharedStrings[] = $value;
        $this->sharedStringMap[$value] = $idx;

        return $idx;
    }

    private function columnLetter(int $index): string
    {
        $letter = '';
        while ($index > 0) {
            $mod = ($index - 1) % 26;
            $letter = chr(65 + $mod).$letter;
            $index = intdiv($index - 1, 26);
        }

        return $letter;
    }

    private function escapeXml(string $value): string
    {
        return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    private function buildContentTypesXml(int $sheetCount): string
    {
        $overrides = '';
        for ($i = 1; $i <= $sheetCount; $i++) {
            $overrides .= '<Override PartName="/xl/worksheets/sheet'.$i.'.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            .'<Default Extension="xml" ContentType="application/xml"/>'
            .'<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            .'<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            .'<Override PartName="/xl/sharedStrings.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sharedStrings+xml"/>'
            .$overrides
            .'</Types>';
    }

    private function buildRootRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            .'</Relationships>';
    }

    /**
     * @param  array<int, array{name: string, xml: string}>  $sheets
     */
    private function buildWorkbookXml(array $sheets): string
    {
        $sheetsXml = '';
        foreach ($sheets as $index => $sheet) {
            $id = $index + 1;
            $sheetsXml .= '<sheet name="'.$this->escapeXml($sheet['name']).'" sheetId="'.$id.'" r:id="rId'.$id.'"/>';
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            .'<sheets>'.$sheetsXml.'</sheets>'
            .'</workbook>';
    }

    private function buildWorkbookRelsXml(int $sheetCount): string
    {
        $rels = '';
        for ($i = 1; $i <= $sheetCount; $i++) {
            $rels .= '<Relationship Id="rId'.$i.'" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet'.$i.'.xml"/>';
        }
        $stylesId = $sheetCount + 1;
        $stringsId = $sheetCount + 2;

        $rels .= '<Relationship Id="rId'.$stylesId.'" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>';
        $rels .= '<Relationship Id="rId'.$stringsId.'" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/sharedStrings" Target="sharedStrings.xml"/>';

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .$rels
            .'</Relationships>';
    }

    private function buildSharedStringsXml(): string
    {
        $count = count($this->sharedStrings);
        $items = '';
        foreach ($this->sharedStrings as $str) {
            $items .= '<si><t xml:space="preserve">'.$this->escapeXml($str).'</t></si>';
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<sst xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" count="'.$count.'" uniqueCount="'.$count.'">'
            .$items
            .'</sst>';
    }

    private function buildStylesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<numFmts count="3">'
            .'<numFmt numFmtId="164" formatCode="#,##0"/>'
            .'<numFmt numFmtId="165" formatCode="&quot;Rp &quot;#,##0"/>'
            .'<numFmt numFmtId="166" formatCode="0.0000"/>'
            .'</numFmts>'
            .'<fonts count="7">'
            .'<font><sz val="10"/><color rgb="FF2D1E17"/><name val="Calibri"/></font>'
            .'<font><b/><sz val="14"/><color rgb="FF3B281E"/><name val="Calibri"/></font>'
            .'<font><i/><sz val="10"/><color rgb="FF7A6356"/><name val="Calibri"/></font>'
            .'<font><b/><sz val="10"/><color rgb="FF3B281E"/><name val="Calibri"/></font>'
            .'<font><b/><sz val="10"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            .'<font><b/><sz val="10"/><color rgb="FFDB5A42"/><name val="Calibri"/></font>'
            .'<font><b/><sz val="10"/><color rgb="FFB47412"/><name val="Calibri"/></font>'
            .'</fonts>'
            .'<fills count="7">'
            .'<fill><patternFill patternType="none"/></fill>'
            .'<fill><patternFill patternType="gray125"/></fill>'
            .'<fill><patternFill patternType="solid"><fgColor rgb="FFFAF6F2"/></patternFill></fill>'
            .'<fill><patternFill patternType="solid"><fgColor rgb="FF3B281E"/></patternFill></fill>'
            .'<fill><patternFill patternType="solid"><fgColor rgb="FFFCECE8"/></patternFill></fill>'
            .'<fill><patternFill patternType="solid"><fgColor rgb="FFFFF5E4"/></patternFill></fill>'
            .'<fill><patternFill patternType="solid"><fgColor rgb="FFF1F5F9"/></patternFill></fill>'
            .'</fills>'
            .'<borders count="2">'
            .'<border><left/><right/><top/><bottom/><diagonal/></border>'
            .'<border>'
            .'<left style="thin"><color rgb="FFEADFD5"/></left>'
            .'<right style="thin"><color rgb="FFEADFD5"/></right>'
            .'<top style="thin"><color rgb="FFEADFD5"/></top>'
            .'<bottom style="thin"><color rgb="FFEADFD5"/></bottom>'
            .'<diagonal/>'
            .'</border>'
            .'</borders>'
            .'<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            .'<cellXfs count="13">'
            .'<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            .'<xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1"/>'
            .'<xf numFmtId="0" fontId="2" fillId="0" borderId="0" xfId="0" applyFont="1"/>'
            .'<xf numFmtId="0" fontId="3" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1"/>'
            .'<xf numFmtId="0" fontId="4" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            .'<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1"/>'
            .'<xf numFmtId="164" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right"/></xf>'
            .'<xf numFmtId="165" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right"/></xf>'
            .'<xf numFmtId="166" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right"/></xf>'
            .'<xf numFmtId="0" fontId="3" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center"/></xf>'
            .'<xf numFmtId="0" fontId="5" fillId="4" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center"/></xf>'
            .'<xf numFmtId="0" fontId="6" fillId="5" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center"/></xf>'
            .'<xf numFmtId="0" fontId="3" fillId="6" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center"/></xf>'
            .'</cellXfs>'
            .'</styleSheet>';
    }
}
