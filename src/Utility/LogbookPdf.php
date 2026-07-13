<?php
declare(strict_types=1);

namespace App\Utility;

class LogbookPdf
{
    private const WIDTH = 595.0;
    private const HEIGHT = 842.0;
    private const MARGIN = 36.0;

    private array $pages = [];
    private string $content = '';
    private int $pageNo = 0;
    private array $images = [];

    public function render($intern, iterable $dailyLogs): string
    {
        $logs = is_array($dailyLogs) ? $dailyLogs : iterator_to_array($dailyLogs);
        $companyName = '-';
        foreach ($logs as $dailyLog) {
            if (!empty($dailyLog->company)) {
                $companyName = (string)$dailyLog->company->company_name;
                break;
            }
        }

        $this->addPage();
        $this->drawReportHeader($intern, $companyName, count($logs), $this->totalHours($logs));

        $y = 612.0;
        $this->drawTableHeader($y);
        $y -= 24.0;

        if (count($logs) === 0) {
            $this->text('No logbook entries recorded.', self::MARGIN, $y - 24, 11);
        }

        foreach ($logs as $dailyLog) {
            $row = $this->rowData($dailyLog);
            $height = $this->rowHeight($row);

            if ($y - $height < 42) {
                $this->addFooter();
                $this->addPage();
                $this->drawCompactHeader($intern);
                $y = 748.0;
                $this->drawTableHeader($y);
                $y -= 24.0;
            }

            $this->drawRow($row, $y, $height);
            $y -= $height;
        }

        $this->addFooter();

        return $this->build();
    }

    private function addPage(): void
    {
        if ($this->pageNo > 0) {
            $this->pages[] = $this->content;
        }
        $this->pageNo++;
        $this->content = '';
    }

    private function drawReportHeader($intern, string $companyName, int $entryCount, float $totalHours): void
    {
        $centerX = self::WIDTH / 2;
        $this->drawLogo($centerX - 21, 780, 42);
        $this->centerText('UNIVERSITI TEKNOLOGI MARA', 762, 12, 'B');
        $this->centerText('UiTM Intern Logbook System', 747, 9);
        $this->centerText('INTERNSHIP LOGBOOK REPORT', 728, 14, 'B');
        $this->line(self::MARGIN, 708, self::WIDTH - self::MARGIN, 708, 0.8);

        $leftX = self::MARGIN;
        $rightX = 318;
        $this->text('Intern Details', $leftX, 686, 10, 'B');
        $this->labelValue('Name', (string)($intern->name ?? '-'), $leftX, 670);
        $this->labelValue('Email', (string)($intern->email ?? '-'), $leftX, 656);
        $this->labelValue('Company', $companyName, $leftX, 642);

        $this->text('Report Summary', $rightX, 686, 10, 'B');
        $this->labelValue('Generated', date('d M Y, g:i A'), $rightX, 670);
        $this->labelValue('Total Entries', (string)$entryCount, $rightX, 656);
        $this->labelValue('Total Hours', number_format($totalHours, 1) . 'h', $rightX, 642);
    }

    private function drawCompactHeader($intern): void
    {
        $this->drawLogo(42, 780, 28);
        $this->text('UNIVERSITI TEKNOLOGI MARA', 82, 800, 10, 'B');
        $this->text('Internship Logbook Report - ' . (string)($intern->name ?? 'Intern'), 82, 786, 8.5);
        $this->line(self::MARGIN, 772, self::WIDTH - self::MARGIN, 772, 0.6);
    }

    private function drawLogo(float $x, float $y, float $size): void
    {
        $webroot = defined('WWW_ROOT') ? WWW_ROOT : dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'webroot' . DIRECTORY_SEPARATOR;
        $jpegLogoPath = $webroot . 'img' . DIRECTORY_SEPARATOR . 'uitm-logo-flat.jpg';
        if (is_file($jpegLogoPath) && $this->drawJpegImage($jpegLogoPath, $x, $y, $size, $size)) {
            return;
        }

        $pngLogoPath = $webroot . 'img' . DIRECTORY_SEPARATOR . 'uitm-logo.png';
        if (is_file($pngLogoPath) && $this->drawPngImage($pngLogoPath, $x, $y, $size, $size)) {
            return;
        }

        $this->drawFallbackLogo($x, $y, $size);
    }

    private function drawFallbackLogo(float $x, float $y, float $size): void
    {
        $this->fillColor(60, 23, 99);
        $this->rect($x, $y, $size, $size, true);
        $this->fillColor(241, 181, 28);
        $this->polygon([
            [$x + $size * 0.18, $y + $size * 0.76],
            [$x + $size * 0.50, $y + $size * 0.92],
            [$x + $size * 0.82, $y + $size * 0.76],
            [$x + $size * 0.50, $y + $size * 0.64],
        ]);
        for ($i = 0; $i < 3; $i++) {
            $yy = $y + $size * (0.55 - ($i * 0.12));
            $this->polygon([
                [$x + $size * 0.22, $yy + $size * 0.07],
                [$x + $size * 0.50, $yy - $size * 0.04],
                [$x + $size * 0.78, $yy + $size * 0.07],
                [$x + $size * 0.50, $yy - $size * 0.12],
            ]);
        }
        $this->fillColor(255, 255, 255);
        $this->text('UiTM', $x + $size * 0.19, $y + $size * 0.12, max(7, $size * 0.19), 'B');
        $this->fillColor(0, 0, 0);
    }

    private function drawPngImage(string $path, float $x, float $y, float $boxWidth, float $boxHeight): bool
    {
        $name = $this->registerPngImage($path);
        if ($name === null) {
            return false;
        }

        $image = $this->images[$name];
        $scale = min($boxWidth / $image['width'], $boxHeight / $image['height']);
        $width = $image['width'] * $scale;
        $height = $image['height'] * $scale;
        $drawX = $x + (($boxWidth - $width) / 2);
        $drawY = $y + (($boxHeight - $height) / 2);

        $this->content .= sprintf("q %.2F 0 0 %.2F %.2F %.2F cm /%s Do Q\n", $width, $height, $drawX, $drawY, $name);

        return true;
    }

    private function drawJpegImage(string $path, float $x, float $y, float $boxWidth, float $boxHeight): bool
    {
        $name = $this->registerJpegImage($path);
        if ($name === null) {
            return false;
        }

        $image = $this->images[$name];
        $scale = min($boxWidth / $image['width'], $boxHeight / $image['height']);
        $width = $image['width'] * $scale;
        $height = $image['height'] * $scale;
        $drawX = $x + (($boxWidth - $width) / 2);
        $drawY = $y + (($boxHeight - $height) / 2);

        $this->content .= sprintf("q %.2F 0 0 %.2F %.2F %.2F cm /%s Do Q\n", $width, $height, $drawX, $drawY, $name);

        return true;
    }

    private function registerJpegImage(string $path): ?string
    {
        $key = md5($path);
        foreach ($this->images as $name => $image) {
            if ($image['key'] === $key) {
                return $name;
            }
        }

        $info = getimagesize($path);
        $data = file_get_contents($path);
        if ($info === false || $data === false || ($info[2] ?? null) !== IMAGETYPE_JPEG) {
            return null;
        }

        $name = 'Im' . (count($this->images) + 1);
        $this->images[$name] = [
            'key' => $key,
            'format' => 'jpeg',
            'width' => (int)$info[0],
            'height' => (int)$info[1],
            'data' => $data,
        ];

        return $name;
    }

    private function registerPngImage(string $path): ?string
    {
        $key = md5($path);
        foreach ($this->images as $name => $image) {
            if ($image['key'] === $key) {
                return $name;
            }
        }

        $imageData = $this->readPngImage($path);
        if ($imageData === null) {
            return null;
        }

        $name = 'Im' . (count($this->images) + 1);
        $imageData['key'] = $key;
        $this->images[$name] = $imageData;

        return $name;
    }

    private function readPngImage(string $path): ?array
    {
        $data = file_get_contents($path);
        if ($data === false || substr($data, 0, 8) !== "\x89PNG\r\n\x1a\n") {
            return null;
        }

        $offset = 8;
        $width = 0;
        $height = 0;
        $bitDepth = 0;
        $colorType = 0;
        $idat = '';

        while ($offset + 8 <= strlen($data)) {
            $length = unpack('N', substr($data, $offset, 4))[1];
            $type = substr($data, $offset + 4, 4);
            $chunk = substr($data, $offset + 8, $length);
            $offset += 12 + $length;

            if ($type === 'IHDR') {
                $header = unpack('Nwidth/Nheight/CbitDepth/CcolorType/Ccompression/Cfilter/Cinterlace', $chunk);
                $width = (int)$header['width'];
                $height = (int)$header['height'];
                $bitDepth = (int)$header['bitDepth'];
                $colorType = (int)$header['colorType'];
                if ($header['compression'] !== 0 || $header['filter'] !== 0 || $header['interlace'] !== 0) {
                    return null;
                }
            } elseif ($type === 'IDAT') {
                $idat .= $chunk;
            } elseif ($type === 'IEND') {
                break;
            }
        }

        if ($width <= 0 || $height <= 0 || $bitDepth !== 8 || !in_array($colorType, [2, 6], true) || $idat === '') {
            return null;
        }

        $raw = gzuncompress($idat);
        if ($raw === false) {
            return null;
        }

        $bytesPerPixel = $colorType === 6 ? 4 : 3;
        $scanlineLength = $width * $bytesPerPixel;
        $pos = 0;
        $previous = array_fill(0, $scanlineLength, 0);
        $rgb = '';
        $alpha = '';

        for ($row = 0; $row < $height; $row++) {
            $filter = ord($raw[$pos]);
            $pos++;
            $scanline = array_values(unpack('C*', substr($raw, $pos, $scanlineLength)));
            $pos += $scanlineLength;
            $recon = [];

            for ($i = 0; $i < $scanlineLength; $i++) {
                $left = $i >= $bytesPerPixel ? $recon[$i - $bytesPerPixel] : 0;
                $up = $previous[$i] ?? 0;
                $upLeft = $i >= $bytesPerPixel ? ($previous[$i - $bytesPerPixel] ?? 0) : 0;
                $value = $scanline[$i];

                switch ($filter) {
                    case 1:
                        $value += $left;
                        break;
                    case 2:
                        $value += $up;
                        break;
                    case 3:
                        $value += (int)floor(($left + $up) / 2);
                        break;
                    case 4:
                        $value += $this->paeth($left, $up, $upLeft);
                        break;
                    case 0:
                        break;
                    default:
                        return null;
                }
                $recon[$i] = $value & 0xff;
            }

            for ($i = 0; $i < $scanlineLength; $i += $bytesPerPixel) {
                $rgb .= chr($recon[$i]) . chr($recon[$i + 1]) . chr($recon[$i + 2]);
                if ($colorType === 6) {
                    $alpha .= chr($recon[$i + 3]);
                }
            }

            $previous = $recon;
        }

        return [
            'format' => 'png',
            'width' => $width,
            'height' => $height,
            'rgb' => gzcompress($rgb),
            'alpha' => $alpha !== '' ? gzcompress($alpha) : null,
        ];
    }

    private function paeth(int $a, int $b, int $c): int
    {
        $p = $a + $b - $c;
        $pa = abs($p - $a);
        $pb = abs($p - $b);
        $pc = abs($p - $c);
        if ($pa <= $pb && $pa <= $pc) {
            return $a;
        }
        if ($pb <= $pc) {
            return $b;
        }

        return $c;
    }

    private function drawTableHeader(float $y): void
    {
        $x = self::MARGIN;
        $widths = $this->columns();
        $headers = ['Date', 'Time', 'Task Details', 'Supervisor Approval/Note', 'Lecturer Approval/Note', 'Status'];
        $this->fillColor(241, 241, 241);
        $this->rect($x, $y - 20, array_sum($widths), 20, true);
        $this->strokeColor(0, 0, 0);
        $this->rect($x, $y - 20, array_sum($widths), 20);
        foreach ($headers as $i => $header) {
            if ($i > 0) {
                $this->line($x, $y - 20, $x, $y, 0.35);
            }
            $this->multiText($header, $x + 3, $y - 8, $widths[$i] - 6, 6.4, 7);
            $x += $widths[$i];
        }
        $this->fillColor(0, 0, 0);
    }

    private function drawRow(array $row, float $y, float $height): void
    {
        $x = self::MARGIN;
        $widths = $this->columns();
        $tableWidth = array_sum($widths);
        $this->rect($x, $y - $height, $tableWidth, $height);
        foreach ($row as $i => $text) {
            if ($i > 0) {
                $this->line($x, $y - $height, $x, $y, 0.25);
            }
            $this->multiText($text, $x + 3, $y - 10, $widths[$i] - 6, 6.6, 8);
            $x += $widths[$i];
        }
    }

    private function rowData($dailyLog): array
    {
        $task = (string)($dailyLog->task_description ?? '-');
        if (!empty($dailyLog->activity_details)) {
            $task .= "\n\nActivity: " . (string)$dailyLog->activity_details;
        }

        return [
            !empty($dailyLog->log_date) ? $dailyLog->log_date->format('d/m/Y') : '-',
            $this->timeRange($dailyLog),
            $task,
            $this->reviewText($dailyLog->supervisor_status ?? 'pending', $dailyLog->supervisor_comment ?? null),
            $this->reviewText($dailyLog->lecturer_status ?? 'pending', $dailyLog->lecturer_comment ?? null),
            $this->overallStatus($dailyLog),
        ];
    }

    private function rowHeight(array $row): float
    {
        $widths = $this->columns();
        $maxLines = 1;
        foreach ($row as $i => $text) {
            $maxLines = max($maxLines, $this->lineCount((string)$text, $widths[$i] - 6, 6.6));
        }

        return max(38, ($maxLines * 8) + 12);
    }

    private function lineCount(string $text, float $width, float $fontSize): int
    {
        $count = 0;
        foreach (explode("\n", $text) as $part) {
            $count += count($this->wrap($part, $width, $fontSize));
        }

        return max(1, $count);
    }

    private function columns(): array
    {
        return [45, 58, 178, 85, 85, 72];
    }

    private function reviewText(?string $status, ?string $note): string
    {
        $text = 'Approval: ' . $this->statusLabel($status ?: 'pending');
        if ($note !== null && trim($note) !== '') {
            $text .= "\nNote: " . trim($note);
        }

        return $text;
    }

    private function overallStatus($dailyLog): string
    {
        if (($dailyLog->supervisor_status ?? '') === 'needs_revision' || ($dailyLog->lecturer_status ?? '') === 'needs_revision') {
            return 'Needs Revision';
        }
        if (($dailyLog->supervisor_status ?? '') === 'approved' && ($dailyLog->lecturer_status ?? '') === 'approved') {
            return 'Approved';
        }

        return 'Pending Review';
    }

    private function statusLabel(string $status): string
    {
        switch ($status) {
            case 'approved':
                return 'Approved';
            case 'needs_revision':
                return 'Needs Revision';
            default:
                return 'Pending';
        }
    }

    private function timeRange($dailyLog): string
    {
        $start = $this->formatTime($dailyLog->start_time ?? null);
        $end = $this->formatTime($dailyLog->end_time ?? null);
        if ($start !== '-' && $end !== '-') {
            return $start . ' - ' . $end;
        }
        if ($start !== '-') {
            return $start;
        }
        if ($end !== '-') {
            return $end;
        }

        return '-';
    }

    private function formatTime($value): string
    {
        if (empty($value)) {
            return '-';
        }
        if (is_object($value) && method_exists($value, 'format')) {
            return $value->format('g:i A');
        }

        $parts = explode(':', (string)$value);
        if (count($parts) >= 2) {
            $hour = (int)$parts[0];
            $minute = (int)$parts[1];
            $period = $hour >= 12 ? 'PM' : 'AM';
            $hour = $hour % 12;
            $hour = $hour === 0 ? 12 : $hour;

            return sprintf('%d:%02d %s', $hour, $minute, $period);
        }

        return (string)$value;
    }

    private function totalHours(array $logs): float
    {
        return array_reduce($logs, function (float $carry, $dailyLog): float {
            return $carry + (float)($dailyLog->hours_worked ?? 0);
        }, 0.0);
    }

    private function labelValue(string $label, string $value, float $x, float $y): void
    {
        $this->text($label . ':', $x, $y, 8, 'B');
        $this->text($value, $x + 62, $y, 8);
    }

    private function addFooter(): void
    {
        $this->line(self::MARGIN, 28, self::WIDTH - self::MARGIN, 28, 0.35);
        $this->text('Generated by UiTM Intern Logbook System', self::MARGIN, 16, 8);
        $this->text('Page ' . $this->pageNo, self::WIDTH - self::MARGIN - 34, 16, 8);
    }

    private function multiText(string $text, float $x, float $y, float $width, float $fontSize, float $lineHeight): void
    {
        $lines = [];
        foreach (explode("\n", $text) as $part) {
            $wrapped = $this->wrap($part, $width, $fontSize);
            array_push($lines, ...$wrapped);
        }
        foreach ($lines as $line) {
            $this->text($line, $x, $y, $fontSize);
            $y -= $lineHeight;
        }
    }

    private function wrap(string $text, float $width, float $fontSize): array
    {
        $text = trim($text);
        if ($text === '') {
            return [''];
        }
        $limit = max(8, (int)floor($width / ($fontSize * 0.48)));
        $words = preg_split('/\s+/', $text) ?: [];
        $lines = [];
        $line = '';
        foreach ($words as $word) {
            $candidate = $line === '' ? $word : $line . ' ' . $word;
            if (strlen($candidate) > $limit && $line !== '') {
                $lines[] = $line;
                $line = $word;
            } else {
                $line = $candidate;
            }
        }
        if ($line !== '') {
            $lines[] = $line;
        }

        return $lines;
    }

    private function text(string $text, float $x, float $y, float $size = 10, string $style = ''): void
    {
        $font = $style === 'B' ? '/F2' : '/F1';
        $this->content .= sprintf("BT %s %.2F Tf %.2F %.2F Td (%s) Tj ET\n", $font, $size, $x, $y, $this->escape($text));
    }

    private function centerText(string $text, float $y, float $size = 10, string $style = ''): void
    {
        $estimatedWidth = strlen($text) * $size * 0.52;
        $this->text($text, (self::WIDTH - $estimatedWidth) / 2, $y, $size, $style);
    }

    private function line(float $x1, float $y1, float $x2, float $y2, float $width = 0.5): void
    {
        $this->content .= sprintf("%.2F w %.2F %.2F m %.2F %.2F l S\n", $width, $x1, $y1, $x2, $y2);
    }

    private function rect(float $x, float $y, float $w, float $h, bool $fill = false): void
    {
        $this->content .= sprintf("%.2F %.2F %.2F %.2F re %s\n", $x, $y, $w, $h, $fill ? 'f' : 'S');
    }

    private function polygon(array $points): void
    {
        if (count($points) < 3) {
            return;
        }
        $first = array_shift($points);
        $this->content .= sprintf("%.2F %.2F m ", $first[0], $first[1]);
        foreach ($points as $point) {
            $this->content .= sprintf("%.2F %.2F l ", $point[0], $point[1]);
        }
        $this->content .= "h f\n";
    }

    private function fillColor(int $r, int $g, int $b): void
    {
        $this->content .= sprintf("%.3F %.3F %.3F rg\n", $r / 255, $g / 255, $b / 255);
    }

    private function strokeColor(int $r, int $g, int $b): void
    {
        $this->content .= sprintf("%.3F %.3F %.3F RG\n", $r / 255, $g / 255, $b / 255);
    }

    private function escape(string $text): string
    {
        $text = str_replace(["\r", "\n", "\t"], [' ', ' ', ' '], $text);
        $text = preg_replace('/[^\x20-\x7E]/', '', $text) ?? $text;

        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $text);
    }

    private function build(): string
    {
        $this->pages[] = $this->content;
        $objects = [];
        $pageIds = [];
        $imageResourceEntries = [];

        $objects[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $objects[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>';
        $objects[4] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>';

        $nextId = 5;
        foreach ($this->images as $name => $image) {
            if (($image['format'] ?? '') === 'jpeg') {
                $imageId = $nextId++;
                $objects[$imageId] = sprintf(
                    "<< /Type /XObject /Subtype /Image /Width %d /Height %d /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length %d >>\nstream\n%s\nendstream",
                    $image['width'],
                    $image['height'],
                    strlen($image['data']),
                    $image['data']
                );
                $imageResourceEntries[] = '/' . $name . ' ' . $imageId . ' 0 R';
                continue;
            }

            $alphaId = null;
            if (!empty($image['alpha'])) {
                $alphaId = $nextId++;
                $objects[$alphaId] = sprintf(
                    "<< /Type /XObject /Subtype /Image /Width %d /Height %d /ColorSpace /DeviceGray /BitsPerComponent 8 /Filter /FlateDecode /Length %d >>\nstream\n%s\nendstream",
                    $image['width'],
                    $image['height'],
                    strlen($image['alpha']),
                    $image['alpha']
                );
            }

            $imageId = $nextId++;
            $objects[$imageId] = sprintf(
                "<< /Type /XObject /Subtype /Image /Width %d /Height %d /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /FlateDecode %s /Length %d >>\nstream\n%s\nendstream",
                $image['width'],
                $image['height'],
                $alphaId ? '/SMask ' . $alphaId . ' 0 R' : '',
                strlen($image['rgb']),
                $image['rgb']
            );
            $imageResourceEntries[] = '/' . $name . ' ' . $imageId . ' 0 R';
        }

        $xObjectResource = '';
        if (!empty($imageResourceEntries)) {
            $xObjectResource = ' /XObject << ' . implode(' ', $imageResourceEntries) . ' >>';
        }

        foreach ($this->pages as $pageContent) {
            $pageId = $nextId++;
            $contentId = $nextId++;
            $pageIds[] = $pageId;
            $objects[$pageId] = sprintf(
                '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 %.0F %.0F] /Resources << /Font << /F1 3 0 R /F2 4 0 R >>%s >> /Contents %d 0 R >>',
                self::WIDTH,
                self::HEIGHT,
                $xObjectResource,
                $contentId
            );
            $objects[$contentId] = "<< /Length " . strlen($pageContent) . " >>\nstream\n" . $pageContent . "endstream";
        }

        $objects[2] = '<< /Type /Pages /Kids [' . implode(' ', array_map(fn($id) => $id . ' 0 R', $pageIds)) . '] /Count ' . count($pageIds) . ' >>';
        ksort($objects);

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $id => $object) {
            $offsets[$id] = strlen($pdf);
            $pdf .= $id . " 0 obj\n" . $object . "\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $maxId = max(array_keys($objects));
        $pdf .= "xref\n0 " . ($maxId + 1) . "\n";
        $pdf .= "0000000000 65535 f \n";
        for ($i = 1; $i <= $maxId; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i] ?? 0);
        }
        $pdf .= "trailer\n<< /Size " . ($maxId + 1) . " /Root 1 0 R >>\nstartxref\n" . $xrefOffset . "\n%%EOF";

        return $pdf;
    }
}
