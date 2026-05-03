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
    Schema::create('pelamars', function (Blueprint $table) {
    $table->id();
    $table->string('nama');
    $table->integer('umur')->nullable();
    $table->string('jabatan')->nullable();
    $table->string('estate')->nullable(); // 🔥 INI KUNCINYA
    $table->string('status')->nullable();
    $table->timestamps();
    $table->foreign('lowongan_id')->references('id')->on('lowongans')->onDelete('cascade');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pelamars');
    }
};
