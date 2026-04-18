<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\Satuan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class BahanBakuController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->q;

        $bahanBaku = BahanBaku::with('satuan')
            ->when($q, function ($query) use ($q) {
                $query->where('nama_bahan', 'like', "%{$q}%")
                    ->orWhere('stok', 'like', "%{$q}%")
                    ->orWhere('stok_minimum', 'like', "%{$q}%")
                    ->orWhere('harga_beli_default', 'like', "%{$q}%")
                    ->orWhereHas('satuan', function ($sub) use ($q) {
                        $sub->where('nama_satuan', 'like', "%{$q}%");
                    });
            })
            ->orderBy('id_bahan', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('bahan_baku.index', compact('bahanBaku', 'q'));
    }

    public function create()
    {
        $satuanList = Satuan::orderBy('nama_satuan')->get();
        return view('bahan_baku.create', compact('satuanList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_satuan'           => ['required', 'exists:satuan,id_satuan'],
            'nama_bahan'          => ['required', 'string', 'max:100', 'unique:bahan_baku,nama_bahan'],
            'stok'                => ['required', 'numeric', 'min:0'],
            'stok_minimum'        => ['required', 'numeric', 'min:0'],
            'harga_beli_default'  => ['required', 'numeric', 'min:0'],
        ], [
            'id_satuan.required'          => 'Satuan wajib dipilih.',
            'id_satuan.exists'            => 'Satuan tidak valid.',
            'nama_bahan.required'         => 'Nama bahan wajib diisi.',
            'nama_bahan.unique'           => 'Nama bahan sudah digunakan.',
            'stok.required'               => 'Stok wajib diisi.',
            'stok.numeric'                => 'Stok harus berupa angka.',
            'stok_minimum.required'       => 'Stok minimum wajib diisi.',
            'stok_minimum.numeric'        => 'Stok minimum harus berupa angka.',
            'harga_beli_default.required' => 'Harga beli default wajib diisi.',
            'harga_beli_default.numeric'  => 'Harga beli default harus berupa angka.',
        ]);

        BahanBaku::create($validated);

        return redirect()
            ->route('bahan-baku.index')
            ->with('success', 'Data bahan baku berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $bahan = BahanBaku::findOrFail($id);
        $satuanList = Satuan::orderBy('nama_satuan')->get();

        return view('bahan_baku.edit', compact('bahan', 'satuanList'));
    }

    public function update(Request $request, $id)
    {
        $bahan = BahanBaku::findOrFail($id);

        $validated = $request->validate([
            'id_satuan'           => ['required', 'exists:satuan,id_satuan'],
            'nama_bahan'          => [
                'required',
                'string',
                'max:100',
                Rule::unique('bahan_baku', 'nama_bahan')->ignore($bahan->id_bahan, 'id_bahan'),
            ],
            'stok'                => ['required', 'numeric', 'min:0'],
            'stok_minimum'        => ['required', 'numeric', 'min:0'],
            'harga_beli_default'  => ['required', 'numeric', 'min:0'],
        ], [
            'id_satuan.required'          => 'Satuan wajib dipilih.',
            'id_satuan.exists'            => 'Satuan tidak valid.',
            'nama_bahan.required'         => 'Nama bahan wajib diisi.',
            'nama_bahan.unique'           => 'Nama bahan sudah digunakan.',
            'stok.required'               => 'Stok wajib diisi.',
            'stok.numeric'                => 'Stok harus berupa angka.',
            'stok_minimum.required'       => 'Stok minimum wajib diisi.',
            'stok_minimum.numeric'        => 'Stok minimum harus berupa angka.',
            'harga_beli_default.required' => 'Harga beli default wajib diisi.',
            'harga_beli_default.numeric'  => 'Harga beli default harus berupa angka.',
        ]);

        $bahan->update($validated);

        return redirect()
            ->route('bahan-baku.index')
            ->with('success', 'Data bahan baku berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $bahan = BahanBaku::findOrFail($id);

        try {
            $bahan->delete();

            return redirect()
                ->route('bahan-baku.index')
                ->with('success', 'Data bahan baku berhasil dihapus.');
        } catch (QueryException $e) {
            return redirect()
                ->route('bahan-baku.index')
                ->with('error', 'Bahan baku tidak bisa dihapus karena masih dipakai pada data transaksi.');
        }
    }
}