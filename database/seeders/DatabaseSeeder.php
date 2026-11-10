<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@lostfound.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Petugas Keamanan',
            'email' => 'petugas@lostfound.test',
            'password' => Hash::make('password123'),
            'role' => 'petugas',
        ]);

        User::create([
            'name' => 'Mahasiswa Contoh',
            'nim' => '1302230001',
            'email' => 'mahasiswa@lostfound.test',
            'password' => Hash::make('password123'),
            'role' => 'mahasiswa',
        ]);

        $kategori = ['Elektronik', 'Dokumen & Kartu', 'Dompet & Tas', 'Aksesori', 'Pakaian', 'Kunci', 'Lainnya'];
        foreach ($kategori as $nama) {
            Category::create(['nama_kategori' => $nama]);
        }
    }
}