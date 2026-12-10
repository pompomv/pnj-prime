<?php

namespace Database\Seeders;

use App\Models\Inovasi;
use App\Models\Keranjang;
use App\Models\User;
use Illuminate\Database\Seeder;

class KeranjangDummySeeder extends Seeder
{
    /**
     * Isi data dummy keranjang di PostgreSQL untuk akun demo pembeli jika keranjangnya masih kosong.
     */
    public function run(): void
    {
        $produkCnc = Inovasi::where('judul', 'Sistem IoT Monitoring Getaran Mesin CNC Industri')->first()
            ?? Inovasi::published()->where('tipe_item', 'produk_fisik')->first();

        $jasaIso = Inovasi::where('judul', 'Pengujian Tingkat Kebisingan & Insulasi Ruang ISO')->first()
            ?? Inovasi::published()->where('tipe_item', 'jasa')->first();

        $produkTrainer = Inovasi::where('judul', 'Kit PLC Modular Trainer Pendidikan Vokasi')->first();

        if (! $produkCnc && ! $jasaIso) {
            return;
        }

        $buyerEmails = [
            'eksternal@gmail.com',
            'dosen@pnj.ac.id',
            'mahasiswa@pnj.ac.id',
        ];

        foreach ($buyerEmails as $email) {
            $user = User::where('email', $email)->first();
            if (! $user) {
                continue;
            }

            // Hanya isi jika keranjang pengguna masih kosong agar tidak menimpa/menduplikasi item yang sudah diubah user
            if (Keranjang::where('user_id', $user->id)->exists()) {
                continue;
            }

            if ($produkCnc) {
                Keranjang::firstOrCreate(
                    ['user_id' => $user->id, 'inovasi_id' => $produkCnc->id],
                    ['kuantitas' => 1, 'catatan' => 'Unit Hardware + Lisensi Dashboard Cloud 1 Tahun']
                );
            }

            if ($jasaIso) {
                Keranjang::firstOrCreate(
                    ['user_id' => $user->id, 'inovasi_id' => $jasaIso->id],
                    ['kuantitas' => 1, 'catatan' => 'Standar Uji ISO 16283 • Laporan Terakreditasi']
                );
            }

            if ($email === 'eksternal@gmail.com' && $produkTrainer) {
                Keranjang::firstOrCreate(
                    ['user_id' => $user->id, 'inovasi_id' => $produkTrainer->id],
                    ['kuantitas' => 1, 'catatan' => 'Pengadaan lab pelatihan mitra']
                );
            }
        }
    }
}
