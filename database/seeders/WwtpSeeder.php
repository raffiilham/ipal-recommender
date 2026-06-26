<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Wwtp;
use App\Models\Teknologi;

class WwtpSeeder extends Seeder
{
    /**
     * Jika true, semua data wwtps yang lama akan dihapus total
     * sebelum data dari CSV diimpor. Set false jika ingin
     * menambahkan data CSV ke data yang sudah ada.
     */
    private bool $truncateBeforeImport = true;

    public function run(): void
    {
        // Nama file CSV final - taruh file ini di database/data/
        $csvPath = database_path('data/wwtp_dataset_final.csv');

        if (!file_exists($csvPath)) {
            $this->command->warn('');
            $this->command->warn('⚠  CSV tidak ditemukan di: ' . $csvPath);
            $this->command->warn('   Salin file wwtp_dataset_final.csv ke folder database/data/');
            $this->command->warn('   lalu jalankan: php artisan db:seed --class=WwtpSeeder');
            $this->command->warn('');
            return;
        }

        if ($this->truncateBeforeImport) {
            Wwtp::query()->delete();
            $this->command->info('🗑  Data wwtps lama sudah dihapus.');
        }

        $handle = fopen($csvPath, 'r');
        $header = fgetcsv($handle); // skip header row

        // Cache lookup teknologi_id berdasarkan nama_singkat (MBR, SBR, Lumpur Aktif)
        $teknologiCache = [];
        $imported       = 0;
        $skipped        = 0;

        while (($row = fgetcsv($handle)) !== false) {
            // Struktur CSV final (9 kolom):
            // wwtp_id, teknologi, bod_input, cod_input, tss_input, ph, debit, bod_output, rating
            if (count($row) < 9) {
                $skipped++;
                continue;
            }

            [
                $wwtp_id,
                $tek_singkat,
                $bod_in,
                $cod_in,
                $tss_in,
                $ph,
                $debit,
                $bod_out,
                $rating
            ] = array_pad($row, 9, null);

            $tek_singkat = trim($tek_singkat);

            // Resolve teknologi_id berdasarkan nama_singkat (cocok dengan CSV: MBR, SBR, Lumpur Aktif)
            if (!isset($teknologiCache[$tek_singkat])) {
                $tek = Teknologi::where('nama_singkat', $tek_singkat)->first();
                $teknologiCache[$tek_singkat] = $tek?->id;
            }

            if (!$teknologiCache[$tek_singkat]) {
                $this->command->warn("   Skip baris '{$wwtp_id}': teknologi '{$tek_singkat}' tidak ditemukan di tabel teknologis.");
                $skipped++;
                continue;
            }

            $bodInVal  = (float) $bod_in;
            $bodOutVal = $bod_out !== null && $bod_out !== '' ? (float) $bod_out : null;

            // Hitung bod_reduction_pct otomatis dari bod_input & bod_output
            $bodReductionPct = null;
            if ($bodInVal > 0 && $bodOutVal !== null) {
                $bodReductionPct = round((($bodInVal - $bodOutVal) / $bodInVal) * 100, 2);
            }

            Wwtp::create([
                'wwtp_id'           => trim($wwtp_id),
                'teknologi_id'      => $teknologiCache[$tek_singkat],
                'bod_input'         => $bodInVal,
                'cod_input'         => (float) $cod_in,
                'tss_input'         => (float) $tss_in,
                'ph'                => $ph !== null && $ph !== '' ? (float) $ph : null,
                'debit'             => $debit !== null && $debit !== '' ? (float) $debit : null,
                'bod_output'        => $bodOutVal,
                'cod_output'        => null, // tidak tersedia di CSV final
                'tss_output'        => null, // tidak tersedia di CSV final
                'bod_reduction_pct' => $bodReductionPct,
                'cod_reduction_pct' => null, // tidak tersedia di CSV final
                'tss_reduction_pct' => null, // tidak tersedia di CSV final
                'rating'            => (int) $rating,
            ]);

            $imported++;
        }

        fclose($handle);

        $this->command->info("✓  WWTP dataset: $imported baris berhasil di-import, $skipped dilewati.");
    }
}
