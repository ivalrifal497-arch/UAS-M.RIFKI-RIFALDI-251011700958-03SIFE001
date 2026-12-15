<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pelatihans', function (Blueprint $table) {
            $table->text('deskripsi')->nullable()->after('waktu');
            $table->text('materi')->nullable()->after('deskripsi');
            $table->text('manfaat')->nullable()->after('materi');
        });
    }

    public function down(): void
    {
        Schema::table('pelatihans', function (Blueprint $table) {
            $table->dropColumn(['deskripsi', 'materi', 'manfaat']);
        });
    }
};