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
            'username' => 'guru_budi',
            'password' => 'password123',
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

    /**
     * WB-TC-07-01: Pengujian validasi input sebelum proses penyimpanan nilai siswa.
     */
    public function test_wb_tc_07_01_validasi_input_store_nilai(): void
    {
        $response = $this->postJson('/api/nilai', [
            'id_siswa' => $this->siswa->id_siswa,
            'id_mapel' => $this->mapel->id_mapel,
            'nilai' => 'abc',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['nilai']);
    }

    /**
     * WB-TC-08-01: Pengujian ketika siswa sudah memiliki nilai pada mata pelajaran yang sama.
     */
    public function test_wb_tc_08_01_store_nilai_duplikat_menghasilkan_409(): void
    {
        SiswaMataPelajaran::saveGrade($this->siswa->id_siswa, $this->mapel->id_mapel, 85);

        $response = $this->postJson('/api/nilai', [
            'id_siswa' => $this->siswa->id_siswa,
            'id_mapel' => $this->mapel->id_mapel,
            'nilai' => 85,
        ]);

        $response->assertStatus(409)
            ->assertJson([
                'message' => 'Nilai siswa untuk mata pelajaran ini sudah tersedia.',
            ]);
    }

    /**
     * WB-TC-09-01: Pengujian ketika siswa belum memiliki nilai dan proses penyimpanan berhasil.
     */
    public function test_wb_tc_09_01_store_nilai_berhasil_menghasilkan_201(): void
    {
        $response = $this->postJson('/api/nilai', [
            'id_siswa' => $this->siswa->id_siswa,
            'id_mapel' => $this->mapel->id_mapel,
            'nilai' => 85,
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'message' => 'Nilai siswa berhasil disimpan.',
                'data' => [
                    'id_siswa' => $this->siswa->id_siswa,
                    'id_mapel' => $this->mapel->id_mapel,
                    'nilai' => 85,
                ],
            ]);

        $this->assertDatabaseHas('siswa_mata_pelajaran', [
            'id_siswa' => $this->siswa->id_siswa,
            'id_mapel' => $this->mapel->id_mapel,
            'nilai' => 85.00,
        ]);
    }

    /**
     * WB-TC-10-01: Pengujian validasi input sebelum proses pembaruan nilai siswa.
     */
    public function test_wb_tc_10_01_validasi_input_update_nilai(): void
    {
        $response = $this->putJson('/api/nilai', [
            'id_siswa' => $this->siswa->id_siswa,
            'id_mapel' => $this->mapel->id_mapel,
            'nilai' => 'abc',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['nilai']);
    }

    /**
     * WB-TC-11-01: Pengujian ketika data nilai siswa yang akan diperbarui tidak ditemukan.
     */
    public function test_wb_tc_11_01_update_nilai_tidak_ditemukan_menghasilkan_404(): void
    {
        $response = $this->putJson('/api/nilai', [
            'id_siswa' => $this->siswa->id_siswa,
            'id_mapel' => $this->mapel->id_mapel,
            'nilai' => 90,
        ]);

        $response->assertStatus(404)
            ->assertJson([
                'message' => 'Data nilai siswa tidak ditemukan.',
            ]);
    }

    /**
     * WB-TC-12-01: Pengujian ketika data nilai ditemukan dan proses pembaruan berhasil.
     */
    public function test_wb_tc_12_01_update_nilai_berhasil_menghasilkan_200(): void
    {
        SiswaMataPelajaran::saveGrade($this->siswa->id_siswa, $this->mapel->id_mapel, 80);

        $response = $this->putJson('/api/nilai', [
            'id_siswa' => $this->siswa->id_siswa,
            'id_mapel' => $this->mapel->id_mapel,
            'nilai' => 90,
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Nilai siswa berhasil diperbarui.',
                'data' => [
                    'id_siswa' => $this->siswa->id_siswa,
                    'id_mapel' => $this->mapel->id_mapel,
                    'nilai' => 90,
                ],
            ]);

        $this->assertDatabaseHas('siswa_mata_pelajaran', [
            'id_siswa' => $this->siswa->id_siswa,
            'id_mapel' => $this->mapel->id_mapel,
            'nilai' => 90.00,
        ]);
    }
}
