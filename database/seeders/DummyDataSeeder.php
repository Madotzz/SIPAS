<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\KategoriAset;
use App\Models\Aset;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Data Pengguna (Users)
        $admin = User::create([
            'name' => 'Rahmat Rahmadi',
            'email' => 'admin@sipas.com',
            'password' => Hash::make('admin123'), // password login: password
            'role' => 'admin',
            'no_hp' => '082289706514',
            'is_active' => true,
        ]);

        $pengelola = User::create([
            'name' => 'Pengelola Aset',
            'email' => 'pengelola@sipas.com',
            'password' => Hash::make('aset123'),
            'role' => 'pengelola_aset',
            'is_active' => true,
        ]);

        $peminjam1 = User::create([
            'name' => 'Cipung',
            'email' => 'cipung11@gmail.com',
            'password' => Hash::make('cipung123'),
            'role' => 'peminjam',
            'is_active' => true,
        ]);

        $peminjam2 = User::create([
            'name' => 'Alok',
            'email' => 'alok@gmail.com',
            'password' => Hash::make('alok123'),
            'role' => 'peminjam',
            'is_active' => true,
        ]);

        // 2. Buat Data Kategori Aset
        $katElektronik = KategoriAset::create(['nama' => 'Elektronik & IT', 'deskripsi' => 'Perangkat komputer, laptop, dan proyektor']);
        $katFurnitur = KategoriAset::create(['nama' => 'Furnitur', 'deskripsi' => 'Meja, kursi, lemari arsip']);
        $katKendaraan = KategoriAset::create(['nama' => 'Kendaraan', 'deskripsi' => 'Kendaraan operasional']);

        // 3. Buat Data Aset
        $aset1 = Aset::create([
            'kode_aset' => 'ELK-001',
            'nama_aset' => 'Laptop Asus ROG',
            'kategori_id' => $katElektronik->id,
            'lokasi' => 'Ruang Labuang Utama',
            'kondisi' => 'baik',
            'status' => 'dipinjam',
            'keterangan' => 'Aset pengadaan tahun 2025'
        ]);

        $aset2 = Aset::create([
            'kode_aset' => 'ELK-002',
            'nama_aset' => 'Proyektor Epson',
            'kategori_id' => $katElektronik->id,
            'lokasi' => 'Ruang Rapat Golla Kambu',
            'kondisi' => 'baik',
            'status' => 'tersedia',
        ]);

        $aset3 = Aset::create([
            'kode_aset' => 'FURN-001',
            'nama_aset' => 'Meja Rapat Kayu Jati',
            'kategori_id' => $katFurnitur->id,
            'lokasi' => 'Ruang Rapat Golla Kambu',
            'kondisi' => 'baik',
            'status' => 'tersedia',
        ]);

        $aset4 = Aset::create([
            'kode_aset' => 'KND-001',
            'nama_aset' => 'Motor Honda Vario',
            'kategori_id' => $katKendaraan->id,
            'lokasi' => 'Parkiran Utama',
            'kondisi' => 'rusak_ringan',
            'status' => 'perbaikan',
            'keterangan' => 'Sedang diservis ganti oli'
        ]);

        $aset5 = Aset::create([
            'kode_aset' => 'ELK-003',
            'nama_aset' => 'Kamera DSLR Canon',
            'kategori_id' => $katElektronik->id,
            'lokasi' => 'Ruang Dokumentasi',
            'kondisi' => 'baik',
            'status' => 'dipinjam',
        ]);

        // 4. Buat Data Peminjaman
        // Skenario A: Peminjaman Aktif (Belum terlambat)
        Peminjaman::create([
            'kode_peminjaman' => 'PMJ-' . date('Ymd') . '-001',
            'aset_id' => $aset1->id,
            'user_id' => $peminjam1->id,
            'pencatat_id' => $admin->id,
            'tanggal_pinjam' => Carbon::now(),
            'tanggal_rencana_kembali' => Carbon::now()->addDays(3),
            'keperluan' => 'Pengerjaan tugas akhir skripsi',
            'status' => 'aktif'
        ]);

        // Skenario B: Peminjaman Aktif (Terlambat - backdated 5 hari lalu)
        Peminjaman::create([
            'kode_peminjaman' => 'PMJ-' . Carbon::now()->subDays(5)->format('Ymd') . '-002',
            'aset_id' => $aset5->id,
            'user_id' => $peminjam2->id,
            'pencatat_id' => $pengelola->id,
            'tanggal_pinjam' => Carbon::now()->subDays(5),
            'tanggal_rencana_kembali' => Carbon::now()->subDays(2), // Sudah lewat batas
            'keperluan' => 'Dokumentasi acara sosialisasi pesisir',
            'status' => 'aktif'
        ]);
    }
}