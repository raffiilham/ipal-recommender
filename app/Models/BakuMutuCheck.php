<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BakuMutuCheck extends Model
{
    protected $table = 'baku_mutu_checks';

    protected $fillable = [
        'user_id',
        'ph',
        'conductivity',
        'tds',
        'tss',
        'ts',
        'nh4_n',
        'cod',
        'dissolved_oxygen',
        'total_nitrogen',
        'po4_p',
        'alkalinity',
        'no2_n',
        'no3_n',
        'hasil_evaluasi',
        'parameter_memenuhi',
        'parameter_tidak',
        'semua_memenuhi',
        'rekomendasi',
    ];

    protected $casts = [
        'hasil_evaluasi' => 'array',
        'rekomendasi'    => 'array',
        'semua_memenuhi' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
