<?php

namespace App\Http\Controllers;

use App\Models\Pembelian;
use App\Models\DetailPembelian;
use App\Models\Supplier;
use App\Models\BahanBaku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PembelianController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->q;

        $pembelian = Pembelian::with(['supplier', 'user', 'details'])
            ->when($q, function ($query) use ($q) {
                $query->where('tanggal_pembelian', 'like', "%{$q}%")
                    ->orWhere('catatan', 'like', "%{$q}%")
                    ->orWhere('total_pembelian', 'like', "%{$q}%")
                    ->orWhereHas('supplier', function ($sub) use ($q) {
                        $sub->where('nama_supplier', 'like', "%{$q}%");
                    })
                    ->orWhereHas('user', function ($sub) use ($q) {
                        $sub->where('nama_user', 'like', "%{$q}%");
                    });
            })
            ->orderBy('id_pembelian', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('pembelian.index', compact('pembelian', 'q'));
    }

    public function create()
    {
        $suppliers = Supplier::orderBy('nama_supplier')->get();
        $bahanList = BahanBaku::with('satuan')->orderBy('nama_bahan')->get();

        return view('pembelian.create', compact('suppliers', 'bahanList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_supplier' => ['required', 'exists:supplier,id_supplier'],
            'tanggal_pembelian' => ['required', 'date'],
            'catatan' => ['nullable', 'string', 'max:255'],

            'items' => ['required', 'array', 'min:1'],
            'items.*.id_bahan' => ['required', 'distinct', 'exists:bahan_baku,id_bahan'],
            'items.*.qty' => ['required', 'numeric', 'min:0.01'],
            'items.*.harga_beli' => ['required', 'numeric', 'min:0'],
        ], [
            'id_supplier.required' => 'Supplier wajib dipilih.',
            'id_supplier.exists' => 'Supplier tidak valid.',
            'tanggal_pembelian.required' => 'Tanggal pembelian wajib diisi.',
            'items.required' => 'Minimal harus ada 1 item pembelian.',
            'items.*.id_bahan.required' => 'Bahan baku wajib dipilih.',
            'items.*.id_bahan.distinct' => 'Bahan baku tidak boleh duplikat dalam satu transaksi.',
            'items.*.qty.required' => 'Qty wajib diisi.',
            'items.*.qty.numeric' => 'Qty harus berupa angka.',
            'items.*.harga_beli.required' => 'Harga beli wajib diisi.',
            'items.*.harga_beli.numeric' => 'Harga beli harus berupa angka.',
        ]);

        DB::transaction(function () use ($validated) {
            $pembelian = Pembelian::create([
                'id_supplier' => $validated['id_supplier'],
                'id_user' => auth()->user()->id_user,
                'tanggal_pembelian' => $validated['tanggal_pembelian'],
                'total_pembelian' => 0,
                'catatan' => $validated['catatan'] ?? null,
            ]);

            $total = 0;

            foreach ($validated['items'] as $item) {
                $subtotal = $item['qty'] * $item['harga_beli'];

                DetailPembelian::create([
                    'id_pembelian' => $pembelian->id_pembelian,
                    'id_bahan' => $item['id_bahan'],
                    'qty' => $item['qty'],
                    'harga_beli' => $item['harga_beli'],
                    'subtotal' => $subtotal,
                ]);

                $bahan = BahanBaku::findOrFail($item['id_bahan']);
                $bahan->update([
                    'stok' => $bahan->stok + $item['qty'],
                ]);

                $total += $subtotal;
            }

            $pembelian->update([
                'total_pembelian' => $total,
            ]);
        });

        return redirect()
            ->route('pembelian.index')
            ->with('success', 'Pembelian / restok bahan berhasil disimpan dan stok telah diperbarui.');
    }

    public function edit($id)
    {
        $pembelian = Pembelian::with('details')->findOrFail($id);
        $suppliers = Supplier::orderBy('nama_supplier')->get();
        $bahanList = BahanBaku::with('satuan')->orderBy('nama_bahan')->get();

        return view('pembelian.edit', compact('pembelian', 'suppliers', 'bahanList'));
    }

    public function update(Request $request, $id)
    {
        $pembelian = Pembelian::with('details')->findOrFail($id);

        $validated = $request->validate([
            'id_supplier' => ['required', 'exists:supplier,id_supplier'],
            'tanggal_pembelian' => ['required', 'date'],
            'catatan' => ['nullable', 'string', 'max:255'],

            'items' => ['required', 'array', 'min:1'],
            'items.*.id_bahan' => ['required', 'distinct', 'exists:bahan_baku,id_bahan'],
            'items.*.qty' => ['required', 'numeric', 'min:0.01'],
            'items.*.harga_beli' => ['required', 'numeric', 'min:0'],
        ], [
            'id_supplier.required' => 'Supplier wajib dipilih.',
            'id_supplier.exists' => 'Supplier tidak valid.',
            'tanggal_pembelian.required' => 'Tanggal pembelian wajib diisi.',
            'items.required' => 'Minimal harus ada 1 item pembelian.',
            'items.*.id_bahan.required' => 'Bahan baku wajib dipilih.',
            'items.*.id_bahan.distinct' => 'Bahan baku tidak boleh duplikat dalam satu transaksi.',
            'items.*.qty.required' => 'Qty wajib diisi.',
            'items.*.qty.numeric' => 'Qty harus berupa angka.',
            'items.*.harga_beli.required' => 'Harga beli wajib diisi.',
            'items.*.harga_beli.numeric' => 'Harga beli harus berupa angka.',
        ]);

        DB::transaction(function () use ($validated, $pembelian) {
            // rollback stok lama
            foreach ($pembelian->details as $detailLama) {
                $bahan = BahanBaku::findOrFail($detailLama->id_bahan);

                if ($bahan->stok < $detailLama->qty) {
                    throw ValidationException::withMessages([
                        'items' => 'Stok bahan tidak mencukupi untuk mengubah transaksi lama. Periksa stok saat ini terlebih dahulu.',
                    ]);
                }

                $bahan->update([
                    'stok' => $bahan->stok - $detailLama->qty,
                ]);
            }

            $pembelian->details()->delete();

            $pembelian->update([
                'id_supplier' => $validated['id_supplier'],
                'tanggal_pembelian' => $validated['tanggal_pembelian'],
                'catatan' => $validated['catatan'] ?? null,
                'total_pembelian' => 0,
            ]);

            $total = 0;

            foreach ($validated['items'] as $item) {
                $subtotal = $item['qty'] * $item['harga_beli'];

                DetailPembelian::create([
                    'id_pembelian' => $pembelian->id_pembelian,
                    'id_bahan' => $item['id_bahan'],
                    'qty' => $item['qty'],
                    'harga_beli' => $item['harga_beli'],
                    'subtotal' => $subtotal,
                ]);

                $bahan = BahanBaku::findOrFail($item['id_bahan']);
                $bahan->update([
                    'stok' => $bahan->stok + $item['qty'],
                ]);

                $total += $subtotal;
            }

            $pembelian->update([
                'total_pembelian' => $total,
            ]);
        });

        return redirect()
            ->route('pembelian.index')
            ->with('success', 'Data pembelian berhasil diperbarui dan stok telah disesuaikan.');
    }

    public function destroy($id)
    {
        $pembelian = Pembelian::with('details')->findOrFail($id);

        DB::transaction(function () use ($pembelian) {
            foreach ($pembelian->details as $detail) {
                $bahan = BahanBaku::findOrFail($detail->id_bahan);

                if ($bahan->stok < $detail->qty) {
                    throw ValidationException::withMessages([
                        'error' => 'Pembelian tidak bisa dihapus karena stok saat ini sudah lebih kecil dari jumlah restok pada transaksi ini.',
                    ]);
                }

                $bahan->update([
                    'stok' => $bahan->stok - $detail->qty,
                ]);
            }

            $pembelian->details()->delete();
            $pembelian->delete();
        });

        return redirect()
            ->route('pembelian.index')
            ->with('success', 'Data pembelian berhasil dihapus dan stok telah dikoreksi.');
    }
}