<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SimilarityMatrix;
use Illuminate\Support\Facades\Http;

class SimilarityController extends Controller
{
    public function index()
    {
        $matrices   = \App\Models\SimilarityMatrix::all()->groupBy('teknologi_a');
        $teknologis = \App\Models\SimilarityMatrix::distinct()->orderBy('teknologi_a')->pluck('teknologi_a');
        $lastCalc   = \App\Models\SimilarityMatrix::latest('calculated_at')->value('calculated_at');

        return view('admin.similarity.index', compact('matrices', 'teknologis', 'lastCalc'));
    }

    public function recalculate()
    {
        try {
            $response = Http::timeout(30)->post(env('FLASK_API_URL') . '/recalculate');

            if ($response->successful()) {
                $data = $response->json();

                // Simpan hasil ke DB
                SimilarityMatrix::truncate();
                foreach ($data['similarity_matrix'] ?? [] as $tekA => $row) {
                    foreach ($row as $tekB => $val) {
                        SimilarityMatrix::create([
                            'teknologi_a'      => $tekA,
                            'teknologi_b'      => $tekB,
                            'similarity_value' => $val,
                            'calculated_at'    => now(),
                        ]);
                    }
                }

                return back()->with('success', 'Similarity matrix berhasil dihitung ulang.');
            }
        } catch (\Exception $e) {
            return back()->withErrors(['api' => 'Gagal: ' . $e->getMessage()]);
        }

        return back()->withErrors(['api' => 'Flask API tidak merespons.']);
    }
}
