<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teknologi extends Model
{
    protected $fillable = [
        'nama', 'nama_singkat', 'tingkat',
        'biaya_operasional', 'kebutuhan_lahan',
        'kelebihan', 'kekurangan', 'aktif',
    ];

    protected $casts = ['aktif' => 'boolean'];

    public function wwtps()
    {
        return $this->hasMany(Wwtp::class);
    }

    public function avgRating(): float
    {
        return round((float) $this->wwtps()->avg('rating'), 2);
    }

    public function jumlahData(): int
    {
        return $this->wwtps()->count();
    }
}