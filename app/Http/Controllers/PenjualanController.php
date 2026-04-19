<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->q;

        $penjualan = Penjualan::with(['user', 'details'])
            ->when($q, function ($query) use ($q) {
                $query->where('tanggal_penjualan', 'like', "%{$q}%")
                    ->orWhere('metode_bayar', 'like', "%{$q}%")
                    ->orWhere('catatan', 'like', "%{$q}%")
                    ->orWhere('total_penjualan', 'like', "%{$q}%")
                    ->orWhereHas('user', function ($sub) use ($q) {
                        $sub->where('nama_user', 'like', "%{$q}%");
                    });
            })
            ->orderBy('id_penjualan', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('penjualan.index', compact('penjualan', 'q'));
    }

    public function create()
    {
        $menuList = Menu::with('kategori')
            ->where('status_menu', 'tersedia')
            ->orderBy('nama_menu')
            ->get();

        return view('penjualan.create', compact('menuList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal_penjualan' => ['required', 'date'],
            'metode_bayar' => ['required', 'in:cash,qris,debit,transfer'],
            'catatan' => ['nullable', 'string', 'max:255'],

            'items' => ['required', 'array', 'min:1'],
            'items.*.id_menu' => ['required', 'distinct', 'exists:menu,id_menu'],
            'items.*.qty' => ['required', 'numeric', 'min:1'],
            'items.*.harga' => ['required', 'numeric', 'min:0'],
        ], [
            'tanggal_penjualan.required' => 'Tanggal penjualan wajib diisi.',
            'metode_bayar.required' => 'Metode bayar wajib dipilih.',
            'items.required' => 'Minimal harus ada 1 item penjualan.',
            'items.*.id_menu.required' => 'Menu wajib dipilih.',
            'items.*.id_menu.distinct' => 'Menu tidak boleh duplikat dalam satu transaksi.',
            'items.*.qty.required' => 'Qty wajib diisi.',
            'items.*.qty.numeric' => 'Qty harus berupa angka.',
            'items.*.harga.required' => 'Harga wajib diisi.',
            'items.*.harga.numeric' => 'Harga harus berupa angka.',
        ]);

        DB::transaction(function () use ($validated) {
            $penjualan = Penjualan::create([
                'id_user' => auth()->user()->id_user,
                'tanggal_penjualan' => $validated['tanggal_penjualan'],
                'total_penjualan' => 0,
                'metode_bayar' => $validated['metode_bayar'],
                'catatan' => $validated['catatan'] ?? null,
            ]);

            $total = 0;

            foreach ($validated['items'] as $item) {
                $subtotal = $item['qty'] * $item['harga'];

                DetailPenjualan::create([
                    'id_penjualan' => $penjualan->id_penjualan,
                    'id_menu' => $item['id_menu'],
                    'qty' => $item['qty'],
                    'harga' => $item['harga'],
                    'subtotal' => $subtotal,
                ]);

                $total += $subtotal;
            }

            $penjualan->update([
                'total_penjualan' => $total,
            ]);
        });

        return redirect()
            ->route('penjualan.index')
            ->with('success', 'Transaksi penjualan berhasil disimpan.');
    }

    public function edit($id)
    {
        $penjualan = Penjualan::with('details')->findOrFail($id);

        $menuList = Menu::with('kategori')
            ->orderBy('nama_menu')
            ->get();

        return view('penjualan.edit', compact('penjualan', 'menuList'));
    }

    public function update(Request $request, $id)
    {
        $penjualan = Penjualan::with('details')->findOrFail($id);

        $validated = $request->validate([
            'tanggal_penjualan' => ['required', 'date'],
            'metode_bayar' => ['required', 'in:cash,qris,debit,transfer'],
            'catatan' => ['nullable', 'string', 'max:255'],

            'items' => ['required', 'array', 'min:1'],
            'items.*.id_menu' => ['required', 'distinct', 'exists:menu,id_menu'],
            'items.*.qty' => ['required', 'numeric', 'min:1'],
            'items.*.harga' => ['required', 'numeric', 'min:0'],
        ], [
            'tanggal_penjualan.required' => 'Tanggal penjualan wajib diisi.',
            'metode_bayar.required' => 'Metode bayar wajib dipilih.',
            'items.required' => 'Minimal harus ada 1 item penjualan.',
            'items.*.id_menu.required' => 'Menu wajib dipilih.',
            'items.*.id_menu.distinct' => 'Menu tidak boleh duplikat dalam satu transaksi.',
            'items.*.qty.required' => 'Qty wajib diisi.',
            'items.*.qty.numeric' => 'Qty harus berupa angka.',
            'items.*.harga.required' => 'Harga wajib diisi.',
            'items.*.harga.numeric' => 'Harga harus berupa angka.',
        ]);

        DB::transaction(function () use ($validated, $penjualan) {
            $penjualan->details()->delete();

            $penjualan->update([
                'tanggal_penjualan' => $validated['tanggal_penjualan'],
                'metode_bayar' => $validated['metode_bayar'],
                'catatan' => $validated['catatan'] ?? null,
                'total_penjualan' => 0,
            ]);

            $total = 0;

            foreach ($validated['items'] as $item) {
                $subtotal = $item['qty'] * $item['harga'];

                DetailPenjualan::create([
                    'id_penjualan' => $penjualan->id_penjualan,
                    'id_menu' => $item['id_menu'],
                    'qty' => $item['qty'],
                    'harga' => $item['harga'],
                    'subtotal' => $subtotal,
                ]);

                $total += $subtotal;
            }

            $penjualan->update([
                'total_penjualan' => $total,
            ]);
        });

        return redirect()
            ->route('penjualan.index')
            ->with('success', 'Transaksi penjualan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $penjualan = Penjualan::with('details')->findOrFail($id);

        DB::transaction(function () use ($penjualan) {
            $penjualan->details()->delete();
            $penjualan->delete();
        });

        return redirect()
            ->route('penjualan.index')
            ->with('success', 'Transaksi penjualan berhasil dihapus.');
    }
}