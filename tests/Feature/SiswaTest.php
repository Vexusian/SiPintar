<?php

namespace Tests\Feature;

use App\Models\Guru;
use App\Models\MataPelajaran;
use App\Models\Siswa;
use App\Models\SiswaMataPelajaran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiswaTest extends TestCase
{
    use RefreshDatabase;

    public function test_dapat_mengambil_daftar_siswa(): void
    {
        Siswa::create([
            'nama_siswa' => 'Budi Santoso',
            'nis' => 'S-001',
        ]);
        Siswa::create([
            'nama_siswa' => 'Siti Aminah',
            'nis' => 'S-002',
        ]);

        $response = $this->getJson('/api/siswa');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ])
            ->assertJsonCount(2, 'data')
            ->assertJsonFragment(['nis' => 'S-001', 'nama_siswa' => 'Budi Santoso'])
            ->assertJsonFragment(['nis' => 'S-002', 'nama_siswa' => 'Siti Aminah']);
    }

    public function test_dapat_mencari_siswa_berdasarkan_nama_atau_nis(): void
    {
        Siswa::create([
            'nama_siswa' => 'Budi Santoso',
            'nis' => 'S-001',
        ]);
        Siswa::create([
            'nama_siswa' => 'Siti Aminah',
            'nis' => 'S-002',
        ]);

        $byName = $this->getJson('/api/siswa?search=Siti');
        $byName->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonFragment(['nis' => 'S-002']);

        $byNis = $this->getJson('/api/siswa?search=S-001');
        $byNis->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonFragment(['nama_siswa' => 'Budi Santoso']);
    }

    public function test_dashboard_data_menampilkan_daftar_siswa_mapel_dan_nilai(): void
    {
        $guru = Guru::create([
            'nama_guru' => 'Pak Budi',
            'username' => 'pakbudi',
            'password' => 'rahasia123',
            'status_aktif' => true,
        ]);

        $mapel = MataPelajaran::create([
            'nama_mapel' => 'Matematika',
            'id_guru' => $guru->id_guru,
        ]);

        $siswa = Siswa::create([
            'nama_siswa' => 'Siswa 1',
            'nis' => 'S-001',
        ]);

        SiswaMataPelajaran::saveGrade($siswa->id_siswa, $mapel->id_mapel, 85);

        $response = $this->getJson('/api/dashboard/data');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ])
            ->assertJsonFragment([
                'id_siswa' => $siswa->id_siswa,
                'id_mapel' => $mapel->id_mapel,
                'nis' => 'S-001',
                'nama_siswa' => 'Siswa 1',
                'nama_mapel' => 'Matematika',
                'nilai' => '85.00',
            ]);
    }
}
