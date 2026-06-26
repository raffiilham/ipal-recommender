<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Teknologi;

class TeknologiSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama'              => 'Membran Bioreaktor (MBR)',
                'nama_singkat'      => 'MBR',
                'tingkat'           => 'Tersier',
                'biaya_operasional' => 'Tinggi',
                'kebutuhan_lahan'   => 'Kecil',
                'kelebihan'         => 'Efluen berkualitas sangat tinggi, footprint kecil, tidak menghasilkan banyak lumpur',
                'kekurangan'        => 'Biaya membran dan energi tinggi, perlu perawatan intensif',
            ],
            [
                'nama'              => 'Sequential Batch Reactor (SBR)',
                'nama_singkat'      => 'SBR',
                'tingkat'           => 'Sekunder',
                'biaya_operasional' => 'Sedang',
                'kebutuhan_lahan'   => 'Sedang',
                'kelebihan'         => 'Fleksibel, efisien BOD/COD/N, cocok beban variabel',
                'kekurangan'        => 'Operasi kompleks, perlu kontrol otomasi',
            ],
            [
                'nama'              => 'Oxidation Ditch',
                'nama_singkat'      => 'Ox. Ditch',
                'tingkat'           => 'Sekunder',
                'biaya_operasional' => 'Sedang',
                'kebutuhan_lahan'   => 'Besar',
                'kelebihan'         => 'Stabil, efisiensi tinggi untuk nitrogen, tahan kejutan beban',
                'kekurangan'        => 'Lahan luas, konsumsi energi sedang-tinggi',
            ],
            [
                'nama'              => 'Rotating Biological Contactor (RBC)',
                'nama_singkat'      => 'RBC',
                'tingkat'           => 'Sekunder',
                'biaya_operasional' => 'Rendah',
                'kebutuhan_lahan'   => 'Sedang',
                'kelebihan'         => 'Energi rendah, mudah dioperasikan, minim lumpur',
                'kekurangan'        => 'Sensitif suhu, kapasitas terbatas untuk beban tinggi',
            ],
            [
                'nama'              => 'Lumpur Aktif (Activated Sludge)',
                'nama_singkat'      => 'Lumpur Aktif',
                'tingkat'           => 'Sekunder',
                'biaya_operasional' => 'Sedang',
                'kebutuhan_lahan'   => 'Sedang',
                'kelebihan'         => 'Efisien untuk BOD/COD, teknologi sudah matang dan terbukti',
                'kekurangan'        => 'Produksi lumpur tinggi, memerlukan operator terampil',
            ],
            [
                'nama'              => 'Trickling Filter',
                'nama_singkat'      => 'Trickling',
                'tingkat'           => 'Sekunder',
                'biaya_operasional' => 'Rendah',
                'kebutuhan_lahan'   => 'Sedang',
                'kelebihan'         => 'Energi sangat rendah, konstruksi sederhana, biaya O&M murah',
                'kekurangan'        => 'Rawan penyumbatan (clogging), efisiensi COD sedang',
            ],
            [
                'nama'              => 'Anaerobic Digestion',
                'nama_singkat'      => 'Anaerobic',
                'tingkat'           => 'Primer',
                'biaya_operasional' => 'Rendah',
                'kebutuhan_lahan'   => 'Kecil',
                'kelebihan'         => 'Menghasilkan biogas (energi), cocok limbah organik tinggi, lumpur sedikit',
                'kekurangan'        => 'Efluen masih perlu pengolahan lanjut, waktu start-up lama',
            ],
            [
                'nama'              => 'Kolam Stabilisasi (Waste Stabilization Pond)',
                'nama_singkat'      => 'WSP',
                'tingkat'           => 'Primer',
                'biaya_operasional' => 'Rendah',
                'kebutuhan_lahan'   => 'Besar',
                'kelebihan'         => 'Biaya konstruksi dan operasi sangat murah, tidak perlu energi',
                'kekurangan'        => 'Membutuhkan lahan sangat luas, bergantung cuaca/sinar matahari',
            ],
            [
                'nama'              => 'Constructed Wetland',
                'nama_singkat'      => 'CW',
                'tingkat'           => 'Sekunder',
                'biaya_operasional' => 'Rendah',
                'kebutuhan_lahan'   => 'Besar',
                'kelebihan'         => 'Ramah lingkungan, biaya rendah, estetis, bisa sebagai habitat',
                'kekurangan'        => 'Membutuhkan lahan luas, efisiensi tergantung musim dan vegetasi',
            ],
        ];

        foreach ($data as $item) {
            Teknologi::create($item);
        }
    }
}
