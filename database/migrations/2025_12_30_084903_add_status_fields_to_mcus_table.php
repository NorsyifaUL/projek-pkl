<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('mcus', function (Blueprint $table) {
            $table->string('status_kesehatan')->default('Menunggu')->after('tanggal_mcu');
            $table->string('file_hasil_mcu')->nullable()->after('catatan');
        });
    }

    public function down(): void
    {
        Schema::table('mcus', function (Blueprint $table) {
            $table->dropColumn([
                'status_kesehatan',
                 'file_hasil_mcu'
            ]);
        });
    }
};
