<?php

namespace App\Http\Controllers\Clients;

use App\Http\Controllers\Controller;
use App\Models\Redaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RedaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // AMBIL SEMUA DATA termasuk nonaktif dan yang dihapus
        $redaksi = Redaksi::withTrashed()
            ->ordered()
            ->get()
            ->groupBy('kategori');

        // Stats dinamis berdasarkan kategori yang ada di database
        $categories = Redaksi::withTrashed()
            ->select('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        $stats = [];
        foreach ($categories as $category) {
            // Hitung semua data termasuk nonaktif dan dihapus
            $stats[$category] = Redaksi::withTrashed()->where('kategori', $category)->count();
        }

        // Tambahkan stats total
        $stats['total'] = Redaksi::withTrashed()->count();
        $stats['active'] = Redaksi::where('is_active', true)->count();
        $stats['inactive'] = Redaksi::withTrashed()->where('is_active', false)->count();
        $stats['deleted'] = Redaksi::onlyTrashed()->count();

        return response()->json([
            'success' => true,
            'data' => $redaksi,
            'stats' => $stats
        ]);
    }

    /**
     * Display the redaksi view
     */
    public function vredaksi()
    {
        // PERBAIKAN: Ambil SEMUA data termasuk nonaktif dan dihapus
        $redaksi = Redaksi::withTrashed()
            ->ordered()
            ->get()
            ->groupBy('kategori');

        // Ambil semua kategori unik untuk ditampilkan
        $kategoriList = Redaksi::withTrashed()
            ->select('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        // Stats dinamis berdasarkan kategori yang ada di database
        $stats = [];
        foreach ($kategoriList as $kategori) {
            // Hitung semua data termasuk nonaktif dan dihapus
            $stats[$kategori] = Redaksi::withTrashed()->where('kategori', $kategori)->count();
        }

        // Tambahkan stats total
        $stats['total'] = Redaksi::withTrashed()->count();
        $stats['active'] = Redaksi::where('is_active', true)->count();
        $stats['inactive'] = Redaksi::withTrashed()->where('is_active', false)->count();
        $stats['deleted'] = Redaksi::onlyTrashed()->count();

        // Peta warna untuk kategori
        $colorMap = $this->getColorMap($kategoriList);

        return view('clients.redaksi.vredaksi', compact('redaksi', 'stats', 'kategoriList', 'colorMap'));
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'jabatan' => 'required|string|max:255',
            'nama' => 'required|string|max:255',
            'keterangan' => 'nullable|string|max:500',
            'urutan' => 'required|integer|min:0',
            'kategori' => 'required|string|max:100',
            'is_active' => 'boolean'
        ]);

        $validated['is_active'] = $request->has('is_active');

        try {
            Redaksi::create($validated);
            return response()->json([
                'success' => true,
                'message' => 'Data redaksi berhasil ditambahkan'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $redaksi = Redaksi::findOrFail($id);
        
        return response()->json([
            'success' => true,
            'data' => $redaksi
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $redaksi = Redaksi::findOrFail($id);

        $validated = $request->validate([
            'jabatan' => 'required|string|max:255',
            'nama' => 'required|string|max:255',
            'keterangan' => 'nullable|string|max:500',
            'urutan' => 'required|integer|min:0',
            'kategori' => 'required|string|max:100',
            'is_active' => 'boolean'
        ]);

        $validated['is_active'] = $request->has('is_active');

        try {
            $redaksi->update($validated);
            return response()->json([
                'success' => true,
                'message' => 'Data redaksi berhasil diperbarui'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $redaksi = Redaksi::findOrFail($id);
            $redaksi->delete();

            return response()->json([
                'success' => true,
                'message' => 'Data redaksi berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Restore the specified resource from storage.
     */
    public function restore($id)
    {
        try {
            $redaksi = Redaksi::withTrashed()->findOrFail($id);
            $redaksi->restore();

            return response()->json([
                'success' => true,
                'message' => 'Data redaksi berhasil dipulihkan'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memulihkan data: ' . $e->getMessage()
            ], 500);
        }
    }


    
    /**
     * Toggle status of redaksi
     */
    public function toggleStatus($id)
    {
        try {
            $redaksi = Redaksi::findOrFail($id);
            $redaksi->update([
                'is_active' => !$redaksi->is_active
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Status berhasil diubah',
                'is_active' => $redaksi->fresh()->is_active
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengubah status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get redaksi statistics
     */
    public function getStats()
    {
        // Stats dinamis berdasarkan kategori yang ada di database
        $categories = Redaksi::select('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        $stats = [];
        foreach ($categories as $category) {
            $stats[$category] = Redaksi::where('kategori', $category)->active()->count();
        }

        // Tambahkan stats total
        $stats['total'] = Redaksi::count();
        $stats['active'] = Redaksi::active()->count();

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Bulk update status
     */
    public function bulkUpdateStatus(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:redaksi,id',
            'is_active' => 'required|boolean'
        ]);

        try {
            Redaksi::whereIn('id', $validated['ids'])->update([
                'is_active' => $validated['is_active']
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Status berhasil diperbarui untuk ' . count($validated['ids']) . ' data'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Search redaksi
     */
    public function search(Request $request)
    {
        $validated = $request->validate([
            'query' => 'required|string|min:2'
        ]);

        $redaksi = Redaksi::where('nama', 'like', '%' . $validated['query'] . '%')
            ->orWhere('jabatan', 'like', '%' . $validated['query'] . '%')
            ->orWhere('keterangan', 'like', '%' . $validated['query'] . '%')
            ->orWhere('kategori', 'like', '%' . $validated['query'] . '%')
            ->ordered()
            ->get()
            ->groupBy('kategori');

        return response()->json([
            'success' => true,
            'data' => $redaksi
        ]);
    }

    /**
     * Get redaksi by kategori
     */
    public function getByKategori($kategori)
    {
        $redaksi = Redaksi::where('kategori', $kategori)
            ->active()
            ->ordered()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $redaksi
        ]);
    }

    /**
     * Get all unique categories
     */
    public function getCategories()
    {
        $categories = Redaksi::select('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        return response()->json([
            'success' => true,
            'data' => $categories
        ]);
    }

    /**
     * Get color map for categories
     */
    private function getColorMap($categories)
    {
        $defaultColors = [
            '#3b82f6', // Biru
            '#10b981', // Hijau
            '#f59e0b', // Kuning
            '#8b5cf6', // Ungu
            '#ef4444', // Merah
            '#06b6d4', // Cyan
            '#84cc16', // Lime
            '#f97316', // Orange
            '#6366f1', // Indigo
            '#ec4899', // Pink
            '#14b8a6', // Teal
            '#f43f5e', // Rose
            '#8b5cf6', // Violet
            '#06b6d4', // Sky
            '#84cc16', // Lime
        ];

        $colorMap = [];
        $colorIndex = 0;

        foreach ($categories as $category) {
            $colorMap[$category] = $defaultColors[$colorIndex % count($defaultColors)];
            $colorIndex++;
        }

        return $colorMap;
    }
}