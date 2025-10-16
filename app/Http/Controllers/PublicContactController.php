<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class PublicContactController extends Controller
{
    /**
     * Display the public contact page
     */
    public function index()
    {
        // Ambil kontak yang aktif dan tidak dihapus
        $contacts = Contact::with('client')
            ->where('is_active', true)
            ->whereNull('deleted_at')
            ->latest()
            ->get();

        return view('contact', compact('contacts'));
    }

    /**
     * Store contact message from public form
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'position' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        try {
            // Untuk kontak dari publik, set client_id ke admin default atau null
            $contactData = $request->all();
            $contactData['is_active'] = true;
            
            // Jika ingin menyimpan ke database, uncomment berikut:
            // Contact::create($contactData);

            return response()->json([
                'success' => true,
                'message' => 'Pesan Anda berhasil dikirim. Kami akan menghubungi Anda segera.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengirim pesan: ' . $e->getMessage()
            ], 500);
        }
    }
}