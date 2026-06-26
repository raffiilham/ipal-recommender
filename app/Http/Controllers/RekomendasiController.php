<?php
// ============================================================
// FILE: app/Http/Controllers/RekomendasiController.php
// ============================================================
namespace App\Http\Controllers;

use App\Models\RiwayatRekomendasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RekomendasiController extends Controller
{
    public function index()
    {
        // Kedua role pakai view admin yang sudah ada
        return view('admin.rekomendasi');
    }


    public function proses(Request $request)
    {
        $request->validate([
            'bod_input' => 'required|numeric|min:0|max:10000',
            'cod_input' => 'required|numeric|min:0|max:50000',
            'tss_input' => 'required|numeric|min:0|max:10000',
            'ph'        => 'nullable|numeric|between:0,14',
            'debit'     => 'nullable|numeric|min:0|max:1000000',
        ], [
            'bod_input.required' => 'BOD wajib diisi.',
            'bod_input.numeric'  => 'BOD harus berupa angka.',
            'cod_input.required' => 'COD wajib diisi.',
            'cod_input.numeric'  => 'COD harus berupa angka.',
            'tss_input.required' => 'TSS wajib diisi.',
            'tss_input.numeric'  => 'TSS harus berupa angka.',
            'ph.between'         => 'pH harus antara 0 dan 14.',
        ]);

        $startTime = microtime(true);

        try {
            $response = Http::timeout(15)
                ->retry(2, 500)
                ->post(env('FLASK_API_URL', 'http://127.0.0.1:5000') . '/recommend', [
                    'bod'   => (float) $request->bod_input,
                    'cod'   => (float) $request->cod_input,
                    'tss'   => (float) $request->tss_input,
                    'ph'    => (float) ($request->ph ?? 7.0),
                    'debit' => (float) ($request->debit ?? 100),
                ]);

            if ($response->failed()) {
                return back()->withInput()
                    ->withErrors(['api' => 'Flask API merespons dengan error. Pastikan Flask sudah berjalan.']);
            }

            $data = $response->json();
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            return back()->withInput()
                ->withErrors(['api' => 'Tidak dapat terhubung ke Flask API. Jalankan: python app.py']);
        } catch (\Exception $e) {
            Log::error('Rekomendasi error', ['message' => $e->getMessage()]);
            return back()->withInput()
                ->withErrors(['api' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }

        $responseTime = round((microtime(true) - $startTime) * 1000, 2);
        $hasil        = $data['recommendations'] ?? [];

        if (!empty($hasil)) {
            RiwayatRekomendasi::create([
                'user_id'           => Auth::id(),
                'bod_input'         => $request->bod_input,
                'cod_input'         => $request->cod_input,
                'tss_input'         => $request->tss_input,
                'ph'                => $request->ph,
                'debit'             => $request->debit,
                'hasil_rekomendasi' => $hasil,
                'rekomendasi_utama' => $hasil[0]['teknologi'] ?? '-',
                'skor_utama'        => $hasil[0]['skor'] ?? 0,
                'response_time_ms'  => $responseTime,
            ]);
        }

        // Tampilkan view sesuai role
        $view = Auth::user()->isAdmin()
            ? 'admin.rekomendasi'
            : 'rekomendasi.index';

        return view('admin.rekomendasi', [
            'hasil'        => $hasil,
            'input'        => $request->all(),
            'responseTime' => $responseTime,
        ]);
    }
}
