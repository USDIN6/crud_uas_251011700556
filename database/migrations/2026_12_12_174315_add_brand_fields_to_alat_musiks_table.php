<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom komersial brand audio pada tabel alat_musiks.
     */
    public function up(): void
    {
        Schema::table('alat_musiks', function (Blueprint $table) {
            $table->unsignedBigInteger('harga')->default(0)->after('merk');
            $table->string('tagline')->nullable()->after('harga');
            $table->text('deskripsi')->nullable()->after('tagline');
            $table->text('spesifikasi')->nullable()->after('deskripsi');
            $table->boolean('is_featured')->default(false)->after('spesifikasi');
        });
    }

    /**
     * Rollback kolom tambahan.
     */
    public function down(): void
    {
        Schema::table('alat_musiks', function (Blueprint $table) {
            $table->dropColumn(['harga', 'tagline', 'deskripsi', 'spesifikasi', 'is_featured']);
        });
    }
};
