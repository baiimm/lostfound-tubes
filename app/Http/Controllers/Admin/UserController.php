<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'q' => 'nullable|string|max:100',
            'role' => 'nullable|in:mahasiswa,petugas,admin',
        ]);

        $users = User::query()
            ->withCount(['items', 'claims'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $kata = $request->q;
                $query->where(function ($w) use ($kata) {
                    $w->where('name', 'like', "%{$kata}%")
                      ->orWhere('email', 'like', "%{$kata}%")
                      ->orWhere('nim', 'like', "%{$kata}%");
                });
            })
            ->when($request->filled('role'), fn ($query) => $query->where('role', $request->role))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create', [
            'user' => new User(['role' => 'mahasiswa']),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'nim' => 'nullable|string|max:20',
            'prodi' => 'nullable|string|max:100',
            'email' => 'required|email|max:255|unique:users,email',
            'no_hp' => 'nullable|string|max:20',
            'role' => 'required|in:mahasiswa,petugas,admin',
            'password' => 'required|min:8|confirmed',
        ]);

        $data['password'] = Hash::make($data['password']);

        User::create($data);

        return redirect()->route('admin.users.index')
            ->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $self = $user->id === $request->user()->id;

        $rules = [
            'name' => 'required|string|max:100',
            'nim' => 'nullable|string|max:20',
            'prodi' => 'nullable|string|max:100',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'no_hp' => 'nullable|string|max:20',
            'password' => 'nullable|min:8|confirmed',
        ];

        // Admin tidak boleh mengubah role atau status akunnya sendiri
        if (! $self) {
            $rules['role'] = 'required|in:mahasiswa,petugas,admin';
        }

        $data = $request->validate($rules);

        if (! $self) {
            $data['is_active'] = $request->boolean('is_active');
        }

        if (filled($data['password'] ?? null)) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function toggle(User $user)
    {
        abort_if($user->id === auth()->id(), 403, 'Kamu tidak dapat menonaktifkan akunmu sendiri.');

        $user->update(['is_active' => ! $user->is_active]);

        $pesan = $user->is_active
            ? "Akun {$user->name} diaktifkan kembali."
            : "Akun {$user->name} dinonaktifkan.";

        return back()->with('success', $pesan);
    }
}