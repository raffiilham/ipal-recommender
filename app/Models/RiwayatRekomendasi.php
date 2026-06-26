<?php
// ── app/Models/RiwayatRekomendasi.php ───────────────────────
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatRekomendasi extends Model
{
    protected $table = 'riwayat_rekomendasis';

    protected $fillable = [
        'user_id', 'bod_input', 'cod_input', 'tss_input', 'ph', 'debit',
        'hasil_rekomendasi', 'rekomendasi_utama', 'skor_utama', 'response_time_ms',
    ];

    protected $casts = [
        'hasil_rekomendasi' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}