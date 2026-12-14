<?php

namespace App\Support;

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use RuntimeException;
use ZipArchive;

/**
 * Penulis file Excel (.xlsx) sederhana tanpa library tambahan, cukup ekstensi zip bawaan PHP.
 *
 * Dipakai untuk export data pelanggan. Mendukung beberapa sheet, baris judul tebal yang dibekukan,
 * filter otomatis, lebar kolom, serta tipe sel teks, angka, rupiah, dan tanggal (bisa diurutkan di Excel).
 *
 * Contoh:
 *   $xlsx = new XlsxWriter();
 *   $xlsx->tambahSheet('Pelanggan', [['label' => 'Nama', 'lebar' => 24]], [['Budi']]);
 *   $path = $xlsx->simpan();
 */
class XlsxWriter
{
    public const TEKS = 'teks';

    public const ANGKA = 'angka';

    public const RUPIAH = 'rupiah';

    public const TANGGAL = 'tanggal';

    /** Nomor gaya di styles.xml untuk tiap tipe sel. */
    private const GAYA = [
        'judul' => 1,
        self::TEKS => 2,
        self::ANGKA => 3,
        self::RUPIAH => 4,
        self::TANGGAL => 5,
    ];

    /** @var array<int, array{nama: string, kolom: array<int, array{label: string, lebar?: int, tipe?: string}>, baris: iterable<int, array<int, mixed>>}> */
    private array $sheets = [];

    /**
     * @param  array<int, array{label: string, lebar?: int, tipe?: string}>  $kolom
     * @param  iterable<int, array<int, mixed>>  $baris
     */
    public function tambahSheet(string $nama, array $kolom, iterable $baris): static
    {
        // Nama sheet Excel maksimal 31 karakter dan tidak boleh memuat : \ / ? * [ ]
        $nama = mb_substr(preg_replace('/[:\\\\\/?*\[\]]/', ' ', $nama), 0, 31);
        $this->sheets[] = ['nama' => $nama, 'kolom' => array_values($kolom), 'baris' => $baris];

        return $this;
    }

    /** Tulis file ke folder sementara dan kembalikan path-nya. */
    public function simpan(): string
    {
        if (! class_exists(ZipArchive::class)) {
            throw new RuntimeException('Ekstensi PHP zip belum aktif, file Excel tidak bisa dibuat.');
        }
        if ($this->sheets === []) {
            throw new RuntimeException('Belum ada sheet untuk ditulis.');
        }

        $path = tempnam(sys_get_temp_dir(), 'xlsx');
        $zip = new ZipArchive;
        if ($zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('File Excel sementara tidak bisa dibuat.');
        }

        $zip->addFromString('[Content_Types].xml', $this->contentTypes());
        $zip->addFromString('_rels/.rels', $this->rootRels());
        $zip->addFromString('docProps/app.xml', $this->appProps());
        $zip->addFromString('docProps/core.xml', $this->coreProps());
        $zip->addFromString('xl/workbook.xml', $this->workbook());
        $zip->addFromString('xl/_rels/workbook.xml.rels', $this->workbookRels());
        $zip->addFromString('xl/styles.xml', $this->styles());
        foreach ($this->sheets as $i => $sheet) {
            $zip->addFromString('xl/worksheets/sheet'.($i + 1).'.xml', $this->worksheet($sheet));
        }
        $zip->close();

        return $path;
    }

    /** @param  array{nama: string, kolom: array<int, array{label: string, lebar?: int, tipe?: string}>, baris: iterable<int, array<int, mixed>>}  $sheet */
    private function worksheet(array $sheet): string
    {
        $kolom = $sheet['kolom'];
        $jumlahKolom = max(count($kolom), 1);
        $hurufAkhir = $this->hurufKolom($jumlahKolom - 1);

        $cols = '';
        foreach ($kolom as $i => $k) {
            $n = $i + 1;
            $cols .= '<col min="'.$n.'" max="'.$n.'" width="'.($k['lebar'] ?? 14).'" customWidth="1"/>';
        }

        $isi = '<row r="1">';
        foreach ($kolom as $i => $k) {
            $isi .= $this->selTeks($this->hurufKolom($i).'1', $k['label'], self::GAYA['judul']);
        }
        $isi .= '</row>';

        $r = 1;
        foreach ($sheet['baris'] as $baris) {
            $r++;
            $isi .= '<row r="'.$r.'">';
            foreach (array_values($baris) as $i => $nilai) {
                $isi .= $this->sel($this->hurufKolom($i).$r, $nilai, $kolom[$i]['tipe'] ?? self::TEKS);
            }
            $isi .= '</row>';
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            .'<dimension ref="A1:'.$hurufAkhir.$r.'"/>'
            .'<sheetViews><sheetView workbookViewId="0"><pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>'
            .'<sheetFormatPr defaultRowHeight="15"/>'
            .($cols ? '<cols>'.$cols.'</cols>' : '')
            .'<sheetData>'.$isi.'</sheetData>'
            .($r > 1 ? '<autoFilter ref="A1:'.$hurufAkhir.$r.'"/>' : '')
            .'</worksheet>';
    }

    private function sel(string $ref, mixed $nilai, string $tipe): string
    {
        if ($nilai === null || $nilai === '') {
            return '';
        }

        if ($tipe === self::TANGGAL) {
            $tanggal = $nilai instanceof CarbonInterface ? $nilai : Carbon::parse($nilai);

            return '<c r="'.$ref.'" s="'.self::GAYA[self::TANGGAL].'"><v>'.$this->serialTanggal($tanggal).'</v></c>';
        }

        if (($tipe === self::ANGKA || $tipe === self::RUPIAH) && is_numeric($nilai)) {
            return '<c r="'.$ref.'" s="'.self::GAYA[$tipe].'"><v>'.(0 + $nilai).'</v></c>';
        }

        return $this->selTeks($ref, (string) $nilai, self::GAYA[self::TEKS]);
    }

    private function selTeks(string $ref, string $teks, int $gaya): string
    {
        // Buang karakter kontrol yang tidak sah di XML, lalu escape.
        $teks = preg_replace('/[^\x{9}\x{A}\x{D}\x{20}-\x{D7FF}\x{E000}-\x{FFFD}]/u', '', $teks) ?? '';

        return '<c r="'.$ref.'" t="inlineStr" s="'.$gaya.'"><is><t xml:space="preserve">'
            .htmlspecialchars($teks, ENT_XML1 | ENT_QUOTES, 'UTF-8').'</t></is></c>';
    }

    /** Excel menyimpan tanggal sebagai jumlah hari sejak 30 Desember 1899. */
    private function serialTanggal(CarbonInterface $tanggal): int
    {
        return (int) Carbon::create(1899, 12, 30, 0, 0, 0, 'UTC')
            ->diffInDays(Carbon::create($tanggal->year, $tanggal->month, $tanggal->day, 0, 0, 0, 'UTC'));
    }

    /** 0 -> A, 25 -> Z, 26 -> AA */
    private function hurufKolom(int $indeks): string
    {
        $huruf = '';
        for ($n = $indeks + 1; $n > 0; $n = intdiv($n - 1, 26)) {
            $huruf = chr(65 + ($n - 1) % 26).$huruf;
        }

        return $huruf;
    }

    private function contentTypes(): string
    {
        $sheets = '';
        foreach ($this->sheets as $i => $s) {
            $sheets .= '<Override PartName="/xl/worksheets/sheet'.($i + 1).'.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            .'<Default Extension="xml" ContentType="application/xml"/>'
            .'<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            .'<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            .'<Override PartName="/docProps/core.xml" ContentType="application/vnd.openxmlformats-package.core-properties+xml"/>'
            .'<Override PartName="/docProps/app.xml" ContentType="application/vnd.openxmlformats-officedocument.extended-properties+xml"/>'
            .$sheets
            .'</Types>';
    }

    private function rootRels(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            .'<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/package/2006/relationships/metadata/core-properties" Target="docProps/core.xml"/>'
            .'<Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/extended-properties" Target="docProps/app.xml"/>'
            .'</Relationships>';
    }

    private function appProps(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Properties xmlns="http://schemas.openxmlformats.org/officeDocument/2006/extended-properties"><Application>RapidTech.mrq</Application></Properties>';
    }

    private function coreProps(): string
    {
        $waktu = gmdate('Y-m-d\TH:i:s\Z');

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<cp:coreProperties xmlns:cp="http://schemas.openxmlformats.org/package/2006/metadata/core-properties" xmlns:dc="http://purl.org/dc/elements/1.1/" xmlns:dcterms="http://purl.org/dc/terms/" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">'
            .'<dc:creator>RapidTech.mrq</dc:creator>'
            .'<dcterms:created xsi:type="dcterms:W3CDTF">'.$waktu.'</dcterms:created>'
            .'<dcterms:modified xsi:type="dcterms:W3CDTF">'.$waktu.'</dcterms:modified>'
            .'</cp:coreProperties>';
    }

    private function workbook(): string
    {
        $sheets = '';
        foreach ($this->sheets as $i => $s) {
            $sheets .= '<sheet name="'.htmlspecialchars($s['nama'], ENT_XML1 | ENT_QUOTES, 'UTF-8').'" sheetId="'.($i + 1).'" r:id="rId'.($i + 1).'"/>';
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            .'<bookViews><workbookView/></bookViews>'
            .'<sheets>'.$sheets.'</sheets>'
            .'</workbook>';
    }

    private function workbookRels(): string
    {
        $rels = '';
        foreach ($this->sheets as $i => $s) {
            $rels .= '<Relationship Id="rId'.($i + 1).'" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet'.($i + 1).'.xml"/>';
        }
        $rels .= '<Relationship Id="rId'.(count($this->sheets) + 1).'" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>';

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'.$rels.'</Relationships>';
    }

    /** Gaya: 0 bawaan, 1 judul, 2 teks, 3 angka, 4 rupiah, 5 tanggal. */
    private function styles(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<numFmts count="2"><numFmt numFmtId="164" formatCode="&quot;Rp&quot; #,##0"/><numFmt numFmtId="165" formatCode="dd/mm/yyyy"/></numFmts>'
            .'<fonts count="2"><font><sz val="11"/><name val="Calibri"/></font><font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font></fonts>'
            .'<fills count="3"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill>'
            .'<fill><patternFill patternType="solid"><fgColor rgb="FF1D4ED8"/><bgColor indexed="64"/></patternFill></fill></fills>'
            .'<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
            .'<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            .'<cellXfs count="6">'
            .'<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            .'<xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"><alignment vertical="center"/></xf>'
            .'<xf numFmtId="49" fontId="0" fillId="0" borderId="0" xfId="0" applyNumberFormat="1"><alignment vertical="top" wrapText="1"/></xf>'
            .'<xf numFmtId="3" fontId="0" fillId="0" borderId="0" xfId="0" applyNumberFormat="1"><alignment vertical="top"/></xf>'
            .'<xf numFmtId="164" fontId="0" fillId="0" borderId="0" xfId="0" applyNumberFormat="1"><alignment vertical="top"/></xf>'
            .'<xf numFmtId="165" fontId="0" fillId="0" borderId="0" xfId="0" applyNumberFormat="1"><alignment vertical="top" horizontal="left"/></xf>'
            .'</cellXfs>'
            .'<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
            .'</styleSheet>';
    }
}
