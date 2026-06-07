<?php

namespace Database\Seeders;

use App\Models\KategoriAset;
use App\Models\Pengaturan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Users
        User::create([
            'name'      => 'Administrator',
            'email'     => 'admin@sipas.desa',
            'password'  => Hash::make('admin123'),
            'role'      => 'admin',
            'is_active' => true,
        ]);

        User::create([
            'name'      => 'Pengelola Aset',
            'email'     => 'pengelola@sipas.desa',
            'password'  => Hash::make('aset123'),
            'role'      => 'pengelola_aset',
            'is_active' => true,
        ]);

        User::create([
            'name'      => 'Cipung',
            'email'     => 'cipung123@gmail',
            'password'  => Hash::make('12345678'),
            'role'      => 'peminjam',
            'no_hp'     => '081234567890',
            'alamat'    => 'Dusun Makmur RT 01/RW 02',
            'is_active' => true,
        ]);

        // Kategori
        $kategori = [
            ['nama' => 'Elektronik', 'deskripsi' => 'Peralatan elektronik seperti laptop, proyektor, dll'],
            ['nama' => 'Furnitur', 'deskripsi' => 'Meja, kursi, lemari, dan perabot lainnya'],
            ['nama' => 'Kendaraan', 'deskripsi' => 'Motor, mobil, dan kendaraan dinas'],
            ['nama' => 'Peralatan Kantor', 'deskripsi' => 'Printer, scanner, mesin ketik, dll'],
            ['nama' => 'Sound System', 'deskripsi' => 'Speaker, microphone, amplifier'],
        ];

        foreach ($kategori as $k) {
            KategoriAset::create($k);
        }

        // Pengaturan
        $settings = [
            ['key' => 'nama_desa', 'value' => 'Desa Contoh', 'label' => 'Nama Desa', 'group' => 'umum'],
            ['key' => 'nama_sistem', 'value' => 'SIPAS', 'label' => 'Nama Sistem', 'group' => 'umum'],
            ['key' => 'alamat_desa', 'value' => 'Jl. Desa No. 1, Kec. Contoh', 'label' => 'Alamat Desa', 'group' => 'umum'],
            ['key' => 'denda_per_hari', 'value' => '5000', 'label' => 'Denda Per Hari (Rp)', 'group' => 'peminjaman'],
            ['key' => 'maks_hari_pinjam', 'value' => '7', 'label' => 'Maksimal Hari Pinjam', 'group' => 'peminjaman'],
        ];

        foreach ($settings as $s) {
            Pengaturan::create($s);
        }
    }
}