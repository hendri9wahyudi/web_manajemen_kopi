@php
    $itemsData = old('items');

    if (!$itemsData && isset($pembelian)) {
        $itemsData = $pembelian->details->map(function ($d) {
            return [
                'id_bahan' => $d->id_bahan,
                'qty' => $d->qty,
                'harga_beli' => $d->harga_beli,
            ];
        })->toArray();
    }

    if (!$itemsData) {
        $itemsData = [
            ['id_bahan' => '', 'qty' => '', 'harga_beli' => '']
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
            <label class="label">Supplier</label>
            <select name="id_supplier" class="select">
                <option value="">-- Pilih Supplier --</option>
                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id_supplier }}"
                        {{ old('id_supplier', $pembelian->id_supplier ?? '') == $supplier->id_supplier ? 'selected' : '' }}>
                        {{ $supplier->nama_supplier }}
                    </option>
                @endforeach
            </select>
            @error('id_supplier')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label class="label">Tanggal Pembelian</label>
            <input
                type="date"
                name="tanggal_pembelian"
                class="input"
                value="{{ old('tanggal_pembelian', isset($pembelian) && $pembelian->tanggal_pembelian ? \Carbon\Carbon::parse($pembelian->tanggal_pembelian)->format('Y-m-d') : date('Y-m-d')) }}"
            >
            @error('tanggal_pembelian')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div>
        <label class="label">Catatan</label>
        <textarea
            name="catatan"
            class="textarea"
            placeholder="Catatan tambahan pembelian..."
        >{{ old('catatan', $pembelian->catatan ?? '') }}</textarea>
        @error('catatan')
            <div class="error-text">{{ $message }}</div>
        @enderror
    </div>

    <div class="card" style="padding:18px; background:#fff;">
        <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; margin-bottom:16px; flex-wrap:wrap;">
            <div>
                <h3 style="margin:0;">Detail Item Pembelian</h3>
                <p style="margin:6px 0 0; color:var(--muted);">Tambahkan bahan yang dibeli untuk restok.</p>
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
                        <label class="label">Bahan Baku</label>
                        <select name="items[{{ $index }}][id_bahan]" class="select">
                            <option value="">-- Pilih Bahan --</option>
                            @foreach($bahanList as $bahan)
                                <option value="{{ $bahan->id_bahan }}"
                                    {{ ($item['id_bahan'] ?? '') == $bahan->id_bahan ? 'selected' : '' }}>
                                    {{ $bahan->nama_bahan }} ({{ $bahan->satuan->nama_satuan ?? '-' }}) | Stok: {{ rtrim(rtrim(number_format($bahan->stok, 2, ',', '.'), '0'), ',') }}
                                </option>
                            @endforeach
                        </select>
                        @error("items.$index.id_bahan")
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="label">Qty</label>
                        <input type="number" step="0.01" min="0.01" name="items[{{ $index }}][qty]" class="input qty-input" value="{{ $item['qty'] ?? '' }}" oninput="recalculateRow(this)">
                        @error("items.$index.qty")
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="label">Harga Beli</label>
                        <input type="number" min="0" name="items[{{ $index }}][harga_beli]" class="input harga-input" value="{{ $item['harga_beli'] ?? '' }}" oninput="recalculateRow(this)">
                        @error("items.$index.harga_beli")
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
        <a href="{{ route('pembelian.index') }}" class="btn btn-light">Kembali</a>
    </div>
</form>

<script>
    let rowIndex = {{ count($itemsData) }};

    function formatRupiah(angka) {
        angka = Number(angka || 0);
        return 'Rp ' + angka.toLocaleString('id-ID');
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

        const bahanOptions = `
            <option value="">-- Pilih Bahan --</option>
            @foreach($bahanList as $bahan)
                <option value="{{ $bahan->id_bahan }}">
                    {{ $bahan->nama_bahan }} ({{ $bahan->satuan->nama_satuan ?? '-' }}) | Stok: {{ rtrim(rtrim(number_format($bahan->stok, 2, ',', '.'), '0'), ',') }}
                </option>
            @endforeach
        `;

        const html = `
            <div class="item-row" style="display:grid; grid-template-columns: 2fr 1fr 1fr auto; gap:12px; margin-bottom:12px; align-items:end;">
                <div>
                    <label class="label">Bahan Baku</label>
                    <select name="items[${rowIndex}][id_bahan]" class="select">
                        ${bahanOptions}
                    </select>
                </div>

                <div>
                    <label class="label">Qty</label>
                    <input type="number" step="0.01" min="0.01" name="items[${rowIndex}][qty]" class="input qty-input" oninput="recalculateRow(this)">
                </div>

                <div>
                    <label class="label">Harga Beli</label>
                    <input type="number" min="0" name="items[${rowIndex}][harga_beli]" class="input harga-input" oninput="recalculateRow(this)">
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
            alert('Minimal harus ada 1 item pembelian.');
            return;
        }

        button.closest('.item-row').remove();
        recalculateTotal();
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.qty-input, .harga-input').forEach(input => {
            recalculateRow(input);
        });
        recalculateTotal();
    });
</script>