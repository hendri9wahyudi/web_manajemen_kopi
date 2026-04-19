@php
    $itemsData = old('items');

    if (!$itemsData && isset($menu)) {
        $itemsData = $menu->resepMenu->map(function ($r) {
            return [
                'id_bahan' => $r->id_bahan,
                'qty_pakai' => $r->qty_pakai,
            ];
        })->toArray();
    }

    if (!$itemsData) {
        $itemsData = [
            ['id_bahan' => '', 'qty_pakai' => '']
        ];
    }
@endphp

<form action="{{ $action }}" method="POST" class="form-grid">
    @csrf
    @if($method === 'PUT')
        @method('PUT')
    @endif

    @if(isset($menu))
        <input type="hidden" name="id_menu" value="{{ $menu->id_menu }}">
        <div>
            <label class="label">Menu</label>
            <input type="text" class="input" value="{{ $menu->nama_menu }}{{ $menu->kategori ? ' - '.$menu->kategori->nama_kategori : '' }}" disabled>
        </div>
    @else
        <div>
            <label class="label">Menu</label>
            <select name="id_menu" class="select">
                <option value="">-- Pilih Menu --</option>
                @foreach($menuList as $menuItem)
                    <option value="{{ $menuItem->id_menu }}"
                        {{ old('id_menu', $selectedMenuId ?? '') == $menuItem->id_menu ? 'selected' : '' }}>
                        {{ $menuItem->nama_menu }}
                        @if($menuItem->kategori)
                            - {{ $menuItem->kategori->nama_kategori }}
                        @endif
                    </option>
                @endforeach
            </select>
            @error('id_menu')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>
    @endif

    <div class="card" style="padding:18px; background:#fff;">
        <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; margin-bottom:16px; flex-wrap:wrap;">
            <div>
                <h3 style="margin:0;">Komposisi Bahan</h3>
                <p style="margin:6px 0 0; color:var(--muted);">Masukkan bahan baku yang dipakai untuk 1 porsi menu.</p>
            </div>
            <button type="button" class="btn btn-success" onclick="addItemRow()">+ Tambah Bahan</button>
        </div>

        @error('items')
            <div class="alert alert-error">{{ $message }}</div>
        @enderror

        <div id="items-wrapper">
            @foreach($itemsData as $index => $item)
                <div class="item-row" style="display:grid; grid-template-columns: 2fr 1fr auto; gap:12px; margin-bottom:12px; align-items:end;">
                    <div>
                        <label class="label">Bahan Baku</label>
                        <select name="items[{{ $index }}][id_bahan]" class="select">
                            <option value="">-- Pilih Bahan --</option>
                            @foreach($bahanList as $bahan)
                                <option value="{{ $bahan->id_bahan }}"
                                    {{ ($item['id_bahan'] ?? '') == $bahan->id_bahan ? 'selected' : '' }}>
                                    {{ $bahan->nama_bahan }} ({{ $bahan->satuan->nama_satuan ?? '-' }})
                                </option>
                            @endforeach
                        </select>
                        @error("items.$index.id_bahan")
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="label">Qty Pakai / Porsi</label>
                        <input
                            type="number"
                            min="0.01"
                            step="0.01"
                            name="items[{{ $index }}][qty_pakai]"
                            class="input"
                            value="{{ $item['qty_pakai'] ?? '' }}"
                            placeholder="Contoh: 18"
                        >
                        @error("items.$index.qty_pakai")
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <button type="button" class="btn btn-danger" onclick="removeItemRow(this)">Hapus</button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="footer-actions">
        <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
        <a href="{{ route('resep-menu.index') }}" class="btn btn-light">Kembali</a>
    </div>
</form>

<script>
    let rowIndex = {{ count($itemsData) }};

    function addItemRow() {
        const wrapper = document.getElementById('items-wrapper');

        const bahanOptions = `
            <option value="">-- Pilih Bahan --</option>
            @foreach($bahanList as $bahan)
                <option value="{{ $bahan->id_bahan }}">
                    {{ $bahan->nama_bahan }} ({{ $bahan->satuan->nama_satuan ?? '-' }})
                </option>
            @endforeach
        `;

        const html = `
            <div class="item-row" style="display:grid; grid-template-columns: 2fr 1fr auto; gap:12px; margin-bottom:12px; align-items:end;">
                <div>
                    <label class="label">Bahan Baku</label>
                    <select name="items[${rowIndex}][id_bahan]" class="select">
                        ${bahanOptions}
                    </select>
                </div>

                <div>
                    <label class="label">Qty Pakai / Porsi</label>
                    <input type="number" min="0.01" step="0.01" name="items[${rowIndex}][qty_pakai]" class="input" placeholder="Contoh: 18">
                </div>

                <div>
                    <button type="button" class="btn btn-danger" onclick="removeItemRow(this)">Hapus</button>
                </div>
            </div>
        `;

        wrapper.insertAdjacentHTML('beforeend', html);
        rowIndex++;
    }

    function removeItemRow(button) {
        const rows = document.querySelectorAll('.item-row');
        if (rows.length <= 1) {
            alert('Minimal harus ada 1 bahan dalam resep.');
            return;
        }
        button.closest('.item-row').remove();
    }
</script>