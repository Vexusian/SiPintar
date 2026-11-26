<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\MataPelajaran;
use App\Models\SiswaMataPelajaran;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * Sesuai Dokumen SDD & sample_data.sql SiPintar.
     */
    public function run(): void
    {
        // 1. Data Guru
        $guru1 = Guru::updateOrCreate(
            ['username' => 'guru_budi'],
            [
                'nama_guru' => 'Budi Santoso, S.Pd.',
                'password'  => Hash::make('password123'),
            ]
        );

        $guru2 = Guru::updateOrCreate(
            ['username' => 'guru_siti'],
            [
                'nama_guru' => 'Siti Rahma, M.Pd.',
                'password'  => Hash::make('password123'),
            ]
        );

        // 2. Data Siswa (dengan kolom tambahan sesuai SDD Tabel 4.2)
        $siswa1 = Siswa::updateOrCreate(
            ['nis' => 'S-001'],
            [
                'nama_siswa'    => 'Siswa 1',
                'jenis_kelamin' => 'L',
                'tanggal_lahir' => '2008-03-15',
                'alamat'        => 'Jl. Merdeka No. 1, Balikpapan',
            ]
        );

        $siswa2 = Siswa::updateOrCreate(
            ['nis' => 'S-002'],
            [
                'nama_siswa'    => 'Siswa 2',
                'jenis_kelamin' => 'P',
                'tanggal_lahir' => '2008-07-22',
                'alamat'        => 'Jl. Sudirman No. 5, Balikpapan',
            ]
        );

        $siswa3 = Siswa::updateOrCreate(
            ['nis' => 'S-003'],
            [
                'nama_siswa'    => 'Siswa 3',
                'jenis_kelamin' => 'L',
                'tanggal_lahir' => '2008-11-08',
                'alamat'        => 'Jl. Pahlawan No. 10, Balikpapan',
            ]
        );

        // 3. Data Mata Pelajaran
        $mapel1 = MataPelajaran::updateOrCreate(
            ['nama_mapel' => 'Matematika'],
            [
                'kkm'           => 75.00,
                'jam_pelajaran' => 4,
                'status_aktif'  => true,
                'kurikulum'     => 'Kurikulum Merdeka',
                'id_guru'       => $guru1->id_guru,
            ]
        );

        $mapel2 = MataPelajaran::updateOrCreate(
            ['nama_mapel' => 'Bahasa Indonesia'],
            [
                'kkm'           => 75.00,
                'jam_pelajaran' => 4,
                'status_aktif'  => true,
                'kurikulum'     => 'Kurikulum Merdeka',
                'id_guru'       => $guru2->id_guru,
            ]
        );

        // 4. Data Nilai Siswa (Siswa 2 sudah punya nilai 82 di Matematika)
        SiswaMataPelajaran::updateOrCreate(
            ['id_siswa' => $siswa2->id_siswa, 'id_mapel' => $mapel1->id_mapel],
            [
                'nilai'          => 82.00,
                'tanggal_input'  => now(),
                'tanggal_update' => now(),
            ]
        );
    }
}
