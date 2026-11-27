<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        //Akun default Admin & Mahasiswa
        DB::table('users')->insert([
            [
                'name' => 'Joni',
                'email' => 'joni@admin.com',
                'password' => Hash::make('admin00'),
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Waluyo',
                'email' => 'waluyo@telu.com',
                'password' => Hash::make('waluyo123'),
                'role' => 'mahasiswa',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        //Data dummy Ruangan
        DB::table('ruangan')->insert([
            [
                'gedung' => 'TULT',
                'nomor_ruang' => '0701',
                'kapasitas' => 40,
                'proyektor' => 'Tersedia',
                'pc' => 'Tersedia',
                'status' => 'Aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'gedung' => 'GKU',
                'nomor_ruang' => '0304',
                'kapasitas' => 30,
                'proyektor' => 'Tersedia',
                'pc' => 'Tidak Ada',
                'status' => 'Aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        //Data dummy Dosen
        DB::table('dosen')->insert([
            [
                'nidn' => '0412058801',
                'nama' => 'Dr. Budi Santoso, M.Kom.',
                'jabatan' => 'Lektor Kepala',
                'kepakaran' => 'Data Engineering & Machine Learning',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nidn' => '0423099102',
                'nama' => 'Siti Aminah, S.Kom., M.T.',
                'jabatan' => 'Asisten Ahli',
                'kepakaran' => 'Enterprise Architecture & Sistem Informasi',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        //ata dummy Topik Riset
        DB::table('topik_riset')->insert([
            [
                'namaTopik' => 'Optimasi Pipeline ETL untuk Data Akademik',
                'rumpunIlmu' => 'Data Science & Analytics',
                'kataKunci' => 'ETL, Data Warehouse, Apache Spark',
                'deskripsi' => 'Perancangan alur ekstraksi dan transformasi data skala besar pada sistem informasi kampus.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'namaTopik' => 'Evaluasi Usability Sistem POS UMKM',
                'rumpunIlmu' => 'Human-Computer Interaction',
                'kataKunci' => 'UX, Usability Testing, UMKM',
                'deskripsi' => 'Analisis tingkat kemudahan penggunaan aplikasi kasir berbasis web bagi pelaku usaha mikro.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        //Data dummy Mahasiswa
        DB::table('mahasiswa')->insert([
            [
                'nim' => '102022400001',
                'nama' => 'Nabil Dwi',
                'angkatan' => 2024,
                'sks' => 112,
                'status' => 'Aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nim' => '102022400002',
                'nama' => 'Anis Ganjar',
                'angkatan' => 2024,
                'sks' => 110,
                'status' => 'Aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}