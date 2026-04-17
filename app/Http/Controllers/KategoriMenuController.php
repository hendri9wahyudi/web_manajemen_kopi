<?php

namespace App\Http\Controllers;

use App\Models\KategoriMenu;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class KategoriMenuController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->q;

        $kategori = KategoriMenu::when($q, function ($query) use ($q) {
                $query->where('nama_kategori', 'like', "%{$q}%")
                      ->orWhere('deskripsi', 'like', "%{$q}%");
            })
            ->orderBy('id_kategori', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('kategori_menu.index', compact('kategori', 'q'));
    }

    public function create()
    {
        return view('kategori_menu.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100', 'unique:kategori_menu,nama_kategori'],
            'deskripsi'     => ['nullable', 'string', 'max:255'],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique'   => 'Nama kategori sudah digunakan.',
        ]);

        KategoriMenu::create($validated);

        return redirect()
            ->route('kategori-menu.index')
            ->with('success', 'Kategori menu berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $kategori = KategoriMenu::findOrFail($id);
        return view('kategori_menu.edit', compact('kategori'));
    }

    public function update(Request $request, $id)
    {
        $kategori = KategoriMenu::findOrFail($id);

        $validated = $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:100',
                Rule::unique('kategori_menu', 'nama_kategori')->ignore($kategori->id_kategori, 'id_kategori'),
            ],
            'deskripsi' => ['nullable', 'string', 'max:255'],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique'   => 'Nama kategori sudah digunakan.',
        ]);

        $kategori->update($validated);

        return redirect()
            ->route('kategori-menu.index')
            ->with('success', 'Kategori menu berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kategori = KategoriMenu::findOrFail($id);

        try {
            $kategori->delete();

            return redirect()
                ->route('kategori-menu.index')
                ->with('success', 'Kategori menu berhasil dihapus.');
        } catch (QueryException $e) {
            return redirect()
                ->route('kategori-menu.index')
                ->with('error', 'Kategori tidak bisa dihapus karena masih dipakai pada data menu.');
        }
    }
}