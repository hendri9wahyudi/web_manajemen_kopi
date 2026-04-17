<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\KategoriMenu;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\QueryException;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->q;

        $menus = Menu::with('kategori')
            ->when($q, function ($query) use ($q) {
                $query->where('nama_menu', 'like', "%{$q}%")
                    ->orWhere('deskripsi', 'like', "%{$q}%")
                    ->orWhere('harga', 'like', "%{$q}%")
                    ->orWhereHas('kategori', function ($sub) use ($q) {
                        $sub->where('nama_kategori', 'like', "%{$q}%");
                    });
            })
            ->orderBy('id_menu', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('menu.index', compact('menus', 'q'));
    }

    public function create()
    {
        $kategoriList = KategoriMenu::orderBy('nama_kategori')->get();
        return view('menu.create', compact('kategoriList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_kategori'  => ['required', 'exists:kategori_menu,id_kategori'],
            'nama_menu'    => ['required', 'string', 'max:100', 'unique:menu,nama_menu'],
            'harga'        => ['required', 'numeric', 'min:0'],
            'deskripsi'    => ['nullable', 'string', 'max:255'],
            'status_menu'  => ['required', Rule::in(['tersedia', 'habis'])],
            'foto_menu'    => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'id_kategori.required' => 'Kategori wajib dipilih.',
            'id_kategori.exists'   => 'Kategori tidak valid.',
            'nama_menu.required'   => 'Nama menu wajib diisi.',
            'nama_menu.unique'     => 'Nama menu sudah digunakan.',
            'harga.required'       => 'Harga wajib diisi.',
            'harga.numeric'        => 'Harga harus berupa angka.',
            'status_menu.required' => 'Status menu wajib dipilih.',
            'foto_menu.image'      => 'File harus berupa gambar.',
            'foto_menu.mimes'      => 'Format foto harus jpg, jpeg, png, atau webp.',
            'foto_menu.max'        => 'Ukuran foto maksimal 2 MB.',
        ]);

        if ($request->hasFile('foto_menu')) {
            $validated['foto_menu'] = $request->file('foto_menu')->store('menu', 'public');
        }

        Menu::create($validated);

        return redirect()
            ->route('menu.index')
            ->with('success', 'Data menu berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $menu = Menu::findOrFail($id);
        $kategoriList = KategoriMenu::orderBy('nama_kategori')->get();

        return view('menu.edit', compact('menu', 'kategoriList'));
    }

    public function update(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);

        $validated = $request->validate([
            'id_kategori'  => ['required', 'exists:kategori_menu,id_kategori'],
            'nama_menu'    => [
                'required',
                'string',
                'max:100',
                Rule::unique('menu', 'nama_menu')->ignore($menu->id_menu, 'id_menu'),
            ],
            'harga'        => ['required', 'numeric', 'min:0'],
            'deskripsi'    => ['nullable', 'string', 'max:255'],
            'status_menu'  => ['required', Rule::in(['tersedia', 'habis'])],
            'foto_menu'    => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'id_kategori.required' => 'Kategori wajib dipilih.',
            'id_kategori.exists'   => 'Kategori tidak valid.',
            'nama_menu.required'   => 'Nama menu wajib diisi.',
            'nama_menu.unique'     => 'Nama menu sudah digunakan.',
            'harga.required'       => 'Harga wajib diisi.',
            'harga.numeric'        => 'Harga harus berupa angka.',
            'status_menu.required' => 'Status menu wajib dipilih.',
            'foto_menu.image'      => 'File harus berupa gambar.',
            'foto_menu.mimes'      => 'Format foto harus jpg, jpeg, png, atau webp.',
            'foto_menu.max'        => 'Ukuran foto maksimal 2 MB.',
        ]);

        if ($request->hasFile('foto_menu')) {
            if ($menu->foto_menu && Storage::disk('public')->exists($menu->foto_menu)) {
                Storage::disk('public')->delete($menu->foto_menu);
            }

            $validated['foto_menu'] = $request->file('foto_menu')->store('menu', 'public');
        }

        $menu->update($validated);

        return redirect()
            ->route('menu.index')
            ->with('success', 'Data menu berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $menu = Menu::findOrFail($id);

        try {
            if ($menu->foto_menu && Storage::disk('public')->exists($menu->foto_menu)) {
                Storage::disk('public')->delete($menu->foto_menu);
            }

            $menu->delete();

            return redirect()
                ->route('menu.index')
                ->with('success', 'Data menu berhasil dihapus.');
        } catch (QueryException $e) {
            return redirect()
                ->route('menu.index')
                ->with('error', 'Menu tidak bisa dihapus karena masih dipakai pada transaksi.');
        }
    }
}