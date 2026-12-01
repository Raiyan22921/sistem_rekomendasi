<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->string('cover_url')->nullable()->after('deskripsi');
            $table->string('penerbit')->nullable()->after('cover_url');
            $table->unsignedSmallInteger('tahun_terbit')->nullable()->after('penerbit');
            $table->unsignedInteger('jumlah_halaman')->nullable()->after('tahun_terbit');
            $table->decimal('rating', 3, 2)->nullable()->after('jumlah_halaman');
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn(['cover_url', 'penerbit', 'tahun_terbit', 'jumlah_halaman', 'rating']);
        });
    }
};
