<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Wwtp;
use App\Models\Teknologi;
use Illuminate\Http\Request;

class DatasetController extends Controller
{
    public function index(Request $request)
    {
        $query = Wwtp::with('teknologi');

        if ($request->search) {
            $query->where('wwtp_id', 'like', '%' . $request->search . '%');
        }

        if ($request->teknologi_id) {
            $query->where('teknologi_id', $request->teknologi_id);
        }

        $wwtps      = $query->latest()->paginate(20);
        $teknologis = Teknologi::where('aktif', true)->get();

        // Variabel untuk stats di view
        $totalWwtp   = Wwtp::distinct('wwtp_id')->count('wwtp_id');
        $totalRating = Wwtp::count();
        $totalTek    = Teknologi::where('aktif', true)->count();
        $maxPossible = $totalWwtp * $totalTek;
        $sparsity    = $maxPossible > 0
            ? round((1 - $totalRating / $maxPossible) * 100, 1) . '%'
            : '0%';

        return view('admin.dataset.index', compact(
            'wwtps',
            'teknologis',
            'totalWwtp',
            'totalRating',
            'totalTek',
            'sparsity'
        ));
    }

    public function create()
    {
        $teknologis = Teknologi::where('aktif', true)->get();
        return view('admin.dataset.create', compact('teknologis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'wwtp_id'      => 'required|string',
            'teknologi_id' => 'required|exists:teknologis,id',
            'bod_input'    => 'required|numeric',
            'cod_input'    => 'required|numeric',
            'tss_input'    => 'required|numeric',
            'bod_output'   => 'required|numeric',
            'cod_output'   => 'required|numeric',
            'tss_output'   => 'required|numeric',
        ]);

        $bodRed = round((($request->bod_input - $request->bod_output) / $request->bod_input) * 100, 2);
        $codRed = round((($request->cod_input - $request->cod_output) / $request->cod_input) * 100, 2);
        $tssRed = round((($request->tss_input - $request->tss_output) / $request->tss_input) * 100, 2);
        $rating = Wwtp::hitungRating($request->bod_input, $request->bod_output);

        Wwtp::create(array_merge($request->all(), [
            'bod_reduction_pct' => $bodRed,
            'cod_reduction_pct' => $codRed,
            'tss_reduction_pct' => $tssRed,
            'rating'            => $rating,
        ]));

        return redirect()->route('admin.dataset.index')
            ->with('success', 'Data WWTP berhasil ditambahkan. Rating dihitung otomatis: ' . $rating);
    }

    public function destroy(Wwtp $wwtp)
    {
        $wwtp->delete();
        return back()->with('success', 'Data berhasil dihapus.');
    }

    public function uploadCsv(Request $request)
    {
        $request->validate(['csv_file' => 'required|file|mimes:csv,txt']);

        $path   = $request->file('csv_file')->getRealPath();
        $handle = fopen($path, 'r');
        fgetcsv($handle); // skip header

        $teknologiCache = [];
        $imported = 0;

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) < 13) continue;

            [
                $wwtp_id,
                $tek_nama,
                $bod_in,
                $cod_in,
                $tss_in,
                $ph,
                $debit,
                $bod_out,
                $cod_out,
                $tss_out,
                $bod_red,
                $cod_red,
                $tss_red,
                $rating
            ] = array_pad($row, 14, null);

            if (!isset($teknologiCache[$tek_nama])) {
                $tek = Teknologi::where('nama', 'like', '%' . $tek_nama . '%')->first();
                $teknologiCache[$tek_nama] = $tek?->id;
            }

            if (!$teknologiCache[$tek_nama]) continue;

            Wwtp::updateOrCreate(
                ['wwtp_id' => $wwtp_id, 'teknologi_id' => $teknologiCache[$tek_nama]],
                [
                    'bod_input' => $bod_in,
                    'cod_input' => $cod_in,
                    'tss_input' => $tss_in,
                    'ph' => $ph,
                    'debit' => $debit,
                    'bod_output' => $bod_out,
                    'cod_output' => $cod_out,
                    'tss_output' => $tss_out,
                    'bod_reduction_pct' => $bod_red,
                    'cod_reduction_pct' => $cod_red,
                    'tss_reduction_pct' => $tss_red,
                    'rating' => (int) $rating,
                ]
            );
            $imported++;
        }
        fclose($handle);

        return back()->with('success', "Berhasil import $imported baris data.");
    }
}
