<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Kriteria;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@slbtriasih.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('admin123'),
            ]
        );

        $data = [
            ['kode' => 'C1', 'nama' => 'Ketenangan dan Adaptasi', 'atribut' => 'benefit', 'bobot' => 0.35],
            ['kode' => 'C2', 'nama' => 'Kemandirian Dasar', 'atribut' => 'benefit', 'bobot' => 0.25],
            ['kode' => 'C3', 'nama' => 'Perkembangan Motorik', 'atribut' => 'benefit', 'bobot' => 0.18],
            ['kode' => 'C4', 'nama' => 'Kemampuan Komunikasi', 'atribut' => 'benefit', 'bobot' => 0.12],
            ['kode' => 'C5', 'nama' => 'Tingkat Kesulitan Memahami Instruksi', 'atribut' => 'cost', 'bobot' => 0.10],
        ];

        foreach ($data as $item) {
            Kriteria::updateOrCreate(
                ['kode' => $item['kode']],
                $item
            );
        }
    }
}
