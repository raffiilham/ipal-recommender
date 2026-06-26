<?php
//============================================================
// FILE: app/Http/Controllers/RiwayatController.php
// ============================================================
namespace App\Http\Controllers;

use App\Models\RiwayatRekomendasi;
use Illuminate\Support\Facades\Auth;

class RiwayatController extends Controller
{
    public function index()
    {
        $riwayat = RiwayatRekomendasi::where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        // Tampilkan view sesuai role
        $view = Auth::user()->isAdmin()
            ? 'admin.riwayat'
            : 'riwayat.index';

        return view($view, compact('riwayat'));
    }

    public function destroy(RiwayatRekomendasi $riwayat)
    {
        if ($riwayat->user_id !== Auth::id()) {
            abort(403);
        }
        $riwayat->delete();
        return back()->with('success', 'Riwayat berhasil dihapus.');
    }
}
