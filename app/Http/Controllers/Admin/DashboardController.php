<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Wwtp;
use App\Models\Teknologi;
use App\Models\RiwayatRekomendasi;
use App\Models\BakuMutuCheck;
use App\Models\SimilarityMatrix;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ── Data grafik riwayat rekomendasi (30 hari terakhir) ──
        $rekomendasiChart = RiwayatRekomendasi::selectRaw(
            'DATE(created_at) as tanggal, COUNT(*) as total'
        )
            ->where('created_at', '>=', now()->subDays(29))
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get()
            ->keyBy('tanggal');

        // ── Data grafik baku mutu (30 hari terakhir) ──
        $bakuMutuChart = BakuMutuCheck::selectRaw(
            'DATE(created_at) as tanggal,
                 SUM(CASE WHEN semua_memenuhi = 1 THEN 1 ELSE 0 END) as memenuhi,
                 SUM(CASE WHEN semua_memenuhi = 0 THEN 1 ELSE 0 END) as tidak_memenuhi'
        )
            ->where('created_at', '>=', now()->subDays(29))
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get()
            ->keyBy('tanggal');

        // Buat array 30 hari lengkap
        $labels       = [];
        $dataRek      = [];
        $dataBakuOk   = [];
        $dataBakuFail = [];

        for ($i = 29; $i >= 0; $i--) {
            $tgl    = now()->subDays($i)->format('Y-m-d');
            $label  = now()->subDays($i)->format('d M');

            $labels[]       = $label;
            $dataRek[]      = $rekomendasiChart[$tgl]->total ?? 0;
            $dataBakuOk[]   = $bakuMutuChart[$tgl]->memenuhi ?? 0;
            $dataBakuFail[] = $bakuMutuChart[$tgl]->tidak_memenuhi ?? 0;
        }

        // Stats ringkas
        $stats = [
            'total_rekomendasi' => RiwayatRekomendasi::count(),
            'total_baku_mutu'   => BakuMutuCheck::count(),
            'baku_mutu_ok'      => BakuMutuCheck::where('semua_memenuhi', true)->count(),
            'baku_mutu_fail'    => BakuMutuCheck::where('semua_memenuhi', false)->count(),
            'lastCalc'          => SimilarityMatrix::latest('calculated_at')->value('calculated_at'),
        ];

        return view('admin.dashboard', compact(
            'labels',
            'dataRek',
            'dataBakuOk',
            'dataBakuFail',
            'stats'
        ));
    }
}
