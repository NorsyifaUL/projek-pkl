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
    Schema::table('pelamars', function (Blueprint $table) {

        if (!Schema::hasColumn('pelamars', 'umur')) {
            $table->integer('umur')->nullable()->after('nama');
        }

        if (!Schema::hasColumn('pelamars', 'jabatan')) {
            $table->string('jabatan')->nullable()->after('umur');
        }

        if (!Schema::hasColumn('pelamars', 'estate')) {
            $table->string('estate')->nullable()->after('jabatan');
        }

        if (!Schema::hasColumn('pelamars', 'berkas')) {
            $table->string('berkas')->nullable()->after('status');
        }
    });
}

public function down(): void
{
    Schema::table('pelamars', function (Blueprint $table) {
        $table->dropColumn(['umur', 'jabatan', 'estate', 'berkas']);
    });
}

   };