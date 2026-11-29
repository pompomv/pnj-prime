<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tambah kolom status_ketersediaan (tersedia / pre_order) dan estimasi_preorder
 * pada tabel inovasi untuk produk fisik.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inovasi', function (Blueprint $table) {
            $table->enum('status_ketersediaan', ['tersedia', 'pre_order'])
                  ->default('tersedia')
                  ->after('stok')
                  ->comment('Pilihan ketersediaan produk: tersedia (ready stock) atau pre_order');

            $table->string('estimasi_preorder', 100)
                  ->nullable()
                  ->after('status_ketersediaan')
                  ->comment('Perkiraan waktu pengerjaan jika Pre-Order, misal: 14 hari kerja');
        });
    }

    public function down(): void
    {
        Schema::table('inovasi', function (Blueprint $table) {
            $table->dropColumn(['status_ketersediaan', 'estimasi_preorder']);
        });
    }
};
