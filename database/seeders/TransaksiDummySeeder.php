<?php

namespace Database\Seeders;

use App\Models\DetailTransaksi;
use App\Models\Inovasi;
use App\Models\PenjadwalanJasa;
use App\Models\RekeningBlu;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TransaksiDummySeeder extends Seeder
{
    public function run(): void
    {
        $pembeli  = User::where('email', 'eksternal@gmail.com')->first();
        $rtpu     = User::where('email', 'rtpu@pnj.ac.id')->first();
        $rekening = RekeningBlu::where('is_active', true)->first();
        $jasa     = Inovasi::where('tipe_item', 'jasa')->where('is_published', true)->first();

        if (! $pembeli || ! $rtpu || ! $rekening || ! $jasa) {
            return;
        }

        $now = now();

        // 1. Transaksi Lunas dengan jadwal status "menunggu_jadwal" (untuk tes Jadwalkan ->)
        $trx1 = Transaksi::updateOrCreate(
            ['nomor_order' => 'ORD-20261129-0001'],
            [
                'pembeli_id'        => $pembeli->id,
                'subtotal'          => 350000.00,
                'biaya_admin'       => 5000.00,
                'total_harga'       => 355000.00,
                'metode_pembayaran' => 'Transfer Bank BLU',
                'status_pembayaran' => 'lunas',
                'rekening_blu_id'   => $rekening->id,
                'dikonfirmasi_oleh' => $rtpu->id,
                'dikonfirmasi_pada' => $now->copy()->subHours(3),
                'catatan_pembeli'   => 'Mohon dijadwalkan uji tarik baja minggu ini.',
                'batas_waktu_bayar' => $now->copy()->addDay(),
            ]
        );

        $detail1 = DetailTransaksi::firstOrCreate(
            [
                'transaksi_id' => $trx1->id,
                'inovasi_id'   => $jasa->id,
            ],
            [
                'id'                   => Str::uuid()->toString(),
                'judul_saat_transaksi' => $jasa->judul,
                'tipe_item'            => 'jasa',
                'kuantitas'            => 1,
                'harga_saat_transaksi' => 350000.00,
                'subtotal'             => 350000.00,
                'catatan'              => '1 sampel baja ST-37',
            ]
        );

        PenjadwalanJasa::updateOrCreate(
            ['detail_transaksi_id' => $detail1->id],
            [
                'waktu_mulai'   => $now->copy()->addDays(2)->setTime(9, 0),
                'waktu_selesai' => $now->copy()->addDays(2)->setTime(11, 0),
                'status_jadwal' => 'menunggu_jadwal',
            ]
        );

        // 2. Transaksi Lunas dengan jadwal status "terjadwal" (untuk tes Ubah & Tandai Selesai)
        $trx2 = Transaksi::updateOrCreate(
            ['nomor_order' => 'ORD-20261129-0002'],
            [
                'pembeli_id'        => $pembeli->id,
                'subtotal'          => 700000.00,
                'biaya_admin'       => 5000.00,
                'total_harga'       => 705000.00,
                'metode_pembayaran' => 'Transfer Bank BLU',
                'status_pembayaran' => 'lunas',
                'rekening_blu_id'   => $rekening->id,
                'dikonfirmasi_oleh' => $rtpu->id,
                'dikonfirmasi_pada' => $now->copy()->subDay(),
                'catatan_pembeli'   => 'Pengujian 2 sesi untuk proyek konstruksi.',
                'batas_waktu_bayar' => $now->copy()->addDay(),
            ]
        );

        $detail2 = DetailTransaksi::firstOrCreate(
            [
                'transaksi_id' => $trx2->id,
                'inovasi_id'   => $jasa->id,
            ],
            [
                'id'                   => Str::uuid()->toString(),
                'judul_saat_transaksi' => $jasa->judul,
                'tipe_item'            => 'jasa',
                'kuantitas'            => 2,
                'harga_saat_transaksi' => 350000.00,
                'subtotal'             => 700000.00,
                'catatan'              => '2 sesi pengujian laboratorium',
            ]
        );

        PenjadwalanJasa::updateOrCreate(
            ['detail_transaksi_id' => $detail2->id],
            [
                'waktu_mulai'       => $now->copy()->addDay()->setTime(10, 0),
                'waktu_selesai'     => $now->copy()->addDay()->setTime(12, 0),
                'lokasi'            => 'Lab Uji Material Gedung H Lt. 2, Kampus PNJ',
                'keterangan_jadwal' => 'Harap membawa sampel 30 menit sebelum jadwal dan memakai APD.',
                'status_jadwal'     => 'terjadwal',
                'dijadwalkan_oleh'  => $rtpu->id,
                'dijadwalkan_pada'  => $now->copy()->subHours(5),
            ]
        );
    }
}
