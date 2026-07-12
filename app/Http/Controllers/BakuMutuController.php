<?php

namespace App\Http\Controllers;

use App\Models\BakuMutuCheck;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class BakuMutuController extends Controller
{
    private array $bakuMutu = [
        'ph'               => ['min' => 6,    'max' => 9,    'satuan' => '-',          'nama' => 'pH'],
        'conductivity'     => ['min' => null, 'max' => null, 'satuan' => 'ms/m',       'nama' => 'Conductivity'],
        'tds'              => ['min' => null, 'max' => 2000, 'satuan' => 'mg/L',       'nama' => 'TDS'],
        'tss'              => ['min' => null, 'max' => 100,  'satuan' => 'mg/L',       'nama' => 'TSS'],
        'ts'               => ['min' => null, 'max' => null, 'satuan' => 'mg/L',       'nama' => 'TS'],
        'nh4_n'            => ['min' => null, 'max' => 75,   'satuan' => 'mg/L',       'nama' => 'NH4-N'],
        'cod'              => ['min' => null, 'max' => 300,  'satuan' => 'mg/L',       'nama' => 'COD'],
        'dissolved_oxygen' => ['min' => 2,    'max' => null, 'satuan' => 'mg/L',       'nama' => 'Dissolved Oxygen'],
        'total_nitrogen'   => ['min' => null, 'max' => 60,   'satuan' => 'mg/L',       'nama' => 'Total Nitrogen'],
        'po4_p'            => ['min' => null, 'max' => 2,    'satuan' => 'mg/L',       'nama' => 'PO4-P'],
        'alkalinity'       => ['min' => null, 'max' => null, 'satuan' => 'mg CaCO3/L', 'nama' => 'Alkalinity'],
        'no2_n'            => ['min' => null, 'max' => 1,    'satuan' => 'mg/L',       'nama' => 'NO2-N'],
        'no3_n'            => ['min' => null, 'max' => 20,   'satuan' => 'mg/L',       'nama' => 'NO3-N'],
    ];

    private array $rekomendasiMap = [
        'ph'               => ['tinggi' => 'pH terlalu tinggi (basa). Lakukan netralisasi dengan penambahan asam seperti H2SO4 atau CO2.', 'rendah' => 'pH terlalu rendah (asam). Lakukan netralisasi dengan penambahan kapur (Ca(OH)2) atau soda ash (Na2CO3).'],
        'tds'              => ['tinggi' => 'TDS melebihi baku mutu. Terapkan proses reverse osmosis (RO) atau electrodialysis.'],
        'tss'              => ['tinggi' => 'TSS melebihi baku mutu. Optimalkan proses sedimentasi dan filtrasi. Tambahkan koagulan (tawas/PAC).'],
        'nh4_n'            => ['tinggi' => 'Ammonium-Nitrogen terlalu tinggi. Terapkan proses nitrifikasi-denitrifikasi biologis.'],
        'cod'              => ['tinggi' => 'COD melebihi baku mutu. Tingkatkan efisiensi pengolahan biologis (aerasi). Tambahkan proses AOP.'],
        'dissolved_oxygen' => ['rendah' => 'Dissolved Oxygen terlalu rendah. Tingkatkan aerasi pada unit pengolahan biologis.'],
        'total_nitrogen'   => ['tinggi' => 'Total Nitrogen melebihi baku mutu. Optimalkan proses nitrifikasi-denitrifikasi.'],
        'po4_p'            => ['tinggi' => 'Fosfat melebihi baku mutu. Terapkan presipitasi kimia dengan FeCl3 atau kapur.'],
        'no2_n'            => ['tinggi' => 'NO2-N melebihi baku mutu. Periksa kondisi aerasi dan konsentrasi DO.'],
        'no3_n'            => ['tinggi' => 'NO3-N melebihi baku mutu. Terapkan proses denitrifikasi dengan sumber karbon.'],
    ];

    public function index()
    {
        $view = Auth::user()->isAdmin() ? 'admin.bakumutu' : 'bakumutu.index';
        return view($view);
    }

    public function proses(Request $request)
    {
        $request->validate([
            'ph' => 'nullable|numeric|between:0,14',
            'conductivity' => 'nullable|numeric|min:0',
            'tds' => 'nullable|numeric|min:0',
            'tss' => 'nullable|numeric|min:0',
            'ts' => 'nullable|numeric|min:0',
            'nh4_n' => 'nullable|numeric|min:0',
            'cod' => 'nullable|numeric|min:0',
            'dissolved_oxygen' => 'nullable|numeric|min:0',
            'total_nitrogen' => 'nullable|numeric|min:0',
            'po4_p' => 'nullable|numeric|min:0',
            'alkalinity' => 'nullable|numeric|min:0',
            'no2_n' => 'nullable|numeric|min:0',
            'no3_n' => 'nullable|numeric|min:0',
        ]);

        $hasilEvaluasi = [];
        $rekomendasi   = [];
        $memenuhi      = 0;
        $tidakMemenuhi = 0;

        foreach ($this->bakuMutu as $key => $standar) {
            $nilai = $request->input($key);
            if ($nilai === null || $nilai === '') {
                $hasilEvaluasi[$key] = ['nama' => $standar['nama'], 'satuan' => $standar['satuan'], 'nilai' => null, 'min' => $standar['min'], 'max' => $standar['max'], 'status' => 'tidak_diisi', 'label' => 'Tidak Diisi'];
                continue;
            }
            $nilai = (float) $nilai;
            $status = 'memenuhi';
            $alasan = '';
            if ($standar['max'] !== null && $nilai > $standar['max']) {
                $status = 'tidak_memenuhi';
                $alasan = 'tinggi';
            }
            if ($standar['min'] !== null && $nilai < $standar['min']) {
                $status = 'tidak_memenuhi';
                $alasan = 'rendah';
            }
            if ($standar['min'] === null && $standar['max'] === null) {
                $status = 'monitoring';
            }
            $hasilEvaluasi[$key] = ['nama' => $standar['nama'], 'satuan' => $standar['satuan'], 'nilai' => $nilai, 'min' => $standar['min'], 'max' => $standar['max'], 'status' => $status, 'label' => match ($status) {
                'memenuhi' => 'Memenuhi',
                'tidak_memenuhi' => 'Tidak Memenuhi',
                'monitoring' => 'Monitoring',
                default => '-'
            }];
            if ($status === 'memenuhi' || $status === 'monitoring') {
                $memenuhi++;
            } elseif ($status === 'tidak_memenuhi') {
                $tidakMemenuhi++;
                if (isset($this->rekomendasiMap[$key][$alasan])) {
                    $rekomendasi[] = ['parameter' => $standar['nama'], 'nilai' => $nilai, 'satuan' => $standar['satuan'], 'masalah' => $alasan === 'tinggi' ? 'Melebihi batas maksimum (' . $standar['max'] . ' ' . $standar['satuan'] . ')' : 'Di bawah batas minimum (' . $standar['min'] . ' ' . $standar['satuan'] . ')', 'rekomendasi' => $this->rekomendasiMap[$key][$alasan]];
                }
            }
        }

        $semuaMemenuhi = $tidakMemenuhi === 0;
        BakuMutuCheck::create(['user_id' => Auth::id(), 'ph' => $request->ph, 'conductivity' => $request->conductivity, 'tds' => $request->tds, 'tss' => $request->tss, 'ts' => $request->ts, 'nh4_n' => $request->nh4_n, 'cod' => $request->cod, 'dissolved_oxygen' => $request->dissolved_oxygen, 'total_nitrogen' => $request->total_nitrogen, 'po4_p' => $request->po4_p, 'alkalinity' => $request->alkalinity, 'no2_n' => $request->no2_n, 'no3_n' => $request->no3_n, 'hasil_evaluasi' => $hasilEvaluasi, 'parameter_memenuhi' => $memenuhi, 'parameter_tidak' => $tidakMemenuhi, 'semua_memenuhi' => $semuaMemenuhi, 'rekomendasi' => $rekomendasi]);

        $view = Auth::user()->isAdmin() ? 'admin.bakumutu' : 'bakumutu.index';
        return view($view, compact('hasilEvaluasi', 'rekomendasi', 'memenuhi', 'tidakMemenuhi', 'semuaMemenuhi'));
    }

    public function riwayat()
    {
        $riwayat = BakuMutuCheck::where('user_id', Auth::id())->latest()->paginate(15);
        $view = Auth::user()->isAdmin() ? 'admin.bakumutu-riwayat' : 'bakumutu.riwayat';
        return view($view, compact('riwayat'));
    }

    public function destroy(BakuMutuCheck $bakuMutuCheck)
    {
        if ($bakuMutuCheck->user_id !== Auth::id()) abort(403);
        $bakuMutuCheck->delete();
        return back()->with('success', 'Riwayat berhasil dihapus.');
    }

    /**
     * Generate narasi AI menggunakan OpenRouter (gratis)
     * Model gratis lain yang bisa dicoba kalau model ini sedang penuh/limit:
     * - deepseek/deepseek-r1:free
     * - qwen/qwen3-coder:free
     * - openai/gpt-oss-20b:free
     * Cek daftar terbaru di https://openrouter.ai/models?max_price=0
     */
    public function generateNarasi(Request $request)
{
    $rekomendasi   = $request->input('rekomendasi', []);
    $memenuhi      = (int) $request->input('memenuhi', 0);
    $tidakMemenuhi = (int) $request->input('tidak_memenuhi', 0);
    $tanggal       = $request->input('tanggal', '');
    $semuaMemenuhi = $tidakMemenuhi === 0;

    $daftarMasalah = '';
    if (!empty($rekomendasi)) {
        foreach ($rekomendasi as $i => $rek) {
            $daftarMasalah .= ($i + 1) . ". {$rek['parameter']}: {$rek['nilai']} {$rek['satuan']} — {$rek['masalah']}\n";
        }
    }

    if ($semuaMemenuhi) {
        $konteks = "Hasil evaluasi pada {$tanggal}: seluruh {$memenuhi} parameter MEMENUHI baku mutu Permen LHK No. 59 Tahun 2016.";
    } else {
        $konteks = "Hasil evaluasi pada {$tanggal}:\n"
            . "- Parameter memenuhi baku mutu: {$memenuhi}\n"
            . "- Parameter TIDAK memenuhi: {$tidakMemenuhi}\n"
            . "- Detail parameter bermasalah:\n{$daftarMasalah}";
    }

    $prompt = "Kamu adalah ahli pengolahan air limbah dan lingkungan hidup di TPA Supit Urang Kota Malang. "
        . "Berdasarkan data evaluasi kualitas air lindi berikut:\n\n{$konteks}\n\n"
        . "Buat AI Executive Summary Report dalam format JSON (HANYA JSON mentah, tanpa markdown backtick, tanpa teks lain) "
        . "dengan struktur persis seperti ini:\n"
        . "{\n"
        . "  \"kesimpulan\": \"[2-3 kalimat ringkasan kondisi keseluruhan, status kepatuhan baku mutu, dan dampak umum terhadap lingkungan]\",\n"
        . "  \"parameter_bermasalah\": [\n"
        . "    \"[Nama Parameter] dengan nilai [X] [satuan] melebihi baku mutu [Y] — [dampak spesifik pada lingkungan/kesehatan]\"\n"
        . "  ],\n"
        . "  \"rekomendasi\": [\n"
        . "    \"[Tindakan prioritas konkret pertama yang harus dilakukan]\",\n"
        . "    \"[Tindakan prioritas konkret kedua]\",\n"
        . "    \"[Tindakan prioritas konkret ketiga]\"\n"
        . "  ]\n"
        . "}\n\n"
        . "Aturan wajib: "
        . "Jika semua parameter memenuhi baku mutu, isi parameter_bermasalah dengan array kosong [] dan tetap berikan 3 rekomendasi preventif. "
        . "Gunakan Bahasa Indonesia yang profesional dan mudah dipahami pengelola TPA. "
        . "Output HANYA JSON, tidak ada kalimat pembuka atau penutup sama sekali.";

    $apiKey = env('OPENROUTER_API_KEY');
    if (!$apiKey) {
        return response()->json(['error' => 'OPENROUTER_API_KEY belum dikonfigurasi di file .env'], 500);
    }

    $models = [
        'openai/gpt-oss-20b:free',
        'openai/gpt-oss-120b:free',
        'meta-llama/llama-3.3-70b-instruct:free',
        'openrouter/free',
    ];

    $response  = null;
    $lastError = '';
    $usedModel = '';

    foreach ($models as $model) {
        try {
            $response = Http::withHeaders([
                'Content-Type'  => 'application/json',
                'Authorization' => 'Bearer ' . $apiKey,
                'HTTP-Referer'  => env('APP_URL', 'http://localhost'),
                'X-Title'       => 'IPAL Recommender',
            ])->timeout(30)->post(
                'https://openrouter.ai/api/v1/chat/completions',
                [
                    'model'    => $model,
                    'messages' => [
                        [
                            'role'    => 'system',
                            'content' => 'You are a JSON API. Output ONLY valid JSON. No thinking process, no explanation, no markdown backticks, no preamble. Start your response directly with { and end with }.',
                        ],
                        ['role' => 'user', 'content' => $prompt],
                    ],
                    'max_tokens'  => 600,
                    'temperature' => 0.7,
                ]
            );

            if (in_array($response->status(), [429, 503, 404])) {
                \Log::warning("Model {$model} unavailable ({$response->status()}), trying next...");
                $lastError = $response->body();
                $response  = null;
                continue;
            }

            if ($response->failed()) {
                \Log::error('OpenRouter API Error', ['model' => $model, 'status' => $response->status(), 'body' => $response->body()]);
                return response()->json(['error' => "OpenRouter error {$response->status()}: {$response->body()}"], 500);
            }

            $usedModel = $model;
            break;

        } catch (\Exception $e) {
            \Log::error('OpenRouter Connection Error', ['model' => $model, 'message' => $e->getMessage()]);
            $lastError = $e->getMessage();
            $response  = null;
        }
    }

    if (!$response) {
        return response()->json([
            'error' => 'Semua model AI sedang kelebihan beban. Coba lagi dalam beberapa menit.',
        ], 503);
    }

    // Parse response
    $raw = $response->json('choices.0.message.content') ?? '';

    // Ekstrak blok JSON pertama (bypass chain-of-thought reasoning model)
    preg_match('/\{[\s\S]*\}/m', $raw, $matches);
    $jsonStr = isset($matches[0]) ? $matches[0] : $raw;
    $jsonStr = trim(preg_replace('/\*+/', '', $jsonStr));

    $parsed = json_decode($jsonStr, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        \Log::warning('JSON parse failed, fallback plain', ['model' => $usedModel, 'raw' => $raw]);
        return response()->json(['format' => 'plain', 'narasi' => trim($raw)]);
    }

    // ✅ Return yang hilang — ini penyebab utama error
    return response()->json([
        'format'               => 'structured',
        'kesimpulan'           => $parsed['kesimpulan']           ?? '',
        'parameter_bermasalah' => $parsed['parameter_bermasalah'] ?? [],
        'rekomendasi'          => $parsed['rekomendasi']          ?? [],
    ]);
}
}
