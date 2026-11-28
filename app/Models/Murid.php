<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Murid extends Model
{
    protected $table = 'murid';

    protected $fillable = [
        'nis',
        'nama',
        'jenis_kelamin',
        'kelas',
        'keterangan',
    ];

    public function penilaian()
    {
        return $this->hasMany(Penilaian::class);
    }

    public function hasil()
    {
        return $this->hasMany(HasilPerhitungan::class);
    }
}
