<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\PemakaianBahanPenjualan;
use App\Models\Menu;
use App\Models\BahanBaku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Barryvdh\DomPDF\Facade\Pdf;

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
        $menuList = Menu::with(['kategori', 'resepMenu'])
            ->where('status_menu', 'tersedia')
            ->whereHas('resepMenu')
            ->orderBy('nama_menu')
            ->get();

        return view('penjualan.create', compact('menuList'));
    }

    public function store(Request $request)
    {
        $validated = $this->validatePenjualan($request);
        [$requirements, $menuMap] = $this->prepareRecipeRequirements($validated['items']);

        DB::transaction(function () use ($validated, $requirements, $menuMap) {
            $this->ensureStockSufficient($requirements);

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

                $detail = DetailPenjualan::create([
                    'id_penjualan' => $penjualan->id_penjualan,
                    'id_menu' => $item['id_menu'],
                    'qty' => $item['qty'],
                    'harga' => $item['harga'],
                    'subtotal' => $subtotal,
                ]);

                $menu = $menuMap[$item['id_menu']];

                foreach ($menu->resepMenu as $resep) {
                    PemakaianBahanPenjualan::create([
                        'id_penjualan' => $penjualan->id_penjualan,
                        'id_detail_penjualan' => $detail->id_detail_penjualan,
                        'id_bahan' => $resep->id_bahan,
                        'qty_pakai' => $resep->qty_pakai * $item['qty'],
                    ]);
                }

                $total += $subtotal;
            }

            foreach ($requirements as $idBahan => $qtyPakai) {
                $bahan = BahanBaku::findOrFail($idBahan);
                $bahan->update([
                    'stok' => $bahan->stok - $qtyPakai,
                ]);
            }

            $penjualan->update([
                'total_penjualan' => $total,
            ]);
        });

        return redirect()
            ->route('penjualan.index')
            ->with('success', 'Transaksi penjualan berhasil disimpan dan stok bahan baku otomatis dikurangi.');
    }

    public function edit($id)
    {
        $penjualan = Penjualan::with(['details'])->findOrFail($id);

        $menuList = Menu::with(['kategori', 'resepMenu'])
            ->whereHas('resepMenu')
            ->orderBy('nama_menu')
            ->get();

        return view('penjualan.edit', compact('penjualan', 'menuList'));
    }

    public function update(Request $request, $id)
    {
        $penjualan = Penjualan::with(['details', 'pemakaianBahan'])->findOrFail($id);
        $validated = $this->validatePenjualan($request);
        [$requirements, $menuMap] = $this->prepareRecipeRequirements($validated['items']);

        DB::transaction(function () use ($penjualan, $validated, $requirements, $menuMap) {
            foreach ($penjualan->pemakaianBahan as $pakai) {
                $bahan = BahanBaku::findOrFail($pakai->id_bahan);
                $bahan->update([
                    'stok' => $bahan->stok + $pakai->qty_pakai,
                ]);
            }

            $this->ensureStockSufficient($requirements);

            $penjualan->pemakaianBahan()->delete();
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

                $detail = DetailPenjualan::create([
                    'id_penjualan' => $penjualan->id_penjualan,
                    'id_menu' => $item['id_menu'],
                    'qty' => $item['qty'],
                    'harga' => $item['harga'],
                    'subtotal' => $subtotal,
                ]);

                $menu = $menuMap[$item['id_menu']];

                foreach ($menu->resepMenu as $resep) {
                    PemakaianBahanPenjualan::create([
                        'id_penjualan' => $penjualan->id_penjualan,
                        'id_detail_penjualan' => $detail->id_detail_penjualan,
                        'id_bahan' => $resep->id_bahan,
                        'qty_pakai' => $resep->qty_pakai * $item['qty'],
                    ]);
                }

                $total += $subtotal;
            }

            foreach ($requirements as $idBahan => $qtyPakai) {
                $bahan = BahanBaku::findOrFail($idBahan);
                $bahan->update([
                    'stok' => $bahan->stok - $qtyPakai,
                ]);
            }

            $penjualan->update([
                'total_penjualan' => $total,
            ]);
        });

        return redirect()
            ->route('penjualan.index')
            ->with('success', 'Transaksi penjualan berhasil diperbarui dan stok bahan baku disesuaikan ulang.');
    }

    public function destroy($id)
    {
        $penjualan = Penjualan::with(['details', 'pemakaianBahan'])->findOrFail($id);

        DB::transaction(function () use ($penjualan) {
            foreach ($penjualan->pemakaianBahan as $pakai) {
                $bahan = BahanBaku::findOrFail($pakai->id_bahan);
                $bahan->update([
                    'stok' => $bahan->stok + $pakai->qty_pakai,
                ]);
            }

            $penjualan->pemakaianBahan()->delete();
            $penjualan->details()->delete();
            $penjualan->delete();
        });

        return redirect()
            ->route('penjualan.index')
            ->with('success', 'Transaksi penjualan berhasil dihapus dan stok bahan baku telah dikembalikan.');
    }

    private function validatePenjualan(Request $request): array
    {
        return $request->validate([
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
            'items.*.harga.required' => 'Harga wajib diisi.',
        ]);
    }

    private function prepareRecipeRequirements(array $items): array
    {
        $menuIds = collect($items)->pluck('id_menu')->unique()->values()->all();

        $menus = Menu::with('resepMenu')->whereIn('id_menu', $menuIds)->get()->keyBy('id_menu');

        $requirements = [];

        foreach ($items as $item) {
            $menu = $menus->get($item['id_menu']);

            if (!$menu) {
                throw ValidationException::withMessages([
                    'items' => 'Ada menu yang tidak valid di transaksi ini.',
                ]);
            }

            if ($menu->resepMenu->isEmpty()) {
                throw ValidationException::withMessages([
                    'items' => "Menu '{$menu->nama_menu}' belum memiliki resep. Tambahkan resep terlebih dahulu.",
                ]);
            }

            foreach ($menu->resepMenu as $resep) {
                $needed = $resep->qty_pakai * $item['qty'];
                $requirements[$resep->id_bahan] = ($requirements[$resep->id_bahan] ?? 0) + $needed;
            }
        }

        return [$requirements, $menus];
    }

    private function ensureStockSufficient(array $requirements): void
    {
        if (empty($requirements)) {
            return;
        }

        $bahanMap = BahanBaku::whereIn('id_bahan', array_keys($requirements))->get()->keyBy('id_bahan');

        foreach ($requirements as $idBahan => $qtyNeeded) {
            $bahan = $bahanMap->get($idBahan);

            if (!$bahan) {
                throw ValidationException::withMessages([
                    'items' => "Bahan dengan ID {$idBahan} tidak ditemukan.",
                ]);
            }

            if ($bahan->stok < $qtyNeeded) {
                throw ValidationException::withMessages([
                    'items' => "Stok bahan '{$bahan->nama_bahan}' tidak cukup. Dibutuhkan {$qtyNeeded}, tersedia {$bahan->stok}.",
                ]);
            }
        }
    }

    public function nota($id)
    {
        $penjualan = Penjualan::with([
            'user.role',
            'details.menu.kategori',
        ])->findOrFail($id);

        return view('penjualan.nota', compact('penjualan'));
    }

    public function notaPdf($id)
    {
        $penjualan = Penjualan::with([
            'user.role',
            'details.menu.kategori',
        ])->findOrFail($id);

        $pdf = Pdf::loadView('penjualan.nota_pdf', compact('penjualan'));

        return $pdf->download('nota-penjualan-' . $penjualan->id_penjualan . '.pdf');
    }
}