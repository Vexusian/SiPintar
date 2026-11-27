<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

abstract class NilaiRequest extends FormRequest
{
    /**
     * Menentukan apakah pengguna diizinkan melakukan request ini.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi bersama untuk penyimpanan dan pembaruan nilai siswa.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'id_siswa' => ['required', 'integer', 'exists:siswa,id_siswa'],
            'id_mapel' => ['required', 'integer', 'exists:mata_pelajaran,id_mapel'],
            'nilai' => ['required', 'numeric', 'between:0,100'],
        ];
    }

    /**
     * Pesan error validasi kustom.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'id_siswa.required' => 'Siswa wajib dipilih.',
            'id_siswa.integer' => 'ID siswa tidak valid.',
            'id_siswa.exists' => 'Siswa yang dipilih tidak terdaftar di sistem.',
            'id_mapel.required' => 'Mata pelajaran wajib dipilih.',
            'id_mapel.integer' => 'ID mata pelajaran tidak valid.',
            'id_mapel.exists' => 'Mata pelajaran yang dipilih tidak terdaftar di sistem.',
            'nilai.required' => 'Nilai wajib diisi.',
            'nilai.numeric' => 'Nilai harus berupa angka.',
            'nilai.between' => 'Nilai harus berada di antara 0 dan 100.',
        ];
    }
}
