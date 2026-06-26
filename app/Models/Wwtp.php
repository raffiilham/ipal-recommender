<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wwtp extends Model
{
    protected $fillable = [
        'wwtp_id', 'teknologi_id',
        'bod_input', 'cod_input', 'tss_input', 'ph', 'debit',
        'bod_output', 'cod_output', 'tss_output',
        'bod_reduction_pct', 'cod_reduction_pct', 'tss_reduction_pct',
        'rating',
    ];

    public function teknologi()
    {
        return $this->belongsTo(Teknologi::class);
    }

    /**
     * Hitung rating otomatis berdasarkan efektivitas reduksi BOD.
     * Sesuai Permen LHK P.68/2016 (baku mutu BOD = 30 mg/L).
     */
    public static function hitungRating(float $bodIn, float $bodOut): int
    {
        if ($bodIn <= 0) return 1;

        $efektivitas = (($bodIn - $bodOut) / $bodIn) * 100;

        return match (true) {
            $efektivitas >= 95 => 5,
            $efektivitas >= 85 => 4,
            $efektivitas >= 70 => 3,
            $efektivitas >= 50 => 2,
            default            => 1,
        };
    }
}