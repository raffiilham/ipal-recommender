<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teknologi;
use Illuminate\Http\Request;

class TeknologiController extends Controller
{
    public function index()
    {
        $teknologis = Teknologi::withCount('wwtps')
            ->orderBy('tingkat')
            ->orderBy('nama')
            ->get();

        return view('admin.teknologi.index', compact('teknologis'));
    }

    public function create()
    {
        return view('admin.teknologi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'              => 'required|string|max:100|unique:teknologis,nama',
            'nama_singkat'      => 'nullable|string|max:30',
            'tingkat'           => 'required|in:Primer,Sekunder,Tersier',
            'biaya_operasional' => 'required|in:Rendah,Sedang,Tinggi',
            'kebutuhan_lahan'   => 'required|in:Kecil,Sedang,Besar',
            'kelebihan'         => 'nullable|string',
            'kekurangan'        => 'nullable|string',
        ], [
            'nama.unique' => 'Nama teknologi sudah ada.',
        ]);

        $teknologi = Teknologi::create($request->all());

        return redirect()->route('admin.teknologi.index')
            ->with('success', "Teknologi \"{$teknologi->nama}\" berhasil ditambahkan.");
    }

    public function edit(Teknologi $teknologi)
    {
        return view('admin.teknologi.edit', compact('teknologi'));
    }

    public function update(Request $request, Teknologi $teknologi)
    {
        $request->validate([
            'nama'              => "required|string|max:100|unique:teknologis,nama,{$teknologi->id}",
            'nama_singkat'      => 'nullable|string|max:30',
            'tingkat'           => 'required|in:Primer,Sekunder,Tersier',
            'biaya_operasional' => 'required|in:Rendah,Sedang,Tinggi',
            'kebutuhan_lahan'   => 'required|in:Kecil,Sedang,Besar',
            'kelebihan'         => 'nullable|string',
            'kekurangan'        => 'nullable|string',
        ]);

        $teknologi->update($request->all());

        return redirect()->route('admin.teknologi.index')
            ->with('success', "Teknologi \"{$teknologi->nama}\" berhasil diperbarui.");
    }

    public function destroy(Teknologi $teknologi)
    {
        if ($teknologi->wwtps()->count() > 0) {
            return back()->withErrors(['delete' => "Tidak bisa menghapus: teknologi ini masih digunakan di {$teknologi->wwtps()->count()} data WWTP."]);
        }

        $nama = $teknologi->nama;
        $teknologi->delete();

        return back()->with('success', "Teknologi \"{$nama}\" berhasil dihapus.");
    }
}
