<?php

namespace Tests\Feature;

use App\Models\Guru;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Memastikan halaman login guru dapat diakses via web route.
     */
    public function test_halaman_login_dapat_diakses(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
    }

    /**
     * Memastikan login via form web dengan kredensial valid mengarahkan ke dashboard.
     */
    public function test_web_login_berhasil_redirect_ke_dashboard_dengan_kredensial_valid(): void
    {
        $guru = Guru::create([
            'nama_guru' => 'Pak Budi',
            'username' => 'pakbudi',
            'password' => 'rahasia123',
            'status_aktif' => true,
        ]);

        $response = $this->post('/login', [
            'username' => 'pakbudi',
            'password' => 'rahasia123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($guru, 'web');
    }

    /**
     * Memastikan login via form web dengan kredensial salah ditolak dan tetap di halaman login.
     */
    public function test_web_login_gagal_dengan_kredensial_tidak_sesuai(): void
    {
        Guru::create([
            'nama_guru' => 'Pak Budi',
            'username' => 'pakbudi',
            'password' => 'rahasia123',
            'status_aktif' => true,
        ]);

        $response = $this->from('/login')->post('/login', [
            'username' => 'sembarang',
            'password' => 'asal',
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
     * Memastikan guru dapat berhasil login dengan username dan password yang valid.
     */
    public function test_guru_dapat_login_dengan_kredensial_valid(): void
    {
        $guru = Guru::create([
            'nama_guru' => 'Pak Budi',
            'username' => 'pakbudi',
            'password' => 'rahasia123',
            'nip' => '198501012010011001',
            'email' => 'budi@sekolah.sch.id',
            'status_aktif' => true,
        ]);

        $response = $this->postJson('/api/login', [
            'username' => 'pakbudi',
            'password' => 'rahasia123',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Login berhasil.',
                'data' => [
                    'username' => 'pakbudi',
                    'nama_guru' => 'Pak Budi',
                ],
            ]);

        $this->assertAuthenticatedAs($guru, 'web');
    }

    /**
     * Memastikan guru gagal login jika password salah.
     */
    public function test_guru_gagal_login_dengan_password_salah(): void
    {
        Guru::create([
            'nama_guru' => 'Pak Budi',
            'username' => 'pakbudi',
            'password' => 'rahasia123',
            'status_aktif' => true,
        ]);

        $response = $this->postJson('/api/login', [
            'username' => 'pakbudi',
            'password' => 'passwordsalah',
        ]);

        $response->assertStatus(401)
            ->assertJson([
                'success' => false,
                'message' => 'Username atau password salah.',
            ]);

        $this->assertGuest('web');
    }

    /**
     * Memastikan respon gagal jika username tidak ditemukan di basis data.
     */
    public function test_guru_gagal_login_dengan_username_tidak_terdaftar(): void
    {
        $response = $this->postJson('/api/login', [
            'username' => 'unknown_guru',
            'password' => 'rahasia123',
        ]);

        $response->assertStatus(401)
            ->assertJson([
                'success' => false,
                'message' => 'Username atau password salah.',
            ]);
    }

    /**
     * Memastikan validasi mewajibkan input username dan password.
     */
    public function test_login_membutuhkan_username_dan_password(): void
    {
        $response = $this->postJson('/api/login', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['username', 'password']);
    }

    /**
     * Memastikan akun guru dengan status nonaktif dilarang untuk login.
     */
    public function test_guru_tidak_aktif_tidak_dapat_login(): void
    {
        Guru::create([
            'nama_guru' => 'Guru Nonaktif',
            'username' => 'gurunonaktif',
            'password' => 'password123',
            'status_aktif' => false,
        ]);

        $response = $this->postJson('/api/login', [
            'username' => 'gurunonaktif',
            'password' => 'password123',
        ]);

        $response->assertStatus(403)
            ->assertJson([
                'success' => false,
                'message' => 'Akun guru tidak aktif. Silakan hubungi administrator.',
            ]);
    }

    /**
     * Memastikan guru dapat melakukan logout dan sesi dibatalkan.
     */
    public function test_guru_dapat_logout(): void
    {
        $guru = Guru::create([
            'nama_guru' => 'Pak Budi',
            'username' => 'pakbudi',
            'password' => 'rahasia123',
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
            'username' => 'pakbudi',
            'password' => 'rahasia123',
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
                    'username' => 'pakbudi',
                    'nama_guru' => 'Pak Budi',
                ],
            ]);
    }
}
