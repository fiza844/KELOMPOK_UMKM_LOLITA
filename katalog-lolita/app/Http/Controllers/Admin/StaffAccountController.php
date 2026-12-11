<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class StaffAccountController extends Controller
{
    private function authorizeOwner(): void
    {
        $user = auth()->user();
        $isOwner = $user && strtolower((string) ($user->role ?? '')) === 'owner';

        if (! $isOwner) {
            abort(403, 'Akses ditolak. Halaman Kelola Akun Staff khusus untuk Owner Butik.');
        }
    }

    public function index()
    {
        $this->authorizeOwner();

        $staffAccounts = User::whereRaw('LOWER(COALESCE(role, "")) = ?', ['staff'])
            ->orderBy('name')
            ->get();

        return view('admin.staff.index', compact('staffAccounts'));
    }

    public function store(Request $request)
    {
        $this->authorizeOwner();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'staff',
        ]);

        return redirect()->route('panel.staff.index')
            ->with('success', 'Akun staff baru berhasil ditambahkan.');
    }

    public function update(Request $request, User $user)
    {
        $this->authorizeOwner();

        if (strtolower((string) ($user->role ?? '')) === 'owner') {
            return back()->with('error', 'Akun owner tidak dapat diubah melalui menu kelola staff.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        $payload = [
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = Hash::make($validated['password']);
        }

        $user->update($payload);

        return redirect()->route('panel.staff.index')
            ->with('success', 'Data akun staff berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        $this->authorizeOwner();

        if (strtolower((string) ($user->role ?? '')) === 'owner') {
            return back()->with('error', 'Akun owner tidak dapat dihapus.');
        }

        $user->delete();

        return redirect()->route('panel.staff.index')
            ->with('success', 'Akun staff berhasil dihapus.');
    }
}