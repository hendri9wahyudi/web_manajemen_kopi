<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->q;

        $suppliers = Supplier::when($q, function ($query) use ($q) {
                $query->where('nama_supplier', 'like', "%{$q}%")
                      ->orWhere('alamat', 'like', "%{$q}%")
                      ->orWhere('no_hp', 'like', "%{$q}%")
                      ->orWhere('email', 'like', "%{$q}%");
            })
            ->orderBy('id_supplier', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('supplier.index', compact('suppliers', 'q'));
    }

    public function create()
    {
        return view('supplier.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_supplier' => ['required', 'string', 'max:100', 'unique:supplier,nama_supplier'],
            'alamat'        => ['nullable', 'string', 'max:255'],
            'no_hp'         => ['nullable', 'string', 'max:20'],
            'email'         => ['nullable', 'email', 'max:100', 'unique:supplier,email'],
        ], [
            'nama_supplier.required' => 'Nama supplier wajib diisi.',
            'nama_supplier.unique'   => 'Nama supplier sudah digunakan.',
            'email.email'            => 'Format email tidak valid.',
            'email.unique'           => 'Email supplier sudah digunakan.',
        ]);

        Supplier::create($validated);

        return redirect()
            ->route('supplier.index')
            ->with('success', 'Data supplier berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $supplier = Supplier::findOrFail($id);
        return view('supplier.edit', compact('supplier'));
    }

    public function update(Request $request, $id)
    {
        $supplier = Supplier::findOrFail($id);

        $validated = $request->validate([
            'nama_supplier' => [
                'required',
                'string',
                'max:100',
                Rule::unique('supplier', 'nama_supplier')->ignore($supplier->id_supplier, 'id_supplier'),
            ],
            'alamat' => ['nullable', 'string', 'max:255'],
            'no_hp'  => ['nullable', 'string', 'max:20'],
            'email'  => [
                'nullable',
                'email',
                'max:100',
                Rule::unique('supplier', 'email')->ignore($supplier->id_supplier, 'id_supplier'),
            ],
        ], [
            'nama_supplier.required' => 'Nama supplier wajib diisi.',
            'nama_supplier.unique'   => 'Nama supplier sudah digunakan.',
            'email.email'            => 'Format email tidak valid.',
            'email.unique'           => 'Email supplier sudah digunakan.',
        ]);

        $supplier->update($validated);

        return redirect()
            ->route('supplier.index')
            ->with('success', 'Data supplier berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $supplier = Supplier::findOrFail($id);

        try {
            $supplier->delete();

            return redirect()
                ->route('supplier.index')
                ->with('success', 'Data supplier berhasil dihapus.');
        } catch (QueryException $e) {
            return redirect()
                ->route('supplier.index')
                ->with('error', 'Supplier tidak bisa dihapus karena masih dipakai pada data pembelian.');
        }
    }
}