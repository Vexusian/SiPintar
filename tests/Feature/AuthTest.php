<?php

namespace Tests\Feature;

use App\Models\Guru;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    /**
     * WB-TC-01-01: Pengujian ketika username dan password tidak diisi.
     */
    public function test_wb_tc_01_01_login_username_dan_password_kosong(): void
    {
        $response = $this->postJson('/api/login', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['username', 'password']);
    }

    /**
     * WB-TC-02-01: Pengujian ketika username tidak ditemukan dalam database.
     */
    public function test_wb_tc_02_01_login_username_tidak_ditemukan(): void
    {
        $response = $this->postJson('/api/login', [
            'username' => 'guru_tidak_ada',
            'password' => 'password123',
        ]);

        $response->assertStatus(401)
            ->assertJson([
                'success' => false,
                'message' => 'Username atau password salah.',
            ]);
    }

    /**
     * WB-TC-03-01: Pengujian ketika username ditemukan tetapi password tidak sesuai.
     */
    public function test_wb_tc_03_01_login_password_tidak_sesuai(): void
    {
        Guru::create([
            'nama_guru' => 'Pak Budi',
            'username' => 'guru_budi',
            'password' => 'password123',
            'status_aktif' => true,
        ]);

        $response = $this->postJson('/api/login', [
            'username' => 'guru_budi',
            'password' => 'password_salah',
        ]);

        $response->assertStatus(401)
            ->assertJson([
                'success' => false,
                'message' => 'Username atau password salah.',
            ]);

        $this->assertGuest('web');
    }

    /**
     * WB-TC-04-01: Pengujian ketika akun guru memiliki status tidak aktif.
     */
    public function test_wb_tc_04_01_login_akun_guru_tidak_aktif(): void
    {
        Guru::create([
            'nama_guru' => 'Guru Nonaktif',
            'username' => 'guru_nonaktif',
            'password' => 'password123',
            'status_aktif' => false,
        ]);

        $response = $this->postJson('/api/login', [
            'username' => 'guru_nonaktif',
            'password' => 'password123',
        ]);

        $response->assertStatus(403)
            ->assertJson([
                'success' => false,
                'message' => 'Akun guru tidak aktif. Silakan hubungi administrator.',
            ]);
    }

    /**
     * WB-TC-05-01: Pengujian ketika kredensial valid dan akun guru berstatus aktif.
     */
    public function test_wb_tc_05_01_login_kredensial_valid_dan_akun_aktif(): void
    {
        $guru = Guru::create([
            'nama_guru' => 'Pak Budi',
            'username' => 'guru_budi',
            'password' => 'password123',
            'nip' => '198501012010011001',
            'email' => 'budi@sekolah.sch.id',
            'status_aktif' => true,
        ]);

        $response = $this->postJson('/api/login', [
            'username' => 'guru_budi',
            'password' => 'password123',
        ]);

        $response->assertStatus(200);
        $this->assertAuthenticatedAs($guru, 'web');
    }

    /**
     * WB-TC-06-01: Pengujian respons login melalui request API dengan format JSON.
     */
    public function test_wb_tc_06_01_login_respons_api_json(): void
    {
        $guru = Guru::create([
            'nama_guru' => 'Pak Budi',
            'username' => 'guru_budi',
            'password' => 'password123',
            'nip' => '198501012010011001',
            'email' => 'budi@sekolah.sch.id',
            'status_aktif' => true,
        ]);

        $response = $this->postJson('/api/login', [
            'username' => 'guru_budi',
            'password' => 'password123',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Login berhasil.',
                'data' => [
                    'username' => 'guru_budi',
                    'nama_guru' => 'Pak Budi',
                ],
            ]);

        $this->assertAuthenticatedAs($guru, 'web');
    }

    /**
     * WB-TC-06-02: Pengujian response login melalui antarmuka web.
     */
    public function test_wb_tc_06_02_login_respons_antarmuka_web_redirect_dashboard(): void
    {
        $guru = Guru::create([
            'nama_guru' => 'Pak Budi',
            'username' => 'guru_budi',
            'password' => 'password123',
            'status_aktif' => true,
        ]);

        $response = $this->post('/login', [
            'username' => 'guru_budi',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($guru, 'web');
    }

    /**
     * Memastikan halaman login guru dapat diakses via web route.
     */
    public function test_halaman_login_dapat_diakses(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
    }

    /**
     * Memastikan login via form web dengan kredensial salah ditolak dan tetap di halaman login.
     */
    public function test_web_login_gagal_dengan_kredensial_tidak_sesuai(): void
    {
        Guru::create([
            'nama_guru' => 'Pak Budi',
            'username' => 'guru_budi',
            'password' => 'password123',
            'status_aktif' => true,
        ]);

        $response = $this->from('/login')->post('/login', [
            'username' => 'guru_tidak_ada',
            'password' => 'password_salah',
        ]);

        $response->assertRedirect('/login')
            ->assertSessionHasErrors(['username']);
        $this->assertGuest('web');
    }

    /**
     * Memastikan halaman dashboard tidak dapat diakses tanpa login terlebih dahulu.
     */
    public function test_dashboard_tidak_dapat_diakses_tanpa_login(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    /**
     * Memastikan guru dapat melakukan logout dan sesi dibatalkan.
     */
    public function test_guru_dapat_logout(): void
    {
        $guru = Guru::create([
            'nama_guru' => 'Pak Budi',
            'username' => 'guru_budi',
            'password' => 'password123',
            'status_aktif' => true,
        ]);

        $this->actingAs($guru, 'web');

        $response = $this->postJson('/api/logout');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Logout berhasil.',
            ]);

        $this->assertGuest('web');
    }

    /**
     * Memastikan endpoint /api/me mengembalikan identitas guru yang sedang terautentikasi.
     */
    public function test_dapat_mengambil_profil_guru_yang_sedang_login(): void
    {
        $guru = Guru::create([
            'nama_guru' => 'Pak Budi',
            'username' => 'guru_budi',
            'password' => 'password123',
            'nip' => '198501012010011001',
            'email' => 'budi@sekolah.sch.id',
            'status_aktif' => true,
        ]);

        $response = $this->actingAs($guru, 'web')->getJson('/api/me');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'id_guru' => $guru->id_guru,
                    'username' => 'guru_budi',
                    'nama_guru' => 'Pak Budi',
                ],
            ]);
    }
}
