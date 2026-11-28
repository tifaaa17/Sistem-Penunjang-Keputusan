<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilPerhitungan extends Model
{
    protected $table = 'hasil_perhitungan';

    protected $fillable = [
        'murid_id',
        'nilai_akhir',
        'ranking',
        'kategori',
    ];

    public function murid()
    {
        return $this->belongsTo(Murid::class);
    }
}
