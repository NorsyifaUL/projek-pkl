<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('lowongans', function (Blueprint $table) {
        $table->id();
        $table->string('judul');
        $table->string('departemen');
        $table->text('deskripsi');
        $table->date('tanggal_dibuka');
        $table->date('tanggal_ditutup')->nullable();
        $table->string('status'); // dibuka / ditutup
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lowongans');
    }
};
