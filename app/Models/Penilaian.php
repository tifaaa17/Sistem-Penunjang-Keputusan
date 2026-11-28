<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penilaian extends Model
{
    protected $table = 'penilaian';

    protected $fillable = [
        'murid_id',
        'kriteria_id',
        'nilai',
    ];

    public function murid()
    {
        return $this->belongsTo(Murid::class);
    }

    public function kriteria()
    {
        return $this->belongsTo(Kriteria::class);
    }
}
