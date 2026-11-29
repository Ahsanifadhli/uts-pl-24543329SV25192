<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Catatan;
use App\Models\Favorit;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FavoritController extends Controller
{
    // Aturan bisnis: satu pengguna paling banyak memiliki tiga catatan favorit.
    private const BATAS_FAVORIT = 3;

    public function index(Request $request): JsonResponse
    {
        $catatanIds = Favorit::where('user_id', $request->user()->id)->pluck('catatan_id');
        $catatans = Catatan::whereIn('id', $catatanIds)->get();

        return response()->json($catatans);
    }

    public function store(Request $request, Catatan $catatan): JsonResponse
    {
        $userId = $request->user()->id;

        // Catatan milik pengguna lain diperlakukan seolah tidak ada,
        // agar keberadaannya tidak terungkap.
        if ($catatan->user_id !== $userId) {
            return response()->json([
                'message' => 'Catatan tidak ditemukan.',
            ], 404);
        }

        // Catatan yang sudah menjadi favorit tidak boleh difavoritkan lagi.
        $sudahFavorit = Favorit::where('user_id', $userId)
            ->where('catatan_id', $catatan->id)
            ->exists();

        if ($sudahFavorit) {
            return response()->json([
                'message' => 'Catatan sudah menjadi favorit.',
            ], 409);
        }

        if (Favorit::where('user_id', $userId)->count() >= self::BATAS_FAVORIT) {
            return response()->json([
                'message' => 'Batas tiga catatan favorit sudah tercapai.',
            ], 422);
        }

        $favorit = Favorit::create([
            'user_id' => $userId,
            'catatan_id' => $catatan->id,
        ]);

        return response()->json($favorit, 201);
    }

    public function destroy(Request $request, Catatan $catatan): JsonResponse
    {
        Favorit::where('user_id', $request->user()->id)
            ->where('catatan_id', $catatan->id)
            ->delete();

        return response()->json([
            'message' => 'Catatan dihapus dari favorit.',
        ]);
    }
}
