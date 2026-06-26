<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SimilarityMatrix extends Model
{
    protected $table = 'similarity_matrices';

    protected $fillable = [
        'teknologi_a', 'teknologi_b', 'similarity_value', 'calculated_at',
    ];

    protected $casts = [
        'calculated_at' => 'datetime',
    ];
}