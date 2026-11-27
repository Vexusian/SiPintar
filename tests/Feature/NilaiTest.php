<?php

namespace Tests\Feature;

use App\Models\Guru;
use App\Models\MataPelajaran;
use App\Models\Siswa;
use App\Models\SiswaMataPelajaran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NilaiTest extends TestCase
{
    use RefreshDatabase;

    private Siswa $siswa;
    private MataPelajaran $mapel;

    protected function setUp(): void
    {
        parent::setUp();

        $guru = Guru::create([
            'nama_guru' => 'Pak Budi',
            'username' => 'pakbudi',
            'password' => 'rahasia123',
            'status_aktif' => true,
        ]);

        $this->mapel = MataPelajaran::create([
            'nama_mapel' => 'Matematika',
            'id_guru' => $guru->id_guru,
        ]);

        $this->siswa = Siswa::create([
            'nama_siswa' => 'Siswa 1',
            'nis' => 'S-001',
        ]);
    }

    public function test_halaman_tambah_dan_edit_nilai_dapat_diakses(): void
    {
        $this->get('/nilai/tambah')->assertStatus(200);
        $this->get('/nilai/edit')->assertStatus(200);
    }

    public function test_dapat_menambahkan_nilai_siswa_yang_valid(): void
    {
        $response = $this->postJson('/api/nilai', [
            'id_siswa' => $this->siswa->id_siswa,
            'id_mapel' => $this->mapel->id_mapel,
            'nilai' => 88.5,
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'message' => 'Nilai siswa berhasil disimpan.',
                'data' => [
                    'id_siswa' => $this->siswa->id_siswa,
                    'id_mapel' => $this->mapel->id_mapel,
                ],
            ]);

        $this->assertDatabaseHas('siswa_mata_pelajaran', [
            'id_siswa' => $this->siswa->id_siswa,
            'id_mapel' => $this->mapel->id_mapel,
            'nilai' => 88.50,
        ]);
    }

    public function test_gagal_menambahkan_nilai_jika_input_tidak_valid(): void
    {
        $emptyResponse = $this->postJson('/api/nilai', []);
        $emptyResponse->assertStatus(422)
            ->assertJsonValidationErrors(['id_siswa', 'id_mapel', 'nilai']);

        $outOfRangeResponse = $this->postJson('/api/nilai', [
            'id_siswa' => $this->siswa->id_siswa,
            'id_mapel' => $this->mapel->id_mapel,
            'nilai' => 105,
        ]);
        $outOfRangeResponse->assertStatus(422)
            ->assertJsonValidationErrors(['nilai']);
    }

    public function test_gagal_menambahkan_nilai_duplikat_untuk_siswa_dan_mapel_yang_sama(): void
    {
        SiswaMataPelajaran::saveGrade($this->siswa->id_siswa, $this->mapel->id_mapel, 80);

        $response = $this->postJson('/api/nilai', [
            'id_siswa' => $this->siswa->id_siswa,
            'id_mapel' => $this->mapel->id_mapel,
            'nilai' => 90,
        ]);

        $response->assertStatus(409)
            ->assertJson([
                'message' => 'Nilai siswa untuk mata pelajaran ini sudah tersedia.',
            ]);
    }

    public function test_dapat_memperbarui_nilai_siswa_yang_sudah_tersimpan(): void
    {
        SiswaMataPelajaran::saveGrade($this->siswa->id_siswa, $this->mapel->id_mapel, 75);

        $response = $this->putJson('/api/nilai', [
            'id_siswa' => $this->siswa->id_siswa,
            'id_mapel' => $this->mapel->id_mapel,
            'nilai' => 92,
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Nilai siswa berhasil diperbarui.',
                'data' => [
                    'id_siswa' => $this->siswa->id_siswa,
                    'id_mapel' => $this->mapel->id_mapel,
                    'nilai' => 92,
                ],
            ]);

        $this->assertDatabaseHas('siswa_mata_pelajaran', [
            'id_siswa' => $this->siswa->id_siswa,
            'id_mapel' => $this->mapel->id_mapel,
            'nilai' => 92.00,
        ]);
    }

    public function test_gagal_memperbarui_nilai_jika_input_tidak_valid(): void
    {
        $response = $this->putJson('/api/nilai', [
            'id_siswa' => 99999,
            'id_mapel' => $this->mapel->id_mapel,
            'nilai' => -5,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['id_siswa', 'nilai']);
    }

    public function test_gagal_memperbarui_nilai_jika_data_belum_ada(): void
    {
        $response = $this->putJson('/api/nilai', [
            'id_siswa' => $this->siswa->id_siswa,
            'id_mapel' => $this->mapel->id_mapel,
            'nilai' => 85,
        ]);

        $response->assertStatus(404)
            ->assertJson([
                'message' => 'Data nilai siswa tidak ditemukan.',
            ]);
    }
}
