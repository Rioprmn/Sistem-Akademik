<?php

namespace Database\Seeders;

use App\Models\Jurusan;
use App\Models\Mahasiswa;
use App\Models\Matakuliah;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::firstOrCreate(
            ['email' => 'admin@akademik.com'],
            ['name' => 'Administrator', 'password' => Hash::make('password')]
        );

        // Jurusan
        $jurusanData = [
            ['nama_jurusan' => 'Teknik Informatika', 'akreditasi' => 'A'],
            ['nama_jurusan' => 'Sistem Informasi',   'akreditasi' => 'A'],
            ['nama_jurusan' => 'Teknik Elektro',     'akreditasi' => 'B'],
            ['nama_jurusan' => 'Manajemen',          'akreditasi' => 'B'],
        ];

        foreach ($jurusanData as $data) {
            Jurusan::firstOrCreate(['nama_jurusan' => $data['nama_jurusan']], $data);
        }

        $jurusan = Jurusan::all()->keyBy('nama_jurusan');

        // Mahasiswa
        $mahasiswaData = [
            ['nim' => '2024001', 'nama' => 'Budi Santoso',    'id_jurusan' => $jurusan['Teknik Informatika']->id_jurusan],
            ['nim' => '2024002', 'nama' => 'Siti Rahayu',     'id_jurusan' => $jurusan['Teknik Informatika']->id_jurusan],
            ['nim' => '2024003', 'nama' => 'Ahmad Fauzi',     'id_jurusan' => $jurusan['Sistem Informasi']->id_jurusan],
            ['nim' => '2024004', 'nama' => 'Dewi Lestari',    'id_jurusan' => $jurusan['Sistem Informasi']->id_jurusan],
            ['nim' => '2024005', 'nama' => 'Rizky Pratama',   'id_jurusan' => $jurusan['Teknik Elektro']->id_jurusan],
            ['nim' => '2024006', 'nama' => 'Nurul Hidayah',   'id_jurusan' => $jurusan['Manajemen']->id_jurusan],
        ];

        foreach ($mahasiswaData as $data) {
            Mahasiswa::firstOrCreate(['nim' => $data['nim']], $data);
        }

        // Matakuliah
        $matakuliahData = [
            ['nama_matakuliah' => 'Algoritma & Pemrograman', 'sks' => 3, 'id_jurusan' => $jurusan['Teknik Informatika']->id_jurusan],
            ['nama_matakuliah' => 'Basis Data',              'sks' => 3, 'id_jurusan' => $jurusan['Teknik Informatika']->id_jurusan],
            ['nama_matakuliah' => 'Pemrograman Web',         'sks' => 3, 'id_jurusan' => $jurusan['Teknik Informatika']->id_jurusan],
            ['nama_matakuliah' => 'Analisis Sistem',         'sks' => 2, 'id_jurusan' => $jurusan['Sistem Informasi']->id_jurusan],
            ['nama_matakuliah' => 'Sistem Informasi Manajemen', 'sks' => 3, 'id_jurusan' => $jurusan['Sistem Informasi']->id_jurusan],
            ['nama_matakuliah' => 'Rangkaian Listrik',       'sks' => 3, 'id_jurusan' => $jurusan['Teknik Elektro']->id_jurusan],
            ['nama_matakuliah' => 'Manajemen Keuangan',      'sks' => 3, 'id_jurusan' => $jurusan['Manajemen']->id_jurusan],
        ];

        foreach ($matakuliahData as $data) {
            Matakuliah::firstOrCreate(['nama_matakuliah' => $data['nama_matakuliah']], $data);
        }
    }
}
