<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use ZipArchive;

class VisitRecapExporter
{
    /**
     * Siapkan baris data terformat rapi untuk semua format ekspor.
     */
    public function prepareRows(Collection $sessions): array
    {
        $rows = [];
        $no = 1;

        foreach ($sessions as $session) {
            $startTime = $session->checked_in_at
                ? Carbon::parse($session->checked_in_at)->timezone('Asia/Jakarta')
                : null;
            $endTime = $session->ended_at
                ? Carbon::parse($session->ended_at)->timezone('Asia/Jakarta')
                : null;

            $durationText = '-';
            if ($startTime && $endTime) {
                $mins = $startTime->diffInMinutes($endTime);
                $durationText = floor($mins / 60) > 0
                    ? floor($mins / 60) . 'j ' . ($mins % 60) . 'm'
                    : $mins . ' mnt';
            } elseif ($startTime && in_array($session->status, ['checked_in', 'in_progress'], true)) {
                $durationText = $startTime->diffInMinutes(now()->timezone('Asia/Jakarta')) . ' mnt (Aktif)';
            }

            $rawMembers = $session->group_members ?? $session->user?->group_members ?? [];
            $membersText = (is_array($rawMembers) && count($rawMembers) > 0)
                ? implode(', ', $rawMembers)
                : '-';

            $purposeName = $session->visitPurpose?->name
                ?? $session->user?->visitPurpose?->name
                ?? 'Wisata Umum';

            $routeName = $session->route?->name ?? 'Belum Pilih Rute';

            $statusLabel = match ($session->status) {
                'completed' => 'Selesai',
                'in_progress' => 'Menjelajah',
                'checked_in' => 'Check-In',
                default => ucfirst((string) $session->status),
            };

            $sosCount = $session->sosEvents ? $session->sosEvents->count() : 0;

            $rows[] = [
                'no' => $no++,
                'date' => $startTime ? $startTime->format('d/m/Y') : '-',
                'check_in' => $startTime ? $startTime->format('H:i') . ' WIB' : '-',
                'check_out' => $endTime ? $endTime->format('H:i') . ' WIB' : '-',
                'duration' => $durationText,
                'visitor' => $session->user?->name ?? 'Pengunjung',
                'party_size' => (int) ($session->party_size ?? 1),
                'members' => $membersText,
                'origin' => $session->user?->origin_city ?? '-',
                'organization' => $session->user?->organization ?? '-',
                'purpose' => $purposeName,
                'route' => $routeName,
                'distance_m' => (int) ($session->distance_m ?? 0),
                'status' => $statusLabel,
                'sos' => $sosCount > 0 ? "YA ({$sosCount})" : 'Tidak',
            ];
        }

        return $rows;
    }

    private function createTempArchivePath(string $prefix, string $ext): string
    {
        $dir = storage_path('app/exports');
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        return $dir . DIRECTORY_SEPARATOR . $prefix . uniqid('', true) . '.' . $ext;
    }

    /**
     * Ekspor ke Excel (.xlsx asli menggunakan OpenXML, fallback SpreadsheetML .xls jika ZipArchive tidak tersedia)
     */
    public function toXlsx(array $rows, array $meta): array
    {
        if (!class_exists(ZipArchive::class)) {
            return $this->toSpreadsheetMlFallback($rows, $meta);
        }

        $tmpFile = $this->createTempArchivePath('mg_xlsx_', 'xlsx');
        $zip = new ZipArchive();
        if ($zip->open($tmpFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            return $this->toSpreadsheetMlFallback($rows, $meta);
        }

        $headers = [
            'No', 'Tanggal', 'Masuk', 'Keluar', 'Durasi',
            'Nama Pengunjung', 'Jiwa', 'Anggota Regu', 'Kota Asal',
            'Instansi / Rombongan', 'Tujuan Kunjungan', 'Pilihan Rute',
            'Jarak (m)', 'Status', 'SOS'
        ];

        $colWidths = [5, 13, 12, 12, 14, 24, 7, 30, 16, 20, 24, 24, 11, 13, 10];
        $colsXml = '<cols>';
        foreach ($colWidths as $idx => $w) {
            $c = $idx + 1;
            $colsXml .= "<col min=\"{$c}\" max=\"{$c}\" width=\"{$w}\" customWidth=\"1\"/>";
        }
        $colsXml .= '</cols>';

        $sheetRows = [];
        // Row 1: Judul Utama
        $sheetRows[] = $this->xlsxRow(1, [['v' => 'LAPORAN REKAPITULASI KUNJUNGAN - MANGROVE EXPLORER', 's' => 1, 't' => 's']], 28);
        // Row 2: Periode & Tanggal Cetak
        $sheetRows[] = $this->xlsxRow(2, [[
            'v' => "Periode: {$meta['period']}   |   Total Pengunjung Unik: {$meta['total_visitors']} Jiwa   |   Total Sesi: {$meta['total_sessions']}   |   Total Jarak: {$meta['total_distance_km']} Km   |   Dicetak: {$meta['printed_at']}",
            's' => 2,
            't' => 's',
        ]], 20);
        // Row 3: Kosong pemisah
        $sheetRows[] = '<row r="3" ht="10" customHeight="1"/>';

        // Row 4: Header Tabel
        $headerCells = [];
        foreach ($headers as $h) {
            $headerCells[] = ['v' => $h, 's' => 3, 't' => 's'];
        }
        $sheetRows[] = $this->xlsxRow(4, $headerCells, 24);

        // Baris Data
        $rNum = 5;
        foreach ($rows as $idx => $row) {
            $styleIdx = ($idx % 2 === 1) ? 5 : 4;
            $numStyleIdx = ($idx % 2 === 1) ? 7 : 6;
            $cells = [
                ['v' => $row['no'], 's' => $numStyleIdx, 't' => 'n'],
                ['v' => $row['date'], 's' => $styleIdx, 't' => 's'],
                ['v' => $row['check_in'], 's' => $styleIdx, 't' => 's'],
                ['v' => $row['check_out'], 's' => $styleIdx, 't' => 's'],
                ['v' => $row['duration'], 's' => $styleIdx, 't' => 's'],
                ['v' => $row['visitor'], 's' => $styleIdx, 't' => 's'],
                ['v' => $row['party_size'], 's' => $numStyleIdx, 't' => 'n'],
                ['v' => $row['members'], 's' => $styleIdx, 't' => 's'],
                ['v' => $row['origin'], 's' => $styleIdx, 't' => 's'],
                ['v' => $row['organization'], 's' => $styleIdx, 't' => 's'],
                ['v' => $row['purpose'], 's' => $styleIdx, 't' => 's'],
                ['v' => $row['route'], 's' => $styleIdx, 't' => 's'],
                ['v' => $row['distance_m'], 's' => $numStyleIdx, 't' => 'n'],
                ['v' => $row['status'], 's' => $styleIdx, 't' => 's'],
                ['v' => $row['sos'], 's' => $styleIdx, 't' => 's'],
            ];
            $sheetRows[] = $this->xlsxRow($rNum++, $cells, 20);
        }

        if (empty($rows)) {
            $sheetRows[] = $this->xlsxRow($rNum, [['v' => 'Tidak ada data kunjungan pada periode filter ini.', 's' => 4, 't' => 's']], 22);
        }

        $worksheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<sheetViews><sheetView workbookViewId="0"><pane ySplit="4" topLeftCell="A5" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>'
            . $colsXml
            . '<sheetData>' . implode('', $sheetRows) . '</sheetData>'
            . '<mergeCells count="2"><mergeCell ref="A1:O1"/><mergeCell ref="A2:O2"/></mergeCells>'
            . '<pageSetup orientation="landscape" paperSize="9"/>'
            . '</worksheet>';

        $stylesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="4">'
            . '<font><sz val="10"/><color rgb="FF1F2937"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="14"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            . '<font><sz val="10"/><color rgb="FF065F46"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="10"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            . '</fonts>'
            . '<fills count="5">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF065F46"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFECFDF5"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFF9FAFB"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="2">'
            . '<border><left/><right/><top/><bottom/><diagonal/></border>'
            . '<border><left style="thin"><color rgb="FFD1D5DB"/></left><right style="thin"><color rgb="FFD1D5DB"/></right><top style="thin"><color rgb="FFD1D5DB"/></top><bottom style="thin"><color rgb="FFD1D5DB"/></bottom><diagonal/></border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="8">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="2" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="3" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="4" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="4" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '</cellXfs>'
            . '</styleSheet>';

        $contentTypesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '</Types>';

        $relsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';

        $workbookXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="Rekap Kunjungan" sheetId="1" r:id="rId1"/></sheets>'
            . '</workbook>';

        $wbRelsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';

        $zip->addFromString('[Content_Types].xml', $contentTypesXml);
        $zip->addFromString('_rels/.rels', $relsXml);
        $zip->addFromString('xl/workbook.xml', $workbookXml);
        $zip->addFromString('xl/_rels/workbook.xml.rels', $wbRelsXml);
        $zip->addFromString('xl/styles.xml', $stylesXml);
        $zip->addFromString('xl/worksheets/sheet1.xml', $worksheetXml);
        $zip->close();

        $content = file_get_contents($tmpFile);
        @unlink($tmpFile);

        return [
            'content' => $content,
            'mime' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'ext' => 'xlsx',
        ];
    }

    private function xlsxRow(int $rowNum, array $cells, int $height = 20): string
    {
        $xml = "<row r=\"{$rowNum}\" ht=\"{$height}\" customHeight=\"1\">";
        foreach ($cells as $idx => $cell) {
            $colRef = $this->excelColName($idx) . $rowNum;
            $s = $cell['s'] ?? 0;
            if (($cell['t'] ?? 's') === 'n') {
                $val = is_numeric($cell['v']) ? $cell['v'] : 0;
                $xml .= "<c r=\"{$colRef}\" s=\"{$s}\"><v>{$val}</v></c>";
            } else {
                $val = $this->xmlEsc((string) $cell['v']);
                $xml .= "<c r=\"{$colRef}\" t=\"inlineStr\" s=\"{$s}\"><is><t>{$val}</t></is></c>";
            }
        }
        return $xml . '</row>';
    }

    private function excelColName(int $index): string
    {
        $name = '';
        $i = $index;
        while ($i >= 0) {
            $name = chr(65 + ($i % 26)) . $name;
            $i = intdiv($i, 26) - 1;
        }
        return $name;
    }

    /**
     * Ekspor ke Word (.docx Landscape resmi dengan tabel terformat rapi)
     */
    public function toDocx(array $rows, array $meta): array
    {
        if (!class_exists(ZipArchive::class)) {
            return $this->toWordHtmlFallback($rows, $meta);
        }

        $tmpFile = $this->createTempArchivePath('mg_docx_', 'docx');
        $zip = new ZipArchive();
        if ($zip->open($tmpFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            return $this->toWordHtmlFallback($rows, $meta);
        }

        // Lebar kolom dalam dxa (Landscape A4 ~ 15400 dxa area cetak)
        $cols = [
            ['label' => 'No', 'w' => 550],
            ['label' => 'Tanggal & Jam', 'w' => 1700],
            ['label' => 'Pengunjung & Regu', 'w' => 2700],
            ['label' => 'Asal & Instansi', 'w' => 2200],
            ['label' => 'Tujuan Kunjungan', 'w' => 2350],
            ['label' => 'Rute & Jarak', 'w' => 2400],
            ['label' => 'Durasi', 'w' => 1400],
            ['label' => 'Status', 'w' => 1400],
        ];

        $gridXml = '<w:tblGrid>';
        foreach ($cols as $c) {
            $gridXml .= '<w:gridCol w:w="' . $c['w'] . '"/>';
        }
        $gridXml .= '</w:tblGrid>';

        $tableRowsXml = '';
        // Header Tabel
        $headerCells = '';
        foreach ($cols as $c) {
            $headerCells .= '<w:tc>'
                . '<w:tcPr><w:tcW w:w="' . $c['w'] . '" w:type="dxa"/>'
                . '<w:shd w:val="clear" w:color="auto" w:fill="065F46"/>'
                . '<w:vAlign w:val="center"/></w:tcPr>'
                . '<w:p><w:pPr><w:spacing w:before="40" w:after="40"/><w:jc w:val="left"/></w:pPr>'
                . '<w:r><w:rPr><w:b/><w:color w:val="FFFFFF"/><w:sz w:val="18"/></w:rPr>'
                . '<w:t>' . $this->xmlEsc($c['label']) . '</w:t></w:r></w:p></w:tc>';
        }
        $tableRowsXml .= '<w:tr><w:trPr><w:tblHeader/><w:cantSplit/></w:trPr>' . $headerCells . '</w:tr>';

        // Baris Data
        foreach ($rows as $idx => $r) {
            $fill = ($idx % 2 === 1) ? 'F9FAFB' : 'FFFFFF';
            $visitorInfo = $r['visitor'] . ($r['party_size'] > 1 ? " ({$r['party_size']} org)" : '');
            if ($r['members'] !== '-') {
                $visitorInfo .= "\nAnggota: " . $r['members'];
            }
            $timeInfo = $r['date'] . "\nMasuk: " . $r['check_in'] . ($r['check_out'] !== '-' ? "\nKeluar: " . $r['check_out'] : '');
            $originInfo = $r['origin'] . ($r['organization'] !== '-' ? "\n" . $r['organization'] : '');
            $routeInfo = $r['route'] . "\n(" . number_format($r['distance_m']) . ' m)';
            $statusInfo = $r['status'] . ($r['sos'] !== 'Tidak' ? "\nSOS: " . $r['sos'] : '');

            $vals = [
                (string) $r['no'],
                $timeInfo,
                $visitorInfo,
                $originInfo,
                $r['purpose'],
                $routeInfo,
                $r['duration'],
                $statusInfo,
            ];

            $rowCells = '';
            foreach ($vals as $ci => $text) {
                $w = $cols[$ci]['w'];
                $lines = explode("\n", (string) $text);
                $parasXml = '';
                foreach ($lines as $li => $lineText) {
                    $boldTag = ($li === 0 && in_array($ci, [2, 7], true)) ? '<w:b/>' : '';
                    $parasXml .= '<w:p><w:pPr><w:spacing w:before="20" w:after="20"/></w:pPr>'
                        . '<w:r><w:rPr>' . $boldTag . '<w:color w:val="1F2937"/><w:sz w:val="17"/></w:rPr>'
                        . '<w:t xml:space="preserve">' . $this->xmlEsc($lineText) . '</w:t></w:r></w:p>';
                }

                $rowCells .= '<w:tc><w:tcPr><w:tcW w:w="' . $w . '" w:type="dxa"/>'
                    . '<w:shd w:val="clear" w:color="auto" w:fill="' . $fill . '"/>'
                    . '<w:vAlign w:val="top"/></w:tcPr>'
                    . $parasXml . '</w:tc>';
            }
            $tableRowsXml .= '<w:tr><w:trPr><w:cantSplit/></w:trPr>' . $rowCells . '</w:tr>';
        }

        if (empty($rows)) {
            $tableRowsXml .= '<w:tr><w:tc><w:tcPr><w:gridSpan w:val="8"/></w:tcPr><w:p><w:r><w:t>Tidak ada data kunjungan pada periode filter ini.</w:t></w:r></w:p></w:tc></w:tr>';
        }

        $documentXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">'
            . '<w:body>'
            . '<w:p><w:pPr><w:spacing w:after="60"/></w:pPr><w:r><w:rPr><w:b/><w:color w:val="065F46"/><w:sz w:val="28"/></w:rPr><w:t>LAPORAN REKAPITULASI KUNJUNGAN PENGUNJUNG</w:t></w:r></w:p>'
            . '<w:p><w:pPr><w:spacing w:after="100"/></w:pPr><w:r><w:rPr><w:b/><w:color w:val="374151"/><w:sz w:val="20"/></w:rPr><w:t>Mangrove Explorer — Kawasan Ekowisata &amp; Konservasi</w:t></w:r></w:p>'
            . '<w:p><w:pPr><w:spacing w:after="160"/></w:pPr><w:r><w:rPr><w:color w:val="4B5563"/><w:sz w:val="18"/></w:rPr>'
            . '<w:t xml:space="preserve">' . $this->xmlEsc("Periode: {$meta['period']}   |   Total Pengunjung: {$meta['total_visitors']} Jiwa ({$meta['total_sessions']} Sesi)   |   Selesai: {$meta['total_completed']}   |   Rata-rata Durasi: {$meta['avg_duration']} mnt   |   Total Jarak: {$meta['total_distance_km']} Km   |   Dicetak: {$meta['printed_at']}") . '</w:t></w:r></w:p>'
            . '<w:tbl>'
            . '<w:tblPr>'
            . '<w:tblW w:w="14700" w:type="dxa"/>'
            . '<w:tblBorders>'
            . '<w:top w:val="single" w:sz="6" w:space="0" w:color="CBD5E1"/>'
            . '<w:left w:val="single" w:sz="6" w:space="0" w:color="CBD5E1"/>'
            . '<w:bottom w:val="single" w:sz="6" w:space="0" w:color="CBD5E1"/>'
            . '<w:right w:val="single" w:sz="6" w:space="0" w:color="CBD5E1"/>'
            . '<w:insideH w:val="single" w:sz="4" w:space="0" w:color="E5E7EB"/>'
            . '<w:insideV w:val="single" w:sz="4" w:space="0" w:color="E5E7EB"/>'
            . '</w:tblBorders>'
            . '<w:tblCellMar><w:top w:w="80" w:type="dxa"/><w:left w:w="100" w:type="dxa"/><w:bottom w:w="80" w:type="dxa"/><w:right w:w="100" w:type="dxa"/></w:tblCellMar>'
            . '</w:tblPr>'
            . $gridXml
            . $tableRowsXml
            . '</w:tbl>'
            . '<w:sectPr><w:pgSz w:w="16838" w:h="11906" w:orient="landscape"/><w:pgMar w:top="720" w:right="720" w:bottom="720" w:left="720"/></w:sectPr>'
            . '</w:body></w:document>';

        $contentTypesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>'
            . '</Types>';

        $relsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>'
            . '</Relationships>';

        $zip->addFromString('[Content_Types].xml', $contentTypesXml);
        $zip->addFromString('_rels/.rels', $relsXml);
        $zip->addFromString('word/document.xml', $documentXml);
        $zip->close();

        $content = file_get_contents($tmpFile);
        @unlink($tmpFile);

        return [
            'content' => $content,
            'mime' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'ext' => 'docx',
        ];
    }

    /**
     * Ekspor ke PDF (.pdf Landscape A4 murni tanpa dependensi eksternal)
     */
    public function toPdf(array $rows, array $meta): array
    {
        $pageW = 841.89;
        $pageH = 595.28;
        $margin = 28;
        $usableW = $pageW - ($margin * 2); // ~785.89 pt

        $cols = [
            ['label' => 'No', 'w' => 26],
            ['label' => 'Tanggal & Jam', 'w' => 88],
            ['label' => 'Pengunjung & Regu', 'w' => 145],
            ['label' => 'Asal & Instansi', 'w' => 112],
            ['label' => 'Tujuan Kunjungan', 'w' => 128],
            ['label' => 'Rute & Jarak', 'w' => 146],
            ['label' => 'Durasi', 'w' => 68],
            ['label' => 'Status', 'w' => 72],
        ];

        $pagesStreams = [];
        $currentStream = '';

        $drawPageHeader = function (bool $isFirstPage) use (&$currentStream, $pageW, $pageH, $margin, $usableW, $meta, $cols): float {
            $y = $pageH - $margin;

            // Header Banner Emerald
            $bannerH = $isFirstPage ? 52 : 34;
            $currentStream .= sprintf("0.024 0.373 0.275 rg %.2F %.2F %.2F %.2F re f\n", $margin, $y - $bannerH, $usableW, $bannerH);

            $currentStream .= "BT /F2 13 Tf 1 1 1 rg " . sprintf("%.2F %.2F Td (%s) Tj ET\n", $margin + 12, $y - 19, $this->pdfText('LAPORAN REKAPITULASI KUNJUNGAN - MANGROVE EXPLORER'));
            if ($isFirstPage) {
                $sub = "Periode: {$meta['period']} | Pengunjung Unik: {$meta['total_visitors']} Jiwa ({$meta['total_sessions']} Sesi) | Selesai: {$meta['total_completed']} | Jarak Total: {$meta['total_distance_km']} Km";
                $currentStream .= "BT /F1 8.5 Tf 0.85 0.96 0.90 rg " . sprintf("%.2F %.2F Td (%s) Tj ET\n", $margin + 12, $y - 36, $this->pdfText($sub));
            } else {
                $currentStream .= "BT /F1 8 Tf 0.85 0.96 0.90 rg " . sprintf("%.2F %.2F Td (%s) Tj ET\n", $margin + 12, $y - 29, $this->pdfText("Lanjutan Tabel Kunjungan - Periode {$meta['period']}"));
            }

            $y -= ($bannerH + 10);

            // Header Kolom Tabel
            $thH = 22;
            $currentStream .= sprintf("0.039 0.459 0.341 rg %.2F %.2F %.2F %.2F re f\n", $margin, $y - $thH, $usableW, $thH);
            $cx = $margin;
            foreach ($cols as $col) {
                $currentStream .= "BT /F2 8.5 Tf 1 1 1 rg " . sprintf("%.2F %.2F Td (%s) Tj ET\n", $cx + 5, $y - 14.5, $this->pdfText($col['label']));
                $cx += $col['w'];
            }
            return $y - $thH;
        };

        $y = $drawPageHeader(true);

        if (empty($rows)) {
            $currentStream .= "BT /F1 9 Tf 0.3 0.3 0.3 rg " . sprintf("%.2F %.2F Td (%s) Tj ET\n", $margin + 10, $y - 22, $this->pdfText('Tidak ada data kunjungan ditemukan pada periode filter ini.'));
        }

        foreach ($rows as $idx => $r) {
            $visitorText = $r['visitor'] . ($r['party_size'] > 1 ? " ({$r['party_size']} org)" : '');
            if ($r['members'] !== '-') {
                $visitorText .= ' - Anggota: ' . $r['members'];
            }
            $timeText = $r['date'] . "\nIn: " . $r['check_in'] . ($r['check_out'] !== '-' ? "\nOut: " . $r['check_out'] : '');
            $originText = $r['origin'] . ($r['organization'] !== '-' ? "\n" . $r['organization'] : '');
            $routeText = $r['route'] . "\n(" . number_format($r['distance_m']) . ' m)';
            $statusText = $r['status'] . ($r['sos'] !== 'Tidak' ? "\nSOS: " . $r['sos'] : '');

            $cellValues = [
                (string) $r['no'],
                $timeText,
                $visitorText,
                $originText,
                $r['purpose'],
                $routeText,
                $r['duration'],
                $statusText,
            ];

            $wrappedCells = [];
            $maxLines = 1;
            foreach ($cellValues as $ci => $val) {
                $maxChars = max(4, (int) floor(($cols[$ci]['w'] - 10) / 4.3));
                $lines = $this->wrapPdfLines($val, $maxChars);
                $wrappedCells[] = $lines;
                $maxLines = max($maxLines, count($lines));
            }

            $rowH = max(20, ($maxLines * 10.5) + 8);

            // Pindah halaman jika tidak cukup
            if (($y - $rowH) < ($margin + 24)) {
                $pagesStreams[] = $currentStream;
                $currentStream = '';
                $y = $drawPageHeader(false);
            }

            // Latar baris bergantian + border tipis
            if ($idx % 2 === 1) {
                $currentStream .= sprintf("0.972 0.980 0.988 rg %.2F %.2F %.2F %.2F re f\n", $margin, $y - $rowH, $usableW, $rowH);
            } else {
                $currentStream .= sprintf("1 1 1 rg %.2F %.2F %.2F %.2F re f\n", $margin, $y - $rowH, $usableW, $rowH);
            }
            $currentStream .= sprintf("0.85 0.87 0.90 RG 0.5 w %.2F %.2F %.2F %.2F re S\n", $margin, $y - $rowH, $usableW, $rowH);

            $cx = $margin;
            foreach ($wrappedCells as $ci => $lines) {
                $font = ($ci === 2 || $ci === 7) ? '/F2' : '/F1';
                $lineY = $y - 12;
                foreach ($lines as $li => $line) {
                    $fTag = ($li === 0) ? $font : '/F1';
                    $currentStream .= "BT {$fTag} 7.8 Tf 0.12 0.16 0.22 rg " . sprintf("%.2F %.2F Td (%s) Tj ET\n", $cx + 5, $lineY, $this->pdfText($line));
                    $lineY -= 10.5;
                }
                if ($ci > 0) {
                    $currentStream .= sprintf("0.90 0.92 0.94 RG 0.4 w %.2F %.2F m %.2F %.2F l S\n", $cx, $y, $cx, $y - $rowH);
                }
                $cx += $cols[$ci]['w'];
            }

            $y -= $rowH;
        }

        $pagesStreams[] = $currentStream;

        // Tambahkan footer nomor halaman ke semua halaman
        $totalPages = count($pagesStreams);
        foreach ($pagesStreams as $pIdx => &$stream) {
            $footerText = "Mangrove Explorer — Dicetak: {$meta['printed_at']}   |   Halaman " . ($pIdx + 1) . " dari {$totalPages}";
            $stream .= "BT /F1 7.5 Tf 0.45 0.50 0.55 rg " . sprintf("%.2F %.2F Td (%s) Tj ET\n", $margin, 14, $this->pdfText($footerText));
        }
        unset($stream);

        $pdfBytes = $this->compilePdf($pagesStreams, $pageW, $pageH);

        return [
            'content' => $pdfBytes,
            'mime' => 'application/pdf',
            'ext' => 'pdf',
        ];
    }

    private function wrapPdfLines(string $text, int $maxChars): array
    {
        $clean = $this->stripNonLatin($text);
        $rawLines = explode("\n", $clean);
        $out = [];
        foreach ($rawLines as $rl) {
            $wrapped = wordwrap(trim($rl), $maxChars, "\n", true);
            foreach (explode("\n", $wrapped) as $wl) {
                if ($wl !== '') {
                    $out[] = $wl;
                }
            }
        }
        return empty($out) ? ['-'] : $out;
    }

    private function stripNonLatin(string $text): string
    {
        // Ganti karakter non-ASCII / emoji dengan ASCII bersih agar font Helvetica Type1 rapi
        $clean = preg_replace('/[^\x20-\x7E\xA0-\xFF\n]/u', '', $text);
        return trim((string) preg_replace('/[ ]{2,}/', ' ', (string) $clean));
    }

    private function pdfText(string $text): string
    {
        $latin = $this->stripNonLatin($text);
        $win = @iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $latin);
        if ($win === false) {
            $win = preg_replace('/[^\x20-\x7E]/', '', $latin);
        }
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], (string) $win);
    }

    private function compilePdf(array $pageStreams, float $pageW, float $pageH): string
    {
        $objects = [];
        // 1: Catalog, 2: Pages, 3: Font F1 (Helvetica), 4: Font F2 (Helvetica-Bold)
        $objects[1] = "<< /Type /Catalog /Pages 2 0 R >>";
        $objects[3] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>";
        $objects[4] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>";

        $pageIds = [];
        $nextId = 5;

        foreach ($pageStreams as $streamContent) {
            $pageId = $nextId++;
            $contentId = $nextId++;
            $pageIds[] = "{$pageId} 0 R";

            $objects[$pageId] = sprintf(
                "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 %.2F %.2F] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents %d 0 R >>",
                $pageW,
                $pageH,
                $contentId
            );
            $len = strlen($streamContent);
            $objects[$contentId] = "<< /Length {$len} >>\nstream\n{$streamContent}\nendstream";
        }

        $objects[2] = "<< /Type /Pages /Kids [" . implode(' ', $pageIds) . "] /Count " . count($pageIds) . " >>";
        ksort($objects);

        $pdf = "%PDF-1.4\n";
        $offsets = [0 => 0];
        foreach ($objects as $id => $body) {
            $offsets[$id] = strlen($pdf);
            $pdf .= "{$id} 0 obj\n{$body}\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $count = count($objects) + 1;
        $pdf .= "xref\n0 {$count}\n0000000000 65535 f \n";
        for ($i = 1; $i < $count; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }
        $pdf .= "trailer\n<< /Size {$count} /Root 1 0 R >>\nstartxref\n{$xrefOffset}\n%%EOF";

        return $pdf;
    }

    private function toSpreadsheetMlFallback(array $rows, array $meta): array
    {
        $html = '<html xmlns:x="urn:schemas-microsoft-com:office:excel"><head><meta charset="UTF-8"></head><body>'
            . '<h2>LAPORAN REKAPITULASI KUNJUNGAN - MANGROVE EXPLORER</h2>'
            . '<p>Periode: ' . e($meta['period']) . ' | Total Pengunjung: ' . e($meta['total_visitors']) . ' Jiwa</p>'
            . '<table border="1" cellspacing="0" cellpadding="6">'
            . '<tr style="background:#065F46;color:#fff;font-weight:bold;"><th>No</th><th>Tanggal</th><th>Masuk</th><th>Keluar</th><th>Durasi</th><th>Pengunjung</th><th>Jiwa</th><th>Anggota</th><th>Asal</th><th>Instansi</th><th>Tujuan</th><th>Rute</th><th>Jarak (m)</th><th>Status</th><th>SOS</th></tr>';
        foreach ($rows as $r) {
            $html .= '<tr><td>' . $r['no'] . '</td><td>' . e($r['date']) . '</td><td>' . e($r['check_in']) . '</td><td>' . e($r['check_out']) . '</td><td>' . e($r['duration']) . '</td><td>' . e($r['visitor']) . '</td><td>' . $r['party_size'] . '</td><td>' . e($r['members']) . '</td><td>' . e($r['origin']) . '</td><td>' . e($r['organization']) . '</td><td>' . e($r['purpose']) . '</td><td>' . e($r['route']) . '</td><td>' . $r['distance_m'] . '</td><td>' . e($r['status']) . '</td><td>' . e($r['sos']) . '</td></tr>';
        }
        $html .= '</table></body></html>';
        return ['content' => $html, 'mime' => 'application/vnd.ms-excel', 'ext' => 'xls'];
    }

    private function toWordHtmlFallback(array $rows, array $meta): array
    {
        $html = '<html xmlns:w="urn:schemas-microsoft-com:office:word"><head><meta charset="UTF-8"><style>body{font-family:Calibri,sans-serif;font-size:10pt;}table{width:100%;border-collapse:collapse;}th{background:#065F46;color:#fff;padding:6px;border:1px solid #cbd5e1;}td{padding:6px;border:1px solid #cbd5e1;}</style></head><body>'
            . '<h2>LAPORAN REKAPITULASI KUNJUNGAN - MANGROVE EXPLORER</h2>'
            . '<p>Periode: ' . e($meta['period']) . ' | Total Pengunjung: ' . e($meta['total_visitors']) . ' Jiwa</p>'
            . '<table><tr><th>No</th><th>Tanggal &amp; Jam</th><th>Pengunjung</th><th>Asal &amp; Instansi</th><th>Tujuan</th><th>Rute</th><th>Durasi</th><th>Status</th></tr>';
        foreach ($rows as $r) {
            $html .= '<tr><td>' . $r['no'] . '</td><td>' . e($r['date'] . ' ' . $r['check_in']) . '</td><td>' . e($r['visitor']) . '</td><td>' . e($r['origin'] . ' / ' . $r['organization']) . '</td><td>' . e($r['purpose']) . '</td><td>' . e($r['route']) . '</td><td>' . e($r['duration']) . '</td><td>' . e($r['status']) . '</td></tr>';
        }
        $html .= '</table></body></html>';
        return ['content' => $html, 'mime' => 'application/msword', 'ext' => 'doc'];
    }

    private function xmlEsc(string $val): string
    {
        return htmlspecialchars($val, ENT_XML1 | ENT_COMPAT, 'UTF-8');
    }
}
