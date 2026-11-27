<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    /**
     * Menampilkan daftar siswa (read-only) sesuai rancangan fitur utama.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Siswa::query()->select(['id_siswa', 'nama_siswa', 'nis']);

        if ($request->filled('search')) {
            $keyword = $request->string('search')->toString();
            $query->where(function ($q) use ($keyword): void {
                $q->where('nama_siswa', 'like', "%{$keyword}%")
                    ->orWhere('nis', 'like', "%{$keyword}%");
            });
        }

        return response()->json([
            'success' => true,
            'data' => $query->orderBy('id_siswa')->get(),
        ], 200);
    }
}
