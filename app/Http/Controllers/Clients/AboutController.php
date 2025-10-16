<?php

namespace App\Http\Controllers\Clients;

use App\Http\Controllers\Controller;
use App\Models\About;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AboutController extends Controller
{
    public function index()
    {
        $client = Auth::guard('client')->user();
        
        // Stats untuk Administrator
        $stats = [];
        if ($client->position === 'Administrator') {
            $stats = [
                'total' => About::count(),
                'active' => About::where('is_active', true)->count(),
                'inactive' => About::where('is_active', false)->count(),
            ];
        }

        // Query berdasarkan role
        if ($client->position === 'Administrator') {
            $abouts = About::with('client')
                ->latest()
                ->paginate(10);
        } else {
            $abouts = About::where('client_id', $client->id)
                ->latest()
                ->paginate(10);
        }

        // Recent activities untuk Administrator
        $recentActivities = [];
        if ($client->position === 'Administrator') {
            $recentActivities = $this->getRecentActivities();
        }

        return view('clients.about.vtentang', compact('abouts', 'stats', 'recentActivities'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',
            'values' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            $data = $request->all();
            $data['client_id'] = Auth::guard('client')->id();

            // Handle image upload
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('about-images', 'public');
                $data['image'] = $imagePath;
            }

            About::create($data);

            return response()->json([
                'success' => true,
                'message' => 'About berhasil ditambahkan'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, About $about)
    {
        // Authorization check
        if (Auth::guard('client')->user()->position !== 'Administrator' && 
            $about->client_id !== Auth::guard('client')->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk mengubah data ini'
            ], 403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',
            'values' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            $data = $request->all();

            // Handle image upload
            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($about->image) {
                    \Storage::disk('public')->delete($about->image);
                }
                
                $imagePath = $request->file('image')->store('about-images', 'public');
                $data['image'] = $imagePath;
            }

            $about->update($data);

            return response()->json([
                'success' => true,
                'message' => 'About berhasil diperbarui'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy(About $about)
    {
        // Authorization check
        if (Auth::guard('client')->user()->position !== 'Administrator' && 
            $about->client_id !== Auth::guard('client')->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk menghapus data ini'
            ], 403);
        }

        try {
            // Hapus gambar jika ada
            if ($about->image) {
                \Storage::disk('public')->delete($about->image);
            }
            
            // Hapus permanen data about
            $about->forceDelete();

            return response()->json([
                'success' => true,
                'message' => 'About berhasil dihapus permanen'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    private function getRecentActivities()
    {
        $activities = [];
        
        // Get recent about activities (last 5)
        $recentAbouts = About::with('client')
            ->latest()
            ->limit(5)
            ->get();

        foreach ($recentAbouts as $about) {
            $status = $about->is_active ? 'aktif' : 'tidak aktif';
            $activities[] = [
                'text' => "About '{$about->title}' {$status}",
                'time' => $about->updated_at->diffForHumans(),
                'user' => $about->client->name,
                'icon' => $about->is_active ? 'check-circle' : 'pause-circle',
                'color' => $about->is_active ? 'green' : 'yellow'
            ];
        }

        return $activities;
    }
}