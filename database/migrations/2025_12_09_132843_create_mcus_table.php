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
    Schema::create('mcus', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('pelamar_id');
        $table->date('tanggal_mcu');
        $table->string('hasil'); // lulus / tidak lulus
        $table->text('catatan')->nullable();
        $table->timestamps();

        $table->foreign('pelamar_id')->references('id')->on('pelamars')->onDelete('cascade');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mcus');
    }
};
