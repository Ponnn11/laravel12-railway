<?php

namespace App\Http\Controllers\Clients;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use App\Models\Client;

class MemberController extends Controller
{
    /* ---------- ADMIN / MANAJEMEN AREA ---------- */

    public function index()
    {
        $currentUser = auth('client')->user();
        
        // Filter data berdasarkan position user yang login
        if ($currentUser->position === 'Administrator') {
            // Administrator bisa melihat semua client
            $clients = Client::withTrashed()
                             ->latest()
                             ->paginate(20);
        } else {
            // Non-Administrator hanya bisa melihat data mereka sendiri
            $clients = Client::where('id', $currentUser->id)
                             ->latest()
                             ->paginate(20);
        }

        /* ---------- AKTIVITAS OTOMATIS ---------- */
        $recentActivities = $this->getRecentActivities();

        return view('clients.member.vmember', compact('clients', 'recentActivities'));
    }

    public function vmember()
    {
        $currentUser = auth('client')->user();
        
        // Filter data berdasarkan position user yang login
        if ($currentUser->position === 'Administrator') {
            $clients = Client::withTrashed()
                             ->latest()
                             ->paginate(20);
        } else {
            $clients = Client::where('id', $currentUser->id)
                             ->latest()
                             ->paginate(20);
        }

        /* ---------- AKTIVITAS OTOMATIS ---------- */
        $recentActivities = $this->getRecentActivities();

        return view('clients.member.vmember', compact('clients', 'recentActivities'));
    }

    public function store(Request $request)
    {
        // Hanya Administrator yang bisa menambah client
        $currentUser = auth('client')->user();
        if ($currentUser->position !== 'Administrator') {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki izin untuk menambah client.'
            ], 403);
        }

        $validated = $request->validate($this->rules());

        $validated['password'] = Hash::make($validated['password']);

        // Hanya Administrator yang bisa set is_admin
        if ($currentUser->position !== 'Administrator') {
            $validated['is_admin'] = false;
        }

        if ($request->hasFile('avatar')) {
            $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $client = Client::create($validated);

        // Set cache untuk aktivitas baru
        Cache::put('client.created.' . $client->id, true, 3600); // 1 jam

        return response()->json([
            'success' => true,
            'message' => 'Client berhasil ditambahkan.',
            'data'    => $client
        ]);
    }

    public function update(Request $request, Client $client)
    {
        // Validasi hak akses update
        $currentUser = auth('client')->user();
        if ($currentUser->position !== 'Administrator' && $currentUser->id !== $client->id) {
            return response()->json([
                'success' => false,
                'message' => 'Anda hanya dapat mengedit profil sendiri.'
            ], 403);
        }

        $validated = $request->validate($this->rules($client->id));

        // Hanya Administrator yang bisa mengubah status admin
        if ($currentUser->position !== 'Administrator') {
            unset($validated['is_admin']);
            unset($validated['position']);
        }

        // Handle password
        if (empty($validated['password'])) {
            unset($validated['password']);
        } else {
            $validated['password'] = Hash::make($validated['password']);
        }

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            if ($client->avatar && Storage::disk('public')->exists($client->avatar)) {
                Storage::disk('public')->delete($client->avatar);
            }
            $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
            
            // Set cache untuk update avatar
            Cache::put('client.avatar_updated.' . $client->id, true, 3600);
        }

        // Handle remove avatar request
        if ($request->has('remove_avatar') && $request->remove_avatar === 'true') {
            if ($client->avatar && Storage::disk('public')->exists($client->avatar)) {
                Storage::disk('public')->delete($client->avatar);
            }
            $validated['avatar'] = null;
            
            // Set cache untuk hapus avatar
            Cache::put('client.avatar_removed.' . $client->id, true, 3600);
        }

        // Set cache untuk update biasa
        if (!$request->hasFile('avatar') && !$request->has('remove_avatar')) {
            Cache::put('client.updated.' . $client->id, true, 3600);
        }

        $client->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Client berhasil diperbarui.',
            'data'    => $client->fresh()
        ]);
    }

    public function destroy(Client $client)
    {
        // Hanya Administrator yang bisa menghapus client
        $currentUser = auth('client')->user();
        if ($currentUser->position !== 'Administrator') {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki izin untuk menghapus client.'
            ], 403);
        }

        // Set cache untuk aktivitas hapus
        Cache::put('client.deleted.' . $client->id, true, 3600);

        $client->delete();

        return response()->json([
            'success' => true,
            'message' => 'Client berhasil dihapus.'
        ]);
    }

    public function restore($id)
    {
        // Hanya Administrator yang bisa memulihkan client
        $currentUser = auth('client')->user();
        if ($currentUser->position !== 'Administrator') {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki izin untuk memulihkan client.'
            ], 403);
        }

        $client = Client::onlyTrashed()->findOrFail($id);
        
        // Set cache untuk aktivitas restore
        Cache::put('client.restored.' . $client->id, true, 3600);

        $client->restore();

        return response()->json([
            'success' => true,
            'message' => 'Client berhasil dipulihkan.',
            'data'    => $client->fresh()
        ]);
    }

    /* ---------- CLIENT AREA (FRONT-END) ---------- */

    public function show(Client $client)
    {
        // Validasi hak akses
        $currentUser = auth('client')->user();
        if ($currentUser->position !== 'Administrator' && $currentUser->id !== $client->id) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return view('clients.member.show', compact('client'));
    }

    public function vcUpdate(Request $request)
    {
        $client = auth('client')->user();

        // Hapus position dan is_admin jika bukan Administrator
        if ($client->position !== 'Administrator') {
            $request->request->remove('position');
            $request->request->remove('is_admin');
        }

        $validated = $request->validate($this->rules($client->id));

        if (empty($validated['password'])) {
            unset($validated['password']);
        } else {
            $validated['password'] = Hash::make($validated['password']);
        }

        if ($request->hasFile('avatar')) {
            if ($client->avatar && Storage::disk('public')->exists($client->avatar)) {
                Storage::disk('public')->delete($client->avatar);
            }
            $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
            
            // Set cache untuk update avatar
            Cache::put('client.avatar_updated.' . $client->id, true, 3600);
        }

        // Set cache untuk update profil
        Cache::put('client.profile_updated.' . $client->id, true, 3600);

        $client->update($validated);

        return redirect()->back()
                         ->with('success', 'Profil berhasil diperbarui.');
    }

    /* ---------- VALIDATION RULES ---------- */

    private function rules(?int $ignoreId = null): array
    {
        $uniqueEmail = 'unique:clients,email';
        if ($ignoreId) $uniqueEmail .= ',' . $ignoreId;

        return [
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|' . $uniqueEmail,
            'password'  => 'nullable|string|min:6|confirmed',
            'avatar'    => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'phone'     => 'nullable|string|max:20',
            'position'  => 'nullable|string|max:60',
            'address'   => 'nullable|string',
            'about'     => 'nullable|string',
            'is_admin'  => 'nullable|boolean',
        ];
    }

    /* ---------- ACTIVITY LOG METHODS ---------- */

    /**
     * Get recent activities for clients
     */
    private function getRecentActivities()
    {
        $currentUser = auth('client')->user();
        
        if ($currentUser->position === 'Administrator') {
            // Administrator bisa melihat semua client activities
            $clients = Client::withTrashed()
                           ->latest()
                           ->limit(7)
                           ->get();
        } else {
            // Non-Administrator hanya bisa melihat aktivitas mereka sendiri
            $clients = Client::where('id', $currentUser->id)
                           ->latest()
                           ->limit(7)
                           ->get();
        }

        return $clients->map(function ($client) {
            /* 1. Baru dibuat */
            if (Cache::has('client.created.' . $client->id)) {
                $icon = 'user-plus';
                $color = 'green';
                $text = 'Client baru "' . $client->name . '" ditambahkan';
                Cache::forget('client.created.' . $client->id); // Hapus cache setelah ditampilkan
            }
            /* 2. Baru dihapus (soft delete) */
            elseif (Cache::has('client.deleted.' . $client->id)) {
                $icon = 'user-times';
                $color = 'red';
                $text = 'Client "' . $client->name . '" dihapus';
                Cache::forget('client.deleted.' . $client->id);
            }
            /* 3. Baru dipulihkan */
            elseif (Cache::has('client.restored.' . $client->id)) {
                $icon = 'user-check';
                $color = 'purple';
                $text = 'Client "' . $client->name . '" dipulihkan';
                Cache::forget('client.restored.' . $client->id);
            }
            /* 4. Avatar diperbarui */
            elseif (Cache::has('client.avatar_updated.' . $client->id)) {
                $icon = 'image';
                $color = 'blue';
                $text = 'Avatar client "' . $client->name . '" diperbarui';
                Cache::forget('client.avatar_updated.' . $client->id);
            }
            /* 5. Avatar dihapus */
            elseif (Cache::has('client.avatar_removed.' . $client->id)) {
                $icon = 'trash';
                $color = 'orange';
                $text = 'Avatar client "' . $client->name . '" dihapus';
                Cache::forget('client.avatar_removed.' . $client->id);
            }
            /* 6. Profil diperbarui (non-admin) */
            elseif (Cache::has('client.profile_updated.' . $client->id)) {
                $icon = 'user-edit';
                $color = 'teal';
                $text = 'Profil "' . $client->name . '" diperbarui';
                Cache::forget('client.profile_updated.' . $client->id);
            }
            /* 7. Data diperbarui (admin) */
            elseif (Cache::has('client.updated.' . $client->id)) {
                $icon = 'edit';
                $color = 'blue';
                $text = 'Data client "' . $client->name . '" diperbarui';
                Cache::forget('client.updated.' . $client->id);
            }
            /* 8. Status admin berubah */
            elseif ($client->wasChanged('is_admin')) {
                $icon = 'user-shield';
                $color = $client->is_admin ? 'green' : 'yellow';
                $status = $client->is_admin ? 'menjadi Admin' : 'menjadi Regular';
                $text = 'Status client "' . $client->name . '" diubah ' . $status;
            }
            /* 9. Default - client dibuat */
            else {
                $icon = 'user-plus';
                $color = 'gray';
                $text = 'Client "' . $client->name . '" terdaftar';
            }

            // Tambahkan info email dalam teks
            $text .= ' (' . $client->email . ')';

            // Tambahkan info position jika ada
            if ($client->position) {
                $text .= ' - ' . $client->position;
            }

            return [
                'icon' => $icon,
                'color' => $color,
                'text' => $text,
                'time' => $client->updated_at->diffForHumans(),
                'user' => $client->name
            ];
        });
    }

    /**
     * Clear all activity caches (untuk maintenance)
     */
    public function clearActivityCaches()
    {
        $clients = Client::withTrashed()->get();
        
        foreach ($clients as $client) {
            Cache::forget('client.created.' . $client->id);
            Cache::forget('client.updated.' . $client->id);
            Cache::forget('client.deleted.' . $client->id);
            Cache::forget('client.restored.' . $client->id);
            Cache::forget('client.avatar_updated.' . $client->id);
            Cache::forget('client.avatar_removed.' . $client->id);
            Cache::forget('client.profile_updated.' . $client->id);
        }

        return response()->json([
            'success' => true,
            'message' => 'Activity caches cleared successfully.'
        ]);
    }
}