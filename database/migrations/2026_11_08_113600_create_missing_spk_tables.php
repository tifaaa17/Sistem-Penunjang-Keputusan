<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('murid')) {
            Schema::create('murid', function (Blueprint $table) {
                $table->id();
                $table->string('nis')->unique();
                $table->string('nama');
                $table->string('jenis_kelamin', 20)->nullable();
                $table->string('kelas')->nullable();
                $table->text('keterangan')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('kriteria')) {
            Schema::create('kriteria', function (Blueprint $table) {
                $table->id();
                $table->string('kode', 10)->unique();
                $table->string('nama');
                $table->enum('atribut', ['benefit', 'cost']);
                $table->decimal('bobot', 5, 2);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('subkriteria')) {
            Schema::create('subkriteria', function (Blueprint $table) {
                $table->id();
                $table->foreignId('kriteria_id')
                    ->constrained('kriteria')
                    ->cascadeOnDelete();
                $table->unsignedTinyInteger('nilai');
                $table->string('keterangan');
                $table->timestamps();
                $table->unique(['kriteria_id', 'nilai']);
            });
        }

        if (!Schema::hasTable('penilaian')) {
            Schema::create('penilaian', function (Blueprint $table) {
                $table->id();
                $table->foreignId('murid_id')
                    ->constrained('murid')
                    ->cascadeOnDelete();
                $table->foreignId('kriteria_id')
                    ->constrained('kriteria')
                    ->cascadeOnDelete();
                $table->unsignedTinyInteger('nilai');
                $table->timestamps();
                $table->unique(['murid_id', 'kriteria_id']);
            });
        }

        if (!Schema::hasTable('hasil_perhitungan')) {
            Schema::create('hasil_perhitungan', function (Blueprint $table) {
                $table->id();
                $table->foreignId('murid_id')
                    ->constrained('murid')
                    ->cascadeOnDelete();
                $table->decimal('nilai_akhir', 10, 4);
                $table->unsignedInteger('ranking');
                $table->string('kategori', 50);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        // Tidak menghapus tabel agar data tidak hilang.
    }
};