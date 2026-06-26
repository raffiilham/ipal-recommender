<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx as XlsxWriter;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

class LtpController extends Controller
{
    // ── IMPORT: view (USER) ─────────────────────────────────────────────────
    public function import(Request $request)
    {
        $allImports = DB::table('ltp_imports')
            ->orderByDesc('created_at')
            ->get()
            ->map(function ($r) {
                $r->size_label = $this->formatBytes($r->file_size ?? 0);
                $r->date_range = $r->date_range ?? '';

                $parts = explode(' - ', $r->date_range);
                try {
                    $r->start_date = isset($parts[0]) && trim($parts[0]) !== ''
                        ? Carbon::createFromFormat('d/m/Y', trim($parts[0]))
                        : null;
                    $r->end_date = isset($parts[1])
                        ? Carbon::createFromFormat('d/m/Y', trim($parts[1]))
                        : $r->start_date;
                } catch (\Throwable $e) {
                    $r->start_date = null;
                    $r->end_date   = null;
                }

                return $r;
            });

        $imports = $allImports->filter(function ($r) use ($request) {
            if (!$r->start_date || !$r->end_date) return true;

            if ($request->filled('bulan')) {
                $bulan       = (int) $request->bulan;
                $filterTahun = $request->filled('tahun') ? (int) $request->tahun : (int) $r->start_date->format('Y');

                $filterYearMon = $filterTahun * 100 + $bulan;
                $startYearMon  = (int) $r->start_date->format('Y') * 100 + (int) $r->start_date->format('m');
                $endYearMon    = (int) $r->end_date->format('Y')   * 100 + (int) $r->end_date->format('m');

                if ($filterYearMon < $startYearMon || $filterYearMon > $endYearMon) return false;
            }

            if ($request->filled('tahun')) {
                $tahun = (int) $request->tahun;
                if ($r->start_date->year > $tahun || $r->end_date->year < $tahun) return false;
            }

            return true;
        })->values();

        return view('ltp.import', compact('imports'));
    }

    // ── IMPORT: view (ADMIN) ────────────────────────────────────────────────
    public function adminImport(Request $request)
    {
        $allImports = DB::table('ltp_imports')
            ->orderByDesc('created_at')
            ->get()
            ->map(function ($r) {
                $r->size_label = $this->formatBytes($r->file_size ?? 0);
                $r->date_range = $r->date_range ?? '';

                $parts = explode(' - ', $r->date_range);
                try {
                    $r->start_date = isset($parts[0]) && trim($parts[0]) !== ''
                        ? Carbon::createFromFormat('d/m/Y', trim($parts[0]))
                        : null;
                    $r->end_date = isset($parts[1])
                        ? Carbon::createFromFormat('d/m/Y', trim($parts[1]))
                        : $r->start_date;
                } catch (\Throwable $e) {
                    $r->start_date = null;
                    $r->end_date   = null;
                }

                return $r;
            });

        $imports = $allImports->filter(function ($r) use ($request) {
            if (!$r->start_date || !$r->end_date) return true;

            if ($request->filled('bulan')) {
                $bulan       = (int) $request->bulan;
                $filterTahun = $request->filled('tahun') ? (int) $request->tahun : (int) $r->start_date->format('Y');

                $filterYearMon = $filterTahun * 100 + $bulan;
                $startYearMon  = (int) $r->start_date->format('Y') * 100 + (int) $r->start_date->format('m');
                $endYearMon    = (int) $r->end_date->format('Y')   * 100 + (int) $r->end_date->format('m');

                if ($filterYearMon < $startYearMon || $filterYearMon > $endYearMon) return false;
            }

            if ($request->filled('tahun')) {
                $tahun = (int) $request->tahun;
                if ($r->start_date->year > $tahun || $r->end_date->year < $tahun) return false;
            }

            return true;
        })->values();

        return view('admin.ltp-import', compact('imports'));
    }

    // ── IMPORT: store ────────────────────────────────────────────────────────
    public function importStore(Request $request)
    {
        $request->validate([
            'dataset_file'  => 'required|file|mimes:csv,xlsx,xls|max:10240',
            'tanggal_awal'  => ['required', 'regex:/^\d{2}\/\d{2}\/\d{4}$/'],
            'tanggal_akhir' => ['required', 'regex:/^\d{2}\/\d{2}\/\d{4}$/'],
        ]);

        $dariCarbon   = Carbon::createFromFormat('d/m/Y', $request->tanggal_awal)->startOfDay();
        $sampaiCarbon = Carbon::createFromFormat('d/m/Y', $request->tanggal_akhir)->startOfDay();

        if ($sampaiCarbon->lt($dariCarbon)) {
            return back()->withErrors(['tanggal_akhir' => 'Tanggal akhir tidak boleh lebih lampau dari tanggal awal.'])->withInput();
        }

        $selisihHari = $dariCarbon->diffInDays($sampaiCarbon) + 1;
        if ($selisihHari > 31) {
            return back()->withErrors(['tanggal_akhir' => "Rentang tanggal tidak boleh lebih dari 1 bulan (Terhitung: {$selisihHari} hari)."])->withInput();
        }

        $file         = $request->file('dataset_file');
        $originalName = $file->getClientOriginalName();
        $storedName   = 'ltp_' . time() . '_' . str_replace(' ', '_', $originalName);
        $path         = $file->storeAs('ltp_datasets', $storedName, 'local');

        DB::table('ltp_imports')->insert([
            'original_name' => $originalName,
            'stored_path'   => $path,
            'file_size'     => $file->getSize(),
            'date_range'    => $dariCarbon->format('d/m/Y') . ' - ' . $sampaiCarbon->format('d/m/Y'),
            'uploader'      => auth()->user()->name ?? null,
            'status'        => 'ok',
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);

        $route = auth()->user()->isAdmin() ? 'admin.ltp.import' : 'ltp.import';
        return redirect()->route($route)
            ->with('success', "File \"{$originalName}\" berhasil diimport.");
    }

    // ── IMPORT: delete ───────────────────────────────────────────────────────
    public function importDelete($id)
    {
        $row = DB::table('ltp_imports')->find($id);
        if ($row) {
            Storage::disk('local')->delete($row->stored_path);
            DB::table('ltp_imports')->delete($id);
        }

        $route = auth()->user()->isAdmin() ? 'admin.ltp.import' : 'ltp.import';
        return redirect()->route($route)->with('success', 'File berhasil dihapus.');
    }

    // ── EXPORT: download ─────────────────────────────────────────────────────
    public function download(Request $request)
    {
        $request->validate([
            'import_id' => 'required|integer',
            'jenis'     => 'required|in:weekly,monthly,yearly,by_import',
        ]);

        $row = DB::table('ltp_imports')->find($request->import_id);
        abort_if(!$row, 404, 'Dataset tidak ditemukan.');

        $filePath = storage_path('app/' . $row->stored_path);
        abort_if(!file_exists($filePath), 404, 'File tidak ditemukan di server.');

        while (ob_get_level()) ob_end_clean();

        return response()->download($filePath, $row->original_name);
    }

    // ────────────────────────────────────────────────────────────────────────
    //   PRIVATE HELPERS
    // ────────────────────────────────────────────────────────────────────────

    private function detectRealFileType(string $filePath): string
    {
        $handle = fopen($filePath, 'rb');
        $bytes  = fread($handle, 8);
        fclose($handle);

        if (str_starts_with($bytes, "\x50\x4B"))         return 'xlsx';
        if (str_starts_with($bytes, "\xD0\xCF\x11\xE0")) return 'xls';
        return 'csv';
    }

    private function loadCsvSmart(string $filePath): Spreadsheet
    {
        $sample     = file_get_contents($filePath, false, null, 0, 2048);
        $delimiter  = substr_count($sample, ';') > substr_count($sample, ',') ? ';' : ',';

        $reader = IOFactory::createReader('Csv');
        $reader->setDelimiter($delimiter);
        $reader->setEnclosure('"');
        $reader->setInputEncoding('UTF-8');
        $reader->setSheetIndex(0);

        return $reader->load($filePath);
    }

    private function loadSpreadsheet(string $path, string $ext): Spreadsheet
    {
        $type   = match ($ext) {
            'xls' => 'Xls',
            'csv' => 'Csv',
            default => 'Xlsx'
        };
        $reader = IOFactory::createReader($type);
        return $reader->load($path);
    }

    private function filterSpreadsheet(Spreadsheet $spreadsheet, Carbon $dateFrom, Carbon $dateTo): Spreadsheet
    {
        $srcSheet  = $spreadsheet->getActiveSheet();
        $data      = $srcSheet->toArray(null, true, true, false);
        $dateRow   = $data[1] ?? [];
        $colCount  = count($dateRow);

        $fixedCols = [0, 1, 2];
        $keepCols  = [];

        $blockStart = null;
        $blockDate  = null;

        for ($ci = 3; $ci < $colCount; $ci++) {
            $parsed = $this->parseDate($dateRow[$ci] ?? null);
            if ($parsed !== null) {
                if ($blockStart !== null && $blockDate !== null) {
                    if ($blockDate->between($dateFrom, $dateTo)) {
                        for ($bc = $blockStart; $bc < $ci; $bc++) {
                            $keepCols[] = $bc;
                        }
                    }
                }
                $blockStart = $ci;
                $blockDate  = $parsed;
            }
        }

        if ($blockStart !== null && $blockDate !== null) {
            if ($blockDate->between($dateFrom, $dateTo)) {
                for ($bc = $blockStart; $bc < $colCount; $bc++) {
                    $keepCols[] = $bc;
                }
            }
        }

        $finalCols = array_unique(array_merge($fixedCols, $keepCols));
        sort($finalCols);

        $newSS    = new Spreadsheet();
        $newSheet = $newSS->getActiveSheet();
        $newSheet->setTitle($srcSheet->getTitle());

        $newColIdx = 1;
        foreach ($finalCols as $origColIdx) {
            $origLetter = Coordinate::stringFromColumnIndex($origColIdx + 1);
            $newLetter  = Coordinate::stringFromColumnIndex($newColIdx);

            for ($ri = 0; $ri < count($data); $ri++) {
                $val = $data[$ri][$origColIdx] ?? null;
                if ($val !== null) {
                    $newSheet->setCellValueByColumnAndRow($newColIdx, $ri + 1, $val);
                }
            }

            $w = $srcSheet->getColumnDimension($origLetter)->getWidth();
            if ($w > 0) $newSheet->getColumnDimension($newLetter)->setWidth($w);

            $newColIdx++;
        }

        $maxRow = $srcSheet->getHighestRow();
        for ($ri = 1; $ri <= $maxRow; $ri++) {
            $h = $srcSheet->getRowDimension($ri)->getRowHeight();
            if ($h > 0) $newSheet->getRowDimension($ri)->setRowHeight($h);
        }

        return $newSS;
    }

    private function detectDateRange(string $filePath, string $ext): ?string
    {
        $spreadsheet = $this->loadSpreadsheet($filePath, $ext);
        $data        = $spreadsheet->getActiveSheet()->toArray(null, true, true, false);
        $dateRow     = $data[1] ?? [];

        $dates = array_filter(array_map([$this, 'parseDate'], $dateRow));
        if (empty($dates)) return null;

        usort($dates, fn($a, $b) => $a->timestamp <=> $b->timestamp);
        $first = $dates[0]->format('d M Y');
        $last  = end($dates)->format('d M Y');

        return $first === $last ? $first : "$first – $last";
    }

    private function resolveDateRange(Request $request): array
    {
        $jenis = $request->jenis;

        if ($jenis === 'by_import') {
            $row   = DB::table('ltp_imports')->find($request->import_id);
            $parts = explode(' - ', $row->date_range ?? '');
            $from  = isset($parts[0])
                ? Carbon::createFromFormat('d/m/Y', trim($parts[0]))->startOfDay()
                : Carbon::now()->startOfDay();
            $to    = isset($parts[1])
                ? Carbon::createFromFormat('d/m/Y', trim($parts[1]))->endOfDay()
                : Carbon::now()->endOfDay();

            $cleanName = pathinfo($row->original_name, PATHINFO_FILENAME);
            $name      = 'export_' . $cleanName . '.xlsx';

            return [$from, $to, $name];
        }

        if ($jenis === 'weekly') {
            $from = Carbon::parse($request->weekly_from)->startOfDay();
            $to   = Carbon::parse($request->weekly_to)->endOfDay();
            $name = 'ltp_mingguan_' . $from->format('dmY') . '_' . $to->format('dmY') . '.xlsx';
        } elseif ($jenis === 'monthly') {
            $bulan = (int) $request->bulan;
            $tahun = (int) $request->tahun_bulanan;
            $from  = Carbon::createFromDate($tahun, $bulan, 1)->startOfMonth();
            $to    = $from->copy()->endOfMonth();
            $bNama = strtolower($from->locale('id')->isoFormat('MMMM'));
            $name  = "ltp_{$bNama}_{$tahun}.xlsx";
        } else {
            $tahun = (int) $request->tahun;
            $from  = Carbon::createFromDate($tahun, 1, 1)->startOfYear();
            $to    = Carbon::createFromDate($tahun, 12, 31)->endOfYear();
            $name  = "ltp_tahunan_{$tahun}.xlsx";
        }

        return [$from, $to, $name];
    }

    private function parseDate($value): ?Carbon
    {
        if ($value === null || $value === '') return null;
        if ($value instanceof \DateTime) return Carbon::instance($value);

        $str = trim((string) $value);
        if ($str === '') return null;

        if (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $str, $m)) {
            try {
                return Carbon::createFromDate((int)$m[3], (int)$m[2], (int)$m[1]);
            } catch (\Throwable $e) {
            }
        }

        try {
            $d = Carbon::parse($str);
            if ($d->year > 1900 && $d->year < 2100) return $d;
        } catch (\Throwable $e) {
        }

        if (is_numeric($value)) {
            try {
                return Carbon::instance(
                    \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject((float)$value)
                );
            } catch (\Throwable $e) {
            }
        }

        return null;
    }

    private function formatBytes(int $bytes): string
    {
        if ($bytes < 1024)    return $bytes . ' B';
        if ($bytes < 1048576) return round($bytes / 1024, 1) . ' KB';
        return round($bytes / 1048576, 1) . ' MB';
    }
}
