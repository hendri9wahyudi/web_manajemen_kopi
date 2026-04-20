<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->q;

        $users = User::with('role')
            ->when($q, function ($query) use ($q) {
                $query->where('nama_user', 'like', "%{$q}%")
                    ->orWhere('username', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('status_user', 'like', "%{$q}%")
                    ->orWhereHas('role', function ($sub) use ($q) {
                        $sub->where('nama_role', 'like', "%{$q}%");
                    });
            })
            ->orderBy('id_user', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('manajemen_user.index', compact('users', 'q'));
    }

    public function create()
    {
        $roles = Role::orderBy('nama_role')->get();
        return view('manajemen_user.create', compact('roles'));
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_role' => ['required', 'exists:roles,id_role'],
            'nama_user' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'unique:users,username'],
            'email' => ['required', 'email', 'max:100', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'status_user' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ], [
            'id_role.required' => 'Role wajib dipilih.',
            'id_role.exists' => 'Role tidak valid.',
            'nama_user.required' => 'Nama user wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'status_user.required' => 'Status user wajib dipilih.',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()
            ->route('manajemen-user.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $roles = Role::orderBy('nama_role')->get();

        return view('manajemen_user.edit', compact('user', 'roles'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'id_role' => ['required', 'exists:roles,id_role'],
            'nama_user' => ['required', 'string', 'max:100'],
            'username' => [
                'required',
                'string',
                'max:50',
                Rule::unique('users', 'username')->ignore($user->id_user, 'id_user'),
            ],
            'email' => [
                'required',
                'email',
                'max:100',
                Rule::unique('users', 'email')->ignore($user->id_user, 'id_user'),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'status_user' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ], [
            'id_role.required' => 'Role wajib dipilih.',
            'id_role.exists' => 'Role tidak valid.',
            'nama_user.required' => 'Nama user wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'status_user.required' => 'Status user wajib dipilih.',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()
            ->route('manajemen-user.index')
            ->with('success', 'Data user berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if (auth()->user()->id_user == $user->id_user) {
            return redirect()
                ->route('manajemen-user.index')
                ->with('error', 'Anda tidak bisa menghapus akun yang sedang dipakai login.');
        }

        $user->delete();

        return redirect()
            ->route('manajemen-user.index')
            ->with('success', 'User berhasil dihapus.');
    }
}