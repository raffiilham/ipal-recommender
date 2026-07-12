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

    /**
     * Generate alasan AI kenapa teknologi tertentu direkomendasikan.
     * Dipanggil otomatis via JS (fetch) begitu halaman hasil rekomendasi render,
     * bukan lewat tombol manual.
     */
    public function generateAlasan(Request $request)
    {
        $input = $request->input('input', []);
        $hasil = $request->input('hasil', []);

        if (empty($hasil)) {
            return response()->json(['error' => 'Data hasil rekomendasi tidak ditemukan.'], 422);
        }

        $bod   = $input['bod_input'] ?? 0;
        $cod   = $input['cod_input'] ?? 0;
        $tss   = $input['tss_input'] ?? 0;
        $ph    = $input['ph'] ?? 7.0;
        $debit = $input['debit'] ?? 100;

        $daftarTeknologi = '';
        foreach ($hasil as $i => $item) {
            $rank = $i + 1;
            $daftarTeknologi .= "{$rank}. {$item['teknologi']} — skor {$item['skor']}/5, tingkat {$item['tingkat']}, biaya {$item['biaya']}\n";
        }

        $teknologiUtama = $hasil[0]['teknologi'] ?? '-';

        $prompt = "Kamu adalah ahli pengolahan air limbah (WWTP) yang menjelaskan hasil sistem rekomendasi berbasis IBCF-kNN.\n\n"
            . "Parameter limbah input:\n"
            . "- BOD: {$bod} mg/L\n"
            . "- COD: {$cod} mg/L\n"
            . "- TSS: {$tss} mg/L\n"
            . "- pH: {$ph}\n"
            . "- Debit: {$debit} m3/hari\n\n"
            . "Hasil ranking sistem (berdasarkan kemiripan dengan data historis WWTP):\n{$daftarTeknologi}\n"
            . "Teknologi #1 ({$teknologiUtama}) adalah rekomendasi utama sistem.\n\n"
            . "Jelaskan kenapa {$teknologiUtama} paling cocok untuk karakteristik limbah ini dibanding 2 opsi lain. "
            . "Pertimbangkan konsentrasi BOD/COD/TSS, kapasitas (debit), dan karakteristik teknis tiap teknologi "
            . "(MBR: filtrasi membran, presisi tinggi, biaya tinggi; SBR: batch, fleksibel, biaya sedang; "
            . "Lumpur Aktif: konvensional, matang, biaya sedang).\n\n"
            . "Output HANYA JSON valid ini, tanpa teks lain:\n"
            . "{\n"
            . "  \"kesimpulan\": \"[2-3 kalimat kenapa teknologi ini terpilih]\",\n"
            . "  \"keunggulan\": [\"[poin 1]\", \"[poin 2]\", \"[poin 3]\"],\n"
            . "  \"pertimbangan\": [\"[catatan operasional/biaya 1]\", \"[catatan 2]\"]\n"
            . "}\n"
            . "Bahasa Indonesia profesional, teknis tapi mudah dipahami. Output JSON saja.";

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
                        'max_tokens'  => 1200,
                        'temperature' => 0.7,
                    ]
                );

                if (in_array($response->status(), [429, 503, 404])) {
                    \Log::warning("Model {$model} unavailable ({$response->status()}), trying next...");
                    $response = null;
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
                $response = null;
            }
        }

        if (!$response) {
            return response()->json([
                'error' => 'Semua model AI sedang kelebihan beban. Coba lagi dalam beberapa menit.',
            ], 503);
        }

        $raw = $response->json('choices.0.message.content') ?? '';

        preg_match('/\{[\s\S]*\}/m', $raw, $matches);
        $jsonStr = isset($matches[0]) ? $matches[0] : $raw;
        $jsonStr = trim(preg_replace('/\*+/', '', $jsonStr));

        $parsed = json_decode($jsonStr, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            \Log::warning('JSON parse failed, fallback plain', ['model' => $usedModel, 'raw' => $raw]);
            return response()->json(['format' => 'plain', 'narasi' => trim($raw)]);
        }

        return response()->json([
            'format'       => 'structured',
            'kesimpulan'   => $parsed['kesimpulan']   ?? '',
            'keunggulan'   => $parsed['keunggulan']   ?? [],
            'pertimbangan' => $parsed['pertimbangan'] ?? [],
        ]);
    }
}
