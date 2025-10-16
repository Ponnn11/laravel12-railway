<?php

namespace App\Http\Controllers;

use App\Models\About;
use Illuminate\Http\Request;

class PublicAboutController extends Controller
{
    /**
     * Display the public about page
     */
    public function index()
    {
        // Ambil data about yang aktif dan tidak dihapus
        $abouts = About::with('client')
            ->where('is_active', true)
            ->whereNull('deleted_at')
            ->latest()
            ->get();

        return view('about', compact('abouts'));
    }

    /**
     * Display a specific about entry
     */
    public function show($id)
    {
        $about = About::with('client')
            ->where('id', $id)
            ->where('is_active', true)
            ->whereNull('deleted_at')
            ->firstOrFail();

        return view('about.show', compact('about'));
    }

    /**
     * Store about message from public form (jika ada form kontak di halaman about)
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        try {
            // Simpan pesan dari publik (bisa disimpan di tabel terpisah untuk inquiries)
            // Contoh: AboutInquiry::create($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Pesan Anda berhasil dikirim. Terima kasih telah menghubungi PMI Banten.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengirim pesan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get about data for API (jika diperlukan)
     */
    public function getAboutData()
    {
        $abouts = About::with('client')
            ->where('is_active', true)
            ->whereNull('deleted_at')
            ->select('id', 'title', 'description', 'vision', 'mission', 'values', 'image', 'position', 'email', 'phone', 'address', 'notes', 'created_at')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $abouts,
            'message' => 'Data about berhasil diambil'
        ]);
    }

    /**
     * Search about data
     */
    public function search(Request $request)
    {
        $query = $request->get('q');

        $abouts = About::with('client')
            ->where('is_active', true)
            ->whereNull('deleted_at')
            ->where(function($q) use ($query) {
                $q->where('title', 'like', '%' . $query . '%')
                  ->orWhere('description', 'like', '%' . $query . '%')
                  ->orWhere('vision', 'like', '%' . $query . '%')
                  ->orWhere('mission', 'like', '%' . $query . '%')
                  ->orWhere('values', 'like', '%' . $query . '%')
                  ->orWhere('position', 'like', '%' . $query . '%');
            })
            ->latest()
            ->get();

        return view('about', compact('abouts', 'query'));
    }
}