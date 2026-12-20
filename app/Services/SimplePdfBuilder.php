<?php

namespace App\Services;

/**
 * Pure-PHP lightweight PDF 1.4 generator supporting multi-page landscape documents,
 * filled rects, borders, styled tables, headers, and footers without external dependencies.
 */
class SimplePdfBuilder
{
    private float $pageWidth;

    private float $pageHeight;

    private float $marginLeft = 32.0;

    private float $marginRight = 32.0;

    private float $marginTop = 32.0;

    private float $marginBottom = 38.0;

    private float $cursorY = 0.0;

    /** @var array<int, string> */
    private array $pages = [];

    private int $currentPage = -1;

    private string $footerLeft = '';

    public function __construct(float $pageWidth = 841.89, float $pageHeight = 595.28)
    {
        $this->pageWidth = $pageWidth;
        $this->pageHeight = $pageHeight;
        $this->addPage();
    }

    public function setFooterLeft(string $text): void
    {
        $this->footerLeft = $text;
    }

    public function contentWidth(): float
    {
        return $this->pageWidth - $this->marginLeft - $this->marginRight;
    }

    public function marginLeft(): float
    {
        return $this->marginLeft;
    }

    public function cursorY(): float
    {
        return $this->cursorY;
    }

    public function advanceY(float $delta): void
    {
        $this->cursorY += $delta;
    }

    public function addPage(): void
    {
        $this->pages[] = '';
        $this->currentPage = count($this->pages) - 1;
        $this->cursorY = $this->marginTop;
    }

    public function ensureSpace(float $requiredHeight): bool
    {
        if ($this->cursorY + $requiredHeight > ($this->pageHeight - $this->marginBottom)) {
            $this->addPage();

            return true;
        }

        return false;
    }

    /**
     * @param  array{0: float, 1: float, 2: float}  $rgb
     */
    public function drawRect(
        float $x,
        float $topY,
        float $width,
        float $height,
        ?array $fillRgb = null,
        ?array $strokeRgb = null,
        float $lineWidth = 0.5,
    ): void {
        $pdfY = $this->pageHeight - $topY - $height;
        $cmd = "q\n";

        if ($fillRgb !== null) {
            $cmd .= sprintf("%.3F %.3F %.3F rg\n", $fillRgb[0], $fillRgb[1], $fillRgb[2]);
        }

        if ($strokeRgb !== null) {
            $cmd .= sprintf("%.2F w %.3F %.3F %.3F RG\n", $lineWidth, $strokeRgb[0], $strokeRgb[1], $strokeRgb[2]);
        }

        $op = match (true) {
            $fillRgb !== null && $strokeRgb !== null => 'B',
            $fillRgb !== null => 'f',
            default => 'S',
        };

        $cmd .= sprintf("%.2F %.2F %.2F %.2F re %s\nQ\n", $x, $pdfY, $width, $height, $op);
        $this->append($cmd);
    }

    /**
     * @param  array{0: float, 1: float, 2: float}  $rgb
     */
    public function drawText(
        float $x,
        float $topY,
        string $text,
        float $fontSize = 9.0,
        string $font = 'F1',
        array $rgb = [0.176, 0.118, 0.090],
        ?float $maxWidth = null,
        string $align = 'left',
    ): void {
        $clean = $this->sanitize($text);
        if ($maxWidth !== null) {
            $clean = $this->truncateToWidth($clean, $fontSize, $maxWidth, $font === 'F2');
        }

        $drawX = $x;
        if ($maxWidth !== null && $align !== 'left') {
            $textWidth = $this->estimateWidth($clean, $fontSize, $font === 'F2');
            if ($align === 'right') {
                $drawX = $x + max(0.0, $maxWidth - $textWidth);
            } elseif ($align === 'center') {
                $drawX = $x + max(0.0, ($maxWidth - $textWidth) / 2.0);
            }
        }

        $pdfY = $this->pageHeight - $topY - ($fontSize * 0.82);
        $escaped = $this->escapePdfString($clean);

        $cmd = sprintf(
            "BT /%s %.2F Tf %.3F %.3F %.3F rg 1 0 0 1 %.2F %.2F Tm (%s) Tj ET\n",
            $font,
            $fontSize,
            $rgb[0],
            $rgb[1],
            $rgb[2],
            $drawX,
            $pdfY,
            $escaped,
        );

        $this->append($cmd);
    }

    /**
     * Draw a section title banner.
     */
    public function drawSectionHeading(string $title, ?string $subtitle = null): void
    {
        $height = $subtitle !== null ? 30.0 : 20.0;
        $this->ensureSpace($height + 40.0);

        $x = $this->marginLeft;
        $w = $this->contentWidth();
        $y = $this->cursorY;

        $this->drawRect($x, $y, 4.0, $height, [0.859, 0.353, 0.259]);
        $this->drawRect($x + 4.0, $y, $w - 4.0, $height, [0.980, 0.965, 0.949], [0.918, 0.875, 0.835], 0.5);
        $this->drawText($x + 12.0, $y + 5.0, $title, 10.0, 'F2', [0.231, 0.157, 0.118], $w - 20.0);

        if ($subtitle !== null) {
            $this->drawText($x + 12.0, $y + 17.5, $subtitle, 7.8, 'F1', [0.478, 0.388, 0.337], $w - 20.0);
        }

        $this->cursorY += $height + 6.0;
    }

    /**
     * Draw a styled table with automatic page break and repeating header row.
     *
     * @param  array<int, array{label: string, width: float, align?: string}>  $columns
     * @param  array<int, array<int, string|array{text: string, bold?: bool, fill?: array{0: float, 1: float, 2: float}, color?: array{0: float, 1: float, 2: float}}>>  $rows
     */
    public function drawTable(array $columns, array $rows, float $fontSize = 8.0, float $rowHeight = 18.0): void
    {
        $headerHeight = 21.0;
        $this->ensureSpace($headerHeight + $rowHeight);
        $this->drawTableHeader($columns, $headerHeight, $fontSize);

        foreach ($rows as $rowIndex => $cells) {
            if ($this->ensureSpace($rowHeight)) {
                $this->drawTableHeader($columns, $headerHeight, $fontSize);
            }

            $x = $this->marginLeft;
            $y = $this->cursorY;
            $defaultFill = $rowIndex % 2 === 1 ? [0.992, 0.984, 0.976] : [1.0, 1.0, 1.0];

            foreach ($columns as $colIndex => $col) {
                $width = $col['width'];
                $align = $col['align'] ?? 'left';
                $rawCell = $cells[$colIndex] ?? '';

                $text = is_array($rawCell) ? (string) $rawCell['text'] : (string) $rawCell;
                $bold = is_array($rawCell) && ($rawCell['bold'] ?? false);
                $fill = is_array($rawCell) && isset($rawCell['fill']) ? $rawCell['fill'] : $defaultFill;
                $color = is_array($rawCell) && isset($rawCell['color']) ? $rawCell['color'] : [0.176, 0.118, 0.090];

                $this->drawRect($x, $y, $width, $rowHeight, $fill, [0.918, 0.875, 0.835], 0.45);
                $this->drawText(
                    $x + 5.0,
                    $y + (($rowHeight - $fontSize) / 2.0),
                    $text,
                    $fontSize,
                    $bold ? 'F2' : 'F1',
                    $color,
                    $width - 10.0,
                    $align,
                );

                $x += $width;
            }

            $this->cursorY += $rowHeight;
        }

        $this->cursorY += 10.0;
    }

    /**
     * @param  array<int, array{label: string, width: float, align?: string}>  $columns
     */
    private function drawTableHeader(array $columns, float $height, float $fontSize): void
    {
        $x = $this->marginLeft;
        $y = $this->cursorY;

        foreach ($columns as $col) {
            $width = $col['width'];
            $align = $col['align'] ?? 'left';

            $this->drawRect($x, $y, $width, $height, [0.231, 0.157, 0.118], [0.231, 0.157, 0.118], 0.45);
            $this->drawText(
                $x + 5.0,
                $y + (($height - $fontSize) / 2.0),
                $col['label'],
                $fontSize,
                'F2',
                [1.0, 1.0, 1.0],
                $width - 10.0,
                $align,
            );

            $x += $width;
        }

        $this->cursorY += $height;
    }

    /**
     * Finalize all pages, attach footers, and assemble a valid PDF 1.4 binary string.
     */
    public function output(): string
    {
        $totalPages = count($this->pages);
        $footerY = $this->pageHeight - 24.0;

        for ($i = 0; $i < $totalPages; $i++) {
            $this->currentPage = $i;
            $this->drawRect($this->marginLeft, $footerY - 4.0, $this->contentWidth(), 0.5, [0.918, 0.875, 0.835]);
            if ($this->footerLeft !== '') {
                $this->drawText($this->marginLeft, $footerY, $this->footerLeft, 7.5, 'F1', [0.478, 0.388, 0.337], 500.0);
            }
            $this->drawText(
                $this->marginLeft,
                $footerY,
                'Halaman '.($i + 1).' dari '.$totalPages,
                7.5,
                'F1',
                [0.478, 0.388, 0.337],
                $this->contentWidth(),
                'right',
            );
        }

        $objects = [];

        // 1: Catalog, 2: Pages, 3: F1 Helvetica, 4: F2 Helvetica-Bold, 5: F3 Helvetica-Oblique
        $objects[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $objects[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>';
        $objects[4] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>';
        $objects[5] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Oblique /Encoding /WinAnsiEncoding >>';

        $pageObjectIds = [];
        $nextId = 6;
        foreach ($this->pages as $contentStream) {
            $pageId = $nextId++;
            $contentId = $nextId++;
            $pageObjectIds[] = $pageId;

            $objects[$pageId] = sprintf(
                '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 %.2F %.2F] /Resources << /Font << /F1 3 0 R /F2 4 0 R /F3 5 0 R >> >> /Contents %d 0 R >>',
                $this->pageWidth,
                $this->pageHeight,
                $contentId,
            );

            $objects[$contentId] = '<< /Length '.strlen($contentStream)." >>\nstream\n".$contentStream.'endstream';
        }

        $kids = implode(' ', array_map(fn (int $id): string => $id.' 0 R', $pageObjectIds));
        $objects[2] = '<< /Type /Pages /Kids ['.$kids.'] /Count '.count($pageObjectIds).' >>';

        ksort($objects);

        $pdf = "%PDF-1.4\n";
        $offsets = [0 => 0];
        foreach ($objects as $id => $body) {
            $offsets[$id] = strlen($pdf);
            $pdf .= $id." 0 obj\n".$body."\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $maxId = max(array_keys($objects));
        $pdf .= "xref\n0 ".($maxId + 1)."\n";
        $pdf .= "0000000000 65535 f \n";

        for ($id = 1; $id <= $maxId; $id++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$id] ?? 0);
        }

        $pdf .= "trailer\n<< /Size ".($maxId + 1)." /Root 1 0 R >>\n";
        $pdf .= "startxref\n".$xrefOffset."\n%%EOF\n";

        return $pdf;
    }

    private function append(string $cmd): void
    {
        $this->pages[$this->currentPage] .= $cmd;
    }

    private function sanitize(string $text): string
    {
        $replacements = [
            'Σ' => 'Sigma ',
            '√' => 'Akar ',
            '×' => 'x',
            '−' => '-',
            '–' => '-',
            '—' => '-',
            '·' => '|',
            '•' => '-',
            '²' => '^2',
            '✓' => 'OK',
            '“' => '"',
            '”' => '"',
            '‘' => "'",
            '’' => "'",
        ];

        $normalized = str_replace(array_keys($replacements), array_values($replacements), $text);
        $clean = preg_replace('/[^\x20-\x7E]/', '', $normalized);

        return trim($clean ?? '');
    }

    private function escapePdfString(string $text): string
    {
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $text);
    }

    private function estimateWidth(string $text, float $fontSize, bool $bold): float
    {
        $factor = $bold ? 0.56 : 0.52;

        return strlen($text) * $fontSize * $factor;
    }

    private function truncateToWidth(string $text, float $fontSize, float $maxWidth, bool $bold): string
    {
        if ($this->estimateWidth($text, $fontSize, $bold) <= $maxWidth) {
            return $text;
        }

        $ellipsis = '...';
        $len = strlen($text);
        while ($len > 1 && $this->estimateWidth(substr($text, 0, $len).$ellipsis, $fontSize, $bold) > $maxWidth) {
            $len--;
        }

        return substr($text, 0, max(1, $len)).$ellipsis;
    }
}
