<?php

namespace App\Http\Controllers;

use App\Models\Redaksi;
use Illuminate\Http\Request;

class PublicRedaksiController extends Controller
{
    /**
     * Display the public redaksi page
     */
    public function index()
    {
        // Ambil data redaksi yang aktif dan tidak dihapus, diurutkan
        $redaksi = Redaksi::active()
            ->ordered()
            ->get()
            ->groupBy('kategori');

        return view('redaksi', compact('redaksi'));
    }

    /**
     * API endpoint untuk mendapatkan data redaksi (JSON)
     */
    public function getRedaksiData()
    {
        try {
            // Ambil data redaksi yang aktif untuk frontend
            $redaksi = Redaksi::active()
                ->ordered()
                ->get()
                ->groupBy('kategori');

            return response()->json([
                'success' => true,
                'data' => $redaksi,
                'message' => 'Data redaksi berhasil diambil'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat data redaksi: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get redaksi statistics for public
     */
    public function getStats()
    {
        try {
            $stats = [
                'total' => Redaksi::active()->count(),
                'categories' => Redaksi::active()->distinct('kategori')->count('kategori')
            ];

            return response()->json([
                'success' => true,
                'data' => $stats
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat statistik: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get redaksi by specific kategori
     */
    public function getByKategori($kategori)
    {
        try {
            $redaksi = Redaksi::active()
                ->where('kategori', $kategori)
                ->ordered()
                ->get();

            return response()->json([
                'success' => true,
                'data' => $redaksi,
                'kategori' => $kategori
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat data kategori: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Search redaksi for public
     */
    public function search(Request $request)
    {
        try {
            $request->validate([
                'query' => 'required|string|min:2'
            ]);

            $redaksi = Redaksi::active()
                ->where(function($query) use ($request) {
                    $query->where('nama', 'like', '%' . $request->query . '%')
                          ->orWhere('jabatan', 'like', '%' . $request->query . '%')
                          ->orWhere('keterangan', 'like', '%' . $request->query . '%')
                          ->orWhere('kategori', 'like', '%' . $request->query . '%');
                })
                ->ordered()
                ->get()
                ->groupBy('kategori');

            return response()->json([
                'success' => true,
                'data' => $redaksi,
                'query' => $request->query
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal melakukan pencarian: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get all unique categories for public
     */
    public function getCategories()
    {
        try {
            $categories = Redaksi::active()
                ->select('kategori')
                ->distinct()
                ->orderBy('kategori')
                ->pluck('kategori');

            return response()->json([
                'success' => true,
                'data' => $categories
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat kategori: ' . $e->getMessage()
            ], 500);
        }
    }
}