<?php

namespace Database\Seeders;

use App\Models\RekeningBlu;
use Illuminate\Database\Seeder;

class RekeningBluSeeder extends Seeder
{
    public function run(): void
    {
        // Nonaktifkan rekening selain Bank Mandiri agar hanya rekening Mandiri BLU PNJ yang aktif di checkout
        RekeningBlu::where('nama_bank', '!=', 'Bank Mandiri')
            ->update(['is_active' => false]);

        RekeningBlu::updateOrCreate(
            ['nomor_rekening' => '1234567890'],
            [
                'nama_bank'     => 'Bank Mandiri',
                'nama_rekening' => 'Rekening Penerimaan BPO PNJ BLU',
                'keterangan'    => 'Rekening resmi BLU Politeknik Negeri Jakarta (Bank Mandiri)',
                'is_active'     => true,
            ]
        );
    }
}
