<?php

namespace App\Http\Controllers\Clients;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\Client;

class ProfileController extends Controller
{
    /* ========== ADMIN AREA (FULL CRUD) ========== */

    public function index()
    {
        $clients = Client::withTrashed()->latest()->paginate(20);
        return view('clients.profiles.index', compact('clients'));
    }

    public function create()
    {
        return view('clients.profiles.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());
        $validated['password'] = Hash::make($validated['password']);

        if ($request->hasFile('avatar')) {
            $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        Client::create($validated);

        return redirect()->route('clients.profiles.index')
                         ->with('success', 'Client berhasil ditambahkan.');
    }

    public function edit(Client $client)
    {
        return view('clients.profiles.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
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
        }

        $client->update($validated);

        return redirect()->route('clients.profiles.index')
                         ->with('success', 'Client berhasil diperbarui.');
    }

    public function destroy(Client $client)
    {
        if ($client->avatar && Storage::disk('public')->exists($client->avatar)) {
            Storage::disk('public')->delete($client->avatar);
        }
        $client->delete();

        return redirect()->route('clients.profiles.index')
                         ->with('success', 'Client berhasil dihapus.');
    }

    public function restore($id)
    {
        Client::onlyTrashed()->findOrFail($id)->restore();
        return redirect()->route('clients.profiles.index')
                         ->with('success', 'Client berhasil dipulihkan.');
    }

    /* ========== CLIENT AREA (FRONT-END) ========== */

    public function vcIndex()
    {
        return view('clients.profiles.vcprofiles', [
            'client' => auth('client')->user(),
        ]);
    }

    public function vcUpdate(Request $request)
    {
        $client = auth('client')->user();
         // Jika user BUKAN Administrator, hapus key position dari request
    if ($client->position !== 'Administrator') {
        $request->request->remove('position');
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
        }

        $client->update($validated);

        return redirect()->back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function show(Client $client)
    {
        return view('clients.profiles.vcprofiles', compact('client'));
    }

    /* ========== VALIDATION RULES ========== */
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
}