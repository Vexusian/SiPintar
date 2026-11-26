<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MataPelajaranController extends Controller
{
    /**
     * Menampilkan daftar seluruh mata pelajaran beserta relasi guru pengampu.
     * Mencegah masalah query N+1 dengan eager loading `with('guru')`.
     */
    public function index(Request $request): JsonResponse
    {
        $query = MataPelajaran::with('guru:id_guru,nama_guru,nip,email');

        // Filter status aktif jika diminta
        if ($request->has('status_aktif')) {
            $query->where('status_aktif', $request->boolean('status_aktif'));
        }

        // Filter berdasarkan guru pengampu
        if ($request->filled('id_guru')) {
            $query->where('id_guru', $request->integer('id_guru'));
        }

        // Pencarian nama mata pelajaran
        if ($request->filled('search')) {
            $query->where('nama_mapel', 'like', '%' . $request->search . '%');
        }

        $data = $query->get();

        return response()->json([
            'success' => true,
            'data' => $data,
        ], 200);
    }

    /**
     * Menyimpan data mata pelajaran baru ke basis data.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama_mapel' => 'required|string|max:50',
            'id_guru' => 'required|integer|exists:guru,id_guru',
            'kkm' => 'nullable|numeric|between:0,100',
            'jam_pelajaran' => 'nullable|integer|min:1|max:20',
            'status_aktif' => 'nullable|boolean',
            'kurikulum' => 'nullable|string|max:50',
        ], [
            'nama_mapel.required' => 'Nama mata pelajaran wajib diisi.',
            'nama_mapel.max' => 'Nama mata pelajaran maksimal 50 karakter.',
            'id_guru.required' => 'ID Guru pengampu wajib diisi.',
            'id_guru.exists' => 'Guru yang dipilih tidak terdaftar di sistem.',
            'kkm.numeric' => 'Nilai KKM harus berupa angka.',
            'kkm.between' => 'Nilai KKM harus berada di antara 0 dan 100.',
        ]);

        $mapel = MataPelajaran::create($validated);
        $mapel->load('guru:id_guru,nama_guru,nip,email');

        return response()->json([
            'success' => true,
            'message' => 'Mata pelajaran berhasil ditambahkan.',
            'data' => $mapel,
        ], 201);
    }

    /**
     * Menampilkan detail satu mata pelajaran berdasarkan ID.
     */
    public function show(mixed $id): JsonResponse
    {
        $mapel = $id instanceof MataPelajaran ? $id : MataPelajaran::find($id);

        if (! $mapel) {
            return response()->json([
                'success' => false,
                'message' => 'Mata pelajaran tidak ditemukan.',
            ], 404);
        }

        $mapel->loadMissing('guru:id_guru,nama_guru,nip,email');

        return response()->json([
            'success' => true,
            'data' => $mapel,
        ], 200);
    }

    /**
     * Memperbarui data mata pelajaran yang telah ada.
     */
    public function update(Request $request, mixed $id): JsonResponse
    {
        $mapel = $id instanceof MataPelajaran ? $id : MataPelajaran::find($id);

        if (! $mapel) {
            return response()->json([
                'success' => false,
                'message' => 'Mata pelajaran tidak ditemukan.',
            ], 404);
        }

        $validated = $request->validate([
            'nama_mapel' => 'sometimes|required|string|max:50',
            'id_guru' => 'sometimes|required|integer|exists:guru,id_guru',
            'kkm' => 'nullable|numeric|between:0,100',
            'jam_pelajaran' => 'nullable|integer|min:1|max:20',
            'status_aktif' => 'nullable|boolean',
            'kurikulum' => 'nullable|string|max:50',
        ], [
            'nama_mapel.required' => 'Nama mata pelajaran wajib diisi.',
            'nama_mapel.max' => 'Nama mata pelajaran maksimal 50 karakter.',
            'id_guru.exists' => 'Guru yang dipilih tidak terdaftar di sistem.',
            'kkm.numeric' => 'Nilai KKM harus berupa angka.',
            'kkm.between' => 'Nilai KKM harus berada di antara 0 dan 100.',
        ]);

        $mapel->update($validated);
        $mapel->load('guru:id_guru,nama_guru,nip,email');

        return response()->json([
            'success' => true,
            'message' => 'Mata pelajaran berhasil diperbarui.',
            'data' => $mapel,
        ], 200);
    }

    /**
     * Menghapus data mata pelajaran.
     * Mencegah penghapusan jika mata pelajaran sudah memiliki relasi nilai siswa.
     */
    public function destroy(mixed $id): JsonResponse
    {
        $mapel = $id instanceof MataPelajaran ? $id : MataPelajaran::find($id);

        if (! $mapel) {
            return response()->json([
                'success' => false,
                'message' => 'Mata pelajaran tidak ditemukan.',
            ], 404);
        }

        // Cek integritas relasi nilai siswa
        if ($mapel->siswaMataPelajaran()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Mata pelajaran tidak dapat dihapus karena sudah memiliki data nilai siswa.',
            ], 409);
        }

        $mapel->delete();

        return response()->json([
            'success' => true,
            'message' => 'Mata pelajaran berhasil dihapus.',
        ], 200);
    }
}
