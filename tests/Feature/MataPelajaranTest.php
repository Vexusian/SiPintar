<?php

namespace Tests\Feature;

use App\Models\Guru;
use App\Models\MataPelajaran;
use App\Models\Siswa;
use App\Models\SiswaMataPelajaran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MataPelajaranTest extends TestCase
{
    use RefreshDatabase;

    private Guru $guru;

    protected function setUp(): void
    {
        parent::setUp();

        $this->guru = Guru::create([
            'nama_guru' => 'Guru Pengampu',
            'username' => 'guru1',
            'password' => 'password123',
            'nip' => '198001012005011001',
            'status_aktif' => true,
        ]);
    }

    /**
     * Memastikan endpoint GET /api/mata-pelajaran mengembalikan daftar mata pelajaran.
     */
    public function test_dapat_mengambil_seluruh_daftar_mata_pelajaran(): void
    {
        MataPelajaran::create([
            'nama_mapel' => 'Matematika',
            'kkm' => 75.00,
            'jam_pelajaran' => 4,
            'status_aktif' => true,
            'id_guru' => $this->guru->id_guru,
        ]);

        $response = $this->getJson('/api/mata-pelajaran');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ])
            ->assertJsonCount(1, 'data')
            ->assertJsonFragment([
                'nama_mapel' => 'Matematika',
            ]);
    }

    /**
     * Memastikan endpoint POST /api/mata-pelajaran dapat menyimpan data baru yang valid.
     */
    public function test_dapat_menambahkan_mata_pelajaran_baru_dengan_data_valid(): void
    {
        $payload = [
            'nama_mapel' => 'Bahasa Inggris',
            'id_guru' => $this->guru->id_guru,
            'kkm' => 80.00,
            'jam_pelajaran' => 3,
            'status_aktif' => true,
            'kurikulum' => 'Merdeka',
        ];

        $response = $this->postJson('/api/mata-pelajaran', $payload);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'message' => 'Mata pelajaran berhasil ditambahkan.',
            ])
            ->assertJsonFragment([
                'nama_mapel' => 'Bahasa Inggris',
                'id_guru' => $this->guru->id_guru,
            ]);

        $this->assertDatabaseHas('mata_pelajaran', [
            'nama_mapel' => 'Bahasa Inggris',
            'id_guru' => $this->guru->id_guru,
        ]);
    }

    /**
     * Memastikan validasi gagal jika field wajib tidak diisi.
     */
    public function test_gagal_menambahkan_mata_pelajaran_jika_data_tidak_lengkap(): void
    {
        $response = $this->postJson('/api/mata-pelajaran', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['nama_mapel', 'id_guru']);
    }

    /**
     * Memastikan validasi gagal jika id_guru tidak ditemukan di tabel guru.
     */
    public function test_gagal_menambahkan_mata_pelajaran_dengan_id_guru_tidak_valid(): void
    {
        $response = $this->postJson('/api/mata-pelajaran', [
            'nama_mapel' => 'Fisika',
            'id_guru' => 99999,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['id_guru']);
    }

    /**
     * Memastikan endpoint GET /api/mata-pelajaran/{id} mengembalikan detail yang tepat.
     */
    public function test_dapat_melihat_detail_mata_pelajaran_berdasarkan_id(): void
    {
        $mapel = MataPelajaran::create([
            'nama_mapel' => 'Biologi',
            'kkm' => 78.00,
            'jam_pelajaran' => 2,
            'status_aktif' => true,
            'id_guru' => $this->guru->id_guru,
        ]);

        $response = $this->getJson("/api/mata-pelajaran/{$mapel->id_mapel}");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'id_mapel' => $mapel->id_mapel,
                    'nama_mapel' => 'Biologi',
                ],
            ]);
    }

    /**
     * Memastikan 404 dikembalikan ketika ID mata pelajaran tidak ditemukan.
     */
    public function test_melihat_mata_pelajaran_tidak_ditemukan_mengembalikan_404(): void
    {
        $response = $this->getJson('/api/mata-pelajaran/99999');

        $response->assertStatus(404)
            ->assertJson([
                'success' => false,
                'message' => 'Mata pelajaran tidak ditemukan.',
            ]);
    }

    /**
     * Memastikan endpoint PUT /api/mata-pelajaran/{id} berhasil memperbarui data.
     */
    public function test_dapat_memperbarui_data_mata_pelajaran(): void
    {
        $mapel = MataPelajaran::create([
            'nama_mapel' => 'Kimia',
            'kkm' => 70.00,
            'jam_pelajaran' => 2,
            'status_aktif' => true,
            'id_guru' => $this->guru->id_guru,
        ]);

        $response = $this->putJson("/api/mata-pelajaran/{$mapel->id_mapel}", [
            'nama_mapel' => 'Kimia Terapan',
            'kkm' => 75.00,
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Mata pelajaran berhasil diperbarui.',
            ])
            ->assertJsonFragment([
                'nama_mapel' => 'Kimia Terapan',
            ]);

        $this->assertDatabaseHas('mata_pelajaran', [
            'id_mapel' => $mapel->id_mapel,
            'nama_mapel' => 'Kimia Terapan',
        ]);
    }

    /**
     * Memastikan mata pelajaran yang belum memiliki nilai dapat dihapus.
     */
    public function test_dapat_menghapus_mata_pelajaran_yang_belum_memiliki_nilai(): void
    {
        $mapel = MataPelajaran::create([
            'nama_mapel' => 'Seni Budaya',
            'kkm' => 75.00,
            'jam_pelajaran' => 2,
            'status_aktif' => true,
            'id_guru' => $this->guru->id_guru,
        ]);

        $response = $this->deleteJson("/api/mata-pelajaran/{$mapel->id_mapel}");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Mata pelajaran berhasil dihapus.',
            ]);

        $this->assertDatabaseMissing('mata_pelajaran', [
            'id_mapel' => $mapel->id_mapel,
        ]);
    }

    /**
     * Memastikan mata pelajaran yang telah memiliki nilai siswa dilarang dihapus.
     */
    public function test_tidak_dapat_menghapus_mata_pelajaran_yang_sudah_memiliki_nilai_siswa(): void
    {
        $mapel = MataPelajaran::create([
            'nama_mapel' => 'Matematika',
            'kkm' => 75.00,
            'id_guru' => $this->guru->id_guru,
        ]);

        $siswa = Siswa::create([
            'nama_siswa' => 'Siswa Test',
            'nis' => 'NIS001',
        ]);

        SiswaMataPelajaran::create([
            'id_siswa' => $siswa->id_siswa,
            'id_mapel' => $mapel->id_mapel,
            'nilai' => 85.00,
            'tanggal_input' => now(),
            'tanggal_update' => now(),
        ]);

        $response = $this->deleteJson("/api/mata-pelajaran/{$mapel->id_mapel}");

        $response->assertStatus(409)
            ->assertJson([
                'success' => false,
                'message' => 'Mata pelajaran tidak dapat dihapus karena sudah memiliki data nilai siswa.',
            ]);

        $this->assertDatabaseHas('mata_pelajaran', [
            'id_mapel' => $mapel->id_mapel,
        ]);
    }
}
