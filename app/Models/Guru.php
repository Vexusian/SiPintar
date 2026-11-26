<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;

#[Fillable(['nama_guru', 'nip', 'email', 'username', 'password', 'status_aktif'])]
#[Hidden(['password', 'remember_token'])]
class Guru extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Nama tabel basis data yang digunakan oleh model.
     * Sesuai migrasi `create_guru_table`.
     *
     * @var string
     */
    protected $table = 'guru';

    /**
     * Primary key untuk tabel guru.
     * Sesuai migrasi `create_guru_table`: id_guru.
     *
     * @var string
     */
    protected $primaryKey = 'id_guru';

    /**
     * Menandakan bahwa primary key auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = true;

    /**
     * Tipe data primary key.
     *
     * @var string
     */
    protected $keyType = 'int';

    /**
     * Menandakan penggunaan kolom created_at dan updated_at.
     *
     * @var bool
     */
    public $timestamps = true;

    /**
     * Atribut yang dapat diisi secara massal (mass assignable).
     * Sesuai migrasi `create_guru_table` dan `add_nip_email_status_aktif_to_guru_table`.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama_guru',
        'nip',
        'email',
        'username',
        'password',
        'status_aktif',
    ];

    /**
     * Atribut yang disembunyikan saat serialisasi (array/JSON).
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Format casting tipe data atribut sesuai skema migrasi basis data.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id_guru' => 'integer',
            'status_aktif' => 'boolean',
            'password' => 'hashed',
        ];
    }

    /**
     * Relasi one-to-many ke entitas Mata_Pelajaran.
     * Satu guru dapat mengampu satu atau lebih mata pelajaran.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function mataPelajaran(): HasMany
    {
        return $this->hasMany(MataPelajaran::class, 'id_guru', 'id_guru');
    }

    /**
     * Memverifikasi login guru berdasarkan username dan password
     * sesuai spesifikasi Class Diagram (+ login(username, password): boolean).
     *
     * @param string $username
     * @param string $password
     * @return bool
     */
    public function login(string $username, string $password): bool
    {
        if ($this->exists) {
            return $this->username === $username && Hash::check($password, $this->password);
        }

        $guru = static::where('username', $username)->first();

        return $guru ? Hash::check($password, $guru->password) : false;
    }
}
