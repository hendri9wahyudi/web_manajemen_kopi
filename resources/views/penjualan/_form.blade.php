@php
    $itemsData = old('items');

    if (!$itemsData && isset($penjualan)) {
        $itemsData = $penjualan->details->map(function ($d) {
            return [
                'id_menu' => $d->id_menu,
                'qty' => $d->qty,
                'harga' => $d->harga,
            ];
        })->toArray();
    }

    if (!$itemsData) {
        $itemsData = [
            ['id_menu' => '', 'qty' => '', 'harga' => '']
        ];
    }
@endphp

<form action="{{ $action }}" method="POST" class="form-grid">
    @csrf
    @if($method === 'PUT')
        @method('PUT')
    @endif

    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap:18px;">
        <div>
            <label class="label">Tanggal Penjualan</label>
            <input
                type="date"
                name="tanggal_penjualan"
                class="input"
                value="{{ old('tanggal_penjualan', isset($penjualan) && $penjualan->tanggal_penjualan ? \Carbon\Carbon::parse($penjualan->tanggal_penjualan)->format('Y-m-d') : date('Y-m-d')) }}"
            >
            @error('tanggal_penjualan')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label class="label">Metode Bayar</label>
            <select name="metode_bayar" class="select">
                <option value="">-- Pilih Metode Bayar --</option>
                <option value="cash" {{ old('metode_bayar', $penjualan->metode_bayar ?? '') == 'cash' ? 'selected' : '' }}>Cash</option>
                <option value="qris" {{ old('metode_bayar', $penjualan->metode_bayar ?? '') == 'qris' ? 'selected' : '' }}>QRIS</option>
                <option value="debit" {{ old('metode_bayar', $penjualan->metode_bayar ?? '') == 'debit' ? 'selected' : '' }}>Debit</option>
                <option value="transfer" {{ old('metode_bayar', $penjualan->metode_bayar ?? '') == 'transfer' ? 'selected' : '' }}>Transfer</option>
            </select>
            @error('metode_bayar')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div>
        <label class="label">Catatan</label>
        <textarea
            name="catatan"
            class="textarea"
            placeholder="Catatan tambahan transaksi..."
        >{{ old('catatan', $penjualan->catatan ?? '') }}</textarea>
        @error('catatan')
            <div class="error-text">{{ $message }}</div>
        @enderror
    </div>

    <div class="alert alert-error" style="background:#fff8ed; color:#8a5a2b; border-color:#f1ddbb;">
        Penjualan saat ini belum mengurangi stok bahan baku otomatis. Untuk itu nanti perlu dibuat tabel resep menu.
    </div>

    <div class="card" style="padding:18px; background:#fff;">
        <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; margin-bottom:16px; flex-wrap:wrap;">
            <div>
                <h3 style="margin:0;">Detail Menu Terjual</h3>
                <p style="margin:6px 0 0; color:var(--muted);">Tambahkan menu yang dibeli pelanggan.</p>
            </div>
            <button type="button" class="btn btn-success" onclick="addItemRow()">+ Tambah Item</button>
        </div>

        @error('items')
            <div class="alert alert-error">{{ $message }}</div>
        @enderror

        <div id="items-wrapper">
            @foreach($itemsData as $index => $item)
                <div class="item-row" style="display:grid; grid-template-columns: 2fr 1fr 1fr auto; gap:12px; margin-bottom:12px; align-items:end;">
                    <div>
                        <label class="label">Menu</label>
                        <select name="items[{{ $index }}][id_menu]" class="select menu-select" onchange="autoFillHarga(this)">
                            <option value="">-- Pilih Menu --</option>
                            @foreach($menuList as $menu)
                                <option
                                    value="{{ $menu->id_menu }}"
                                    data-harga="{{ $menu->harga }}"
                                    {{ ($item['id_menu'] ?? '') == $menu->id_menu ? 'selected' : '' }}
                                >
                                    {{ $menu->nama_menu }} - Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                    @if($menu->kategori)
                                        | {{ $menu->kategori->nama_kategori }}
                                    @endif
                                </option>
                            @endforeach
                        </select>
                        @error("items.$index.id_menu")
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="label">Qty</label>
                        <input
                            type="number"
                            min="1"
                            step="1"
                            name="items[{{ $index }}][qty]"
                            class="input qty-input"
                            value="{{ $item['qty'] ?? '' }}"
                            oninput="recalculateRow(this)"
                        >
                        @error("items.$index.qty")
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="label">Harga</label>
                        <input
                            type="number"
                            min="0"
                            name="items[{{ $index }}][harga]"
                            class="input harga-input"
                            value="{{ $item['harga'] ?? '' }}"
                            oninput="recalculateRow(this)"
                        >
                        @error("items.$index.harga")
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <button type="button" class="btn btn-danger" onclick="removeItemRow(this)">Hapus</button>
                    </div>

                    <div style="grid-column: 1 / -1;">
                        <small style="color:var(--muted);">
                            Subtotal: <strong class="subtotal-text">Rp 0</strong>
                        </small>
                    </div>
                </div>
            @endforeach
        </div>

        <div style="margin-top:14px; padding-top:14px; border-top:1px solid var(--line); display:flex; justify-content:flex-end;">
            <h3 style="margin:0;">Total: <span id="grand-total">Rp 0</span></h3>
        </div>
    </div>

    <div class="footer-actions">
        <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
        <a href="{{ route('penjualan.index') }}" class="btn btn-light">Kembali</a>
    </div>
</form>

<script>
    let rowIndex = {{ count($itemsData) }};

    function formatRupiah(angka) {
        angka = Number(angka || 0);
        return 'Rp ' + angka.toLocaleString('id-ID');
    }

    function autoFillHarga(selectEl) {
        const row = selectEl.closest('.item-row');
        const selected = selectEl.options[selectEl.selectedIndex];
        const harga = selected.getAttribute('data-harga') || 0;
        const hargaInput = row.querySelector('.harga-input');
        hargaInput.value = harga;
        recalculateRow(hargaInput);
    }

    function recalculateRow(el) {
        const row = el.closest('.item-row');
        const qty = parseFloat(row.querySelector('.qty-input')?.value || 0);
        const harga = parseFloat(row.querySelector('.harga-input')?.value || 0);
        const subtotal = qty * harga;
        row.querySelector('.subtotal-text').textContent = formatRupiah(subtotal);
        recalculateTotal();
    }

    function recalculateTotal() {
        let total = 0;
        document.querySelectorAll('.item-row').forEach(row => {
            const qty = parseFloat(row.querySelector('.qty-input')?.value || 0);
            const harga = parseFloat(row.querySelector('.harga-input')?.value || 0);
            total += qty * harga;
        });
        document.getElementById('grand-total').textContent = formatRupiah(total);
    }

    function addItemRow() {
        const wrapper = document.getElementById('items-wrapper');

        const menuOptions = `
            <option value="">-- Pilih Menu --</option>
            @foreach($menuList as $menu)
                <option value="{{ $menu->id_menu }}" data-harga="{{ $menu->harga }}">
                    {{ $menu->nama_menu }} - Rp {{ number_format($menu->harga, 0, ',', '.') }}
                    @if($menu->kategori)
                        | {{ $menu->kategori->nama_kategori }}
                    @endif
                </option>
            @endforeach
        `;

        const html = `
            <div class="item-row" style="display:grid; grid-template-columns: 2fr 1fr 1fr auto; gap:12px; margin-bottom:12px; align-items:end;">
                <div>
                    <label class="label">Menu</label>
                    <select name="items[${rowIndex}][id_menu]" class="select menu-select" onchange="autoFillHarga(this)">
                        ${menuOptions}
                    </select>
                </div>

                <div>
                    <label class="label">Qty</label>
                    <input type="number" min="1" step="1" name="items[${rowIndex}][qty]" class="input qty-input" oninput="recalculateRow(this)">
                </div>

                <div>
                    <label class="label">Harga</label>
                    <input type="number" min="0" name="items[${rowIndex}][harga]" class="input harga-input" oninput="recalculateRow(this)">
                </div>

                <div>
                    <button type="button" class="btn btn-danger" onclick="removeItemRow(this)">Hapus</button>
                </div>

                <div style="grid-column: 1 / -1;">
                    <small style="color:var(--muted);">
                        Subtotal: <strong class="subtotal-text">Rp 0</strong>
                    </small>
                </div>
            </div>
        `;

        wrapper.insertAdjacentHTML('beforeend', html);
        rowIndex++;
        recalculateTotal();
    }

    function removeItemRow(button) {
        const rows = document.querySelectorAll('.item-row');
        if (rows.length <= 1) {
            alert('Minimal harus ada 1 item penjualan.');
            return;
        }

        button.closest('.item-row').remove();
        recalculateTotal();
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.menu-select').forEach(select => {
            if (select.value) {
                autoFillHarga(select);
            }
        });

        document.querySelectorAll('.qty-input, .harga-input').forEach(input => {
            recalculateRow(input);
        });

        recalculateTotal();
    });
</script>