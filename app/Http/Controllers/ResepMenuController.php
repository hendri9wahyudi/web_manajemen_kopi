<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\BahanBaku;
use App\Models\ResepMenu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ResepMenuController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->q;

        $menus = Menu::with(['kategori', 'resepMenu.bahan.satuan'])
            ->when($q, function ($query) use ($q) {
                $query->where('nama_menu', 'like', "%{$q}%")
                    ->orWhereHas('kategori', function ($sub) use ($q) {
                        $sub->where('nama_kategori', 'like', "%{$q}%");
                    });
            })
            ->orderBy('nama_menu')
            ->paginate(10)
            ->withQueryString();

        return view('resep_menu.index', compact('menus', 'q'));
    }

    public function create(Request $request)
    {
        $selectedMenuId = $request->menu;
        $menuList = Menu::with('kategori')->orderBy('nama_menu')->get();
        $bahanList = BahanBaku::with('satuan')->orderBy('nama_bahan')->get();

        return view('resep_menu.create', compact('menuList', 'bahanList', 'selectedMenuId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_menu' => ['required', 'exists:menu,id_menu'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id_bahan' => ['required', 'distinct', 'exists:bahan_baku,id_bahan'],
            'items.*.qty_pakai' => ['required', 'numeric', 'min:0.01'],
        ], [
            'id_menu.required' => 'Menu wajib dipilih.',
            'id_menu.exists' => 'Menu tidak valid.',
            'items.required' => 'Minimal harus ada 1 bahan pada resep.',
            'items.*.id_bahan.required' => 'Bahan baku wajib dipilih.',
            'items.*.id_bahan.distinct' => 'Bahan baku tidak boleh duplikat.',
            'items.*.qty_pakai.required' => 'Qty pakai wajib diisi.',
        ]);

        if (ResepMenu::where('id_menu', $validated['id_menu'])->exists()) {
            throw ValidationException::withMessages([
                'id_menu' => 'Menu ini sudah memiliki resep. Gunakan edit resep.',
            ]);
        }

        DB::transaction(function () use ($validated) {
            foreach ($validated['items'] as $item) {
                ResepMenu::create([
                    'id_menu' => $validated['id_menu'],
                    'id_bahan' => $item['id_bahan'],
                    'qty_pakai' => $item['qty_pakai'],
                ]);
            }
        });

        return redirect()
            ->route('resep-menu.index')
            ->with('success', 'Resep menu berhasil disimpan.');
    }

    public function edit($id_menu)
    {
        $menu = Menu::with(['kategori', 'resepMenu.bahan.satuan'])->findOrFail($id_menu);
        $bahanList = BahanBaku::with('satuan')->orderBy('nama_bahan')->get();

        return view('resep_menu.edit', compact('menu', 'bahanList'));
    }

    public function update(Request $request, $id_menu)
    {
        $menu = Menu::findOrFail($id_menu);

        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.id_bahan' => ['required', 'distinct', 'exists:bahan_baku,id_bahan'],
            'items.*.qty_pakai' => ['required', 'numeric', 'min:0.01'],
        ], [
            'items.required' => 'Minimal harus ada 1 bahan pada resep.',
            'items.*.id_bahan.required' => 'Bahan baku wajib dipilih.',
            'items.*.id_bahan.distinct' => 'Bahan baku tidak boleh duplikat.',
            'items.*.qty_pakai.required' => 'Qty pakai wajib diisi.',
        ]);

        DB::transaction(function () use ($validated, $menu) {
            ResepMenu::where('id_menu', $menu->id_menu)->delete();

            foreach ($validated['items'] as $item) {
                ResepMenu::create([
                    'id_menu' => $menu->id_menu,
                    'id_bahan' => $item['id_bahan'],
                    'qty_pakai' => $item['qty_pakai'],
                ]);
            }
        });

        return redirect()
            ->route('resep-menu.index')
            ->with('success', 'Resep menu berhasil diperbarui.');
    }

    public function destroy($id_menu)
    {
        Menu::findOrFail($id_menu);

        ResepMenu::where('id_menu', $id_menu)->delete();

        return redirect()
            ->route('resep-menu.index')
            ->with('success', 'Resep menu berhasil dihapus.');
    }
}