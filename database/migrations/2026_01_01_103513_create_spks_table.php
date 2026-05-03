<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('spks', function (Blueprint $table) {
            $table->id();

            // Relasi ke pelamar
            $table->unsignedBigInteger('pelamar_id');

            // Dokumen SPK
            $table->string('nomor_spk');
            $table->date('tanggal_spk');

            // Data Pribadi
            $table->string('nik_ktp');
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->string('pendidikan');

            // Data Tambahan
            $table->string('agama');
            $table->string('status_perkawinan');
            $table->string('ibu_kandung');

            // Data Kerja
            $table->string('afdeling');
            $table->date('tanggal_masuk_kerja');
            $table->string('rekening_bni')->nullable();

            $table->timestamps();

            // Foreign key
            $table->foreign('pelamar_id')
                  ->references('id')
                  ->on('pelamars')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spks');
    }
};
