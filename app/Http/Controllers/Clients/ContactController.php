<?php

namespace App\Http\Controllers\Clients;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $client = auth('client')->user();
        
        if ($client->position === 'Administrator') {
            $contacts = Contact::with('client')
                ->latest()
                ->paginate(10);
        } else {
            $contacts = Contact::where('client_id', $client->id)
                ->latest()
                ->paginate(10);
        }

        // Stats untuk Administrator
        $stats = [];
        if ($client->position === 'Administrator') {
            $stats = [
                'total' => Contact::count(),
                'active' => Contact::active()->count(),
                'inactive' => Contact::where('is_active', false)->count(),
                'deleted' => Contact::onlyTrashed()->count()
            ];
        }

        // Aktivitas terbaru
        $recentActivities = $this->getRecentActivities();

        return view('clients.contacts.vkontak', compact('contacts', 'stats', 'recentActivities'));
    }

    /**
     * Store a newly created resource in storage.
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
            'is_active' => 'boolean'
        ]);

        try {
            $contactData = $request->all();
            
            // DEBUG: Lihat data yang diterima
            \Log::info('Contact Store Data:', $contactData);
            \Log::info('User ID:', ['user_id' => auth('client')->id()]);
            
            // Jika bukan admin, set client_id dari user yang login
            // Jika admin, ambil client_id dari request atau set default
            if (auth('client')->user()->position !== 'Administrator') {
                $contactData['client_id'] = auth('client')->id();
                \Log::info('Set client_id for non-admin:', ['client_id' => auth('client')->id()]);
            } else {
                // Untuk admin, jika tidak ada client_id di request, set ke admin sendiri
                if (!isset($contactData['client_id']) || empty($contactData['client_id'])) {
                    $contactData['client_id'] = auth('client')->id();
                }
                \Log::info('Set client_id for admin:', ['client_id' => $contactData['client_id']]);
            }

            \Log::info('Final contact data before create:', $contactData);

            $contact = Contact::create($contactData);

            return response()->json([
                'success' => true,
                'message' => 'Kontak berhasil ditambahkan',
                'data' => $contact
            ]);
        } catch (\Exception $e) {
            \Log::error('Contact Store Error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan kontak: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Contact $contact)
    {
        // Authorization check
        if (auth('client')->user()->position !== 'Administrator' && 
            $contact->client_id !== auth('client')->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk mengubah kontak ini'
            ], 403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'position' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'notes' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        try {
            $contact->update($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Kontak berhasil diperbarui',
                'data' => $contact
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui kontak: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Contact $contact)
    {
        // Authorization check
        if (auth('client')->user()->position !== 'Administrator' && 
            $contact->client_id !== auth('client')->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk menghapus kontak ini'
            ], 403);
        }

        try {
            $contact->delete();

            return response()->json([
                'success' => true,
                'message' => 'Kontak berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus kontak: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Restore the specified soft deleted resource.
     */
    public function restore($id)
    {
        // Hanya admin yang bisa restore
        if (auth('client')->user()->position !== 'Administrator') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya Administrator yang dapat memulihkan kontak'
            ], 403);
        }

        try {
            $contact = Contact::withTrashed()->findOrFail($id);
            $contact->restore();

            return response()->json([
                'success' => true,
                'message' => 'Kontak berhasil dipulihkan'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memulihkan kontak: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get recent activities for dashboard
     */
    private function getRecentActivities()
    {
        $activities = [];
        
        // Aktivitas kontak terbaru
        $recentContacts = Contact::with('client')
            ->latest()
            ->take(5)
            ->get();

        foreach ($recentContacts as $contact) {
            $activities[] = [
                'icon' => 'user-plus',
                'color' => 'blue',
                'text' => "Kontak {$contact->name} ditambahkan",
                'time' => $contact->created_at->diffForHumans(),
                'user' => $contact->client->name
            ];
        }

        return $activities;
    }
}