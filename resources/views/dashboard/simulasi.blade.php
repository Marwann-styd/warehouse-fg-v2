@extends('layouts.app')

@section('page_title', 'Simulasi Kecukupan Pallet & Ruang')
@section('page_subtitle',
    'Hitung cepat ketersediaan fisik pallet kosong dan slot ruang Gudang P2 sebelum barang
    masuk.')

@section('header_actions')
    <a href="{{ route('aktivitas', ['type' => 'IN']) }}" class="v14-btn v14-btn-blue"
        style="padding: 8px 15px; font-size: 12.5px;">
        Catat Barang Masuk →
    </a>
@endsection

@section('content')
    <!-- Ringkasan Patokan Stok Gudang P2 -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 18px; margin-bottom: 20px;">
        <div class="v14-mini-metric">
            <div style="display: flex; align-items: center; justify-content: space-between;">
                <span style="font-size: 12.5px; font-weight: 700; color: var(--text-secondary);">Fisik Pallet Kosong</span>
                <span class="v14-pill in">Siap Pakai</span>
            </div>
            <div style="margin: 10px 0 4px;">
                <span class="mono"
                    style="font-size: 32px; font-weight: 800; color: var(--v1-emerald);">{{ number_format($status->available_pallets) }}</span>
                <span style="font-size: 13px; color: var(--text-muted); font-weight: 600;">pallet</span>
            </div>
            <div style="font-size: 12px; color: var(--text-secondary);">Dari total <strong
                    class="mono">{{ $status->total_pallets }}</strong> aset pallet terdaftar</div>
        </div>

        <div class="v14-highlight-card">
            <div style="display: flex; align-items: center; justify-content: space-between;">
                <span
                    style="font-size: 11.5px; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase; opacity: 0.85;">Sisa
                    Slot Ruang</span>
                <span
                    style="background: rgba(255,255,255,0.18); padding: 2px 9px; border-radius: 999px; font-size: 11px; font-weight: 800;">TERSEDIA</span>
            </div>
            <div style="margin: 10px 0 4px;">
                <span class="mono"
                    style="font-size: 32px; font-weight: 800;">{{ number_format($status->available_slots) }}</span>
                <span style="font-size: 13px; opacity: 0.85; font-weight: 600;">slot</span>
            </div>
            <div style="font-size: 12px; opacity: 0.85;">Terisi <strong
                    class="mono">{{ $status->used_slots }}/{{ $status->max_capacity_slots }}</strong>
                ({{ $status->occupancy_percentage }}%)</div>
        </div>

        <div class="v14-mini-metric">
            <div style="display: flex; align-items: center; justify-content: space-between;">
                <span style="font-size: 12.5px; font-weight: 700; color: var(--text-secondary);">Pallet Rusak</span>
                <span class="v14-pill damaged">Karantina</span>
            </div>
            <div style="margin: 10px 0 4px;">
                <span class="mono"
                    style="font-size: 32px; font-weight: 800; color: var(--v1-rose);">{{ number_format($status->damaged_pallets) }}</span>
                <span style="font-size: 13px; color: var(--text-muted); font-weight: 600;">pallet</span>
            </div>
            <div style="font-size: 12px; color: var(--text-secondary);">Tidak dihitung sebagai stok siap pakai</div>
        </div>
    </div>

    <!-- Kalkulator Simulasi Utama -->
    <div class="v14-card">
        <div class="v14-card-header" style="margin-bottom: 6px;">
            <h2 class="v14-card-title" style="font-size: 17px;">Kalkulator Simulasi Rencana Barang Masuk</h2>
        </div>
        <p style="font-size: 13px; color: var(--text-secondary); margin-bottom: 20px;">
            Pilih kode SKU produk untuk menghitung konversi otomatis dari jumlah karton/dus, atau biarkan pilihan awal
            untuk memasukkan jumlah pallet secara langsung.
        </p>

        <div
            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px; align-items: end; margin-bottom: 20px;">
            <div>
                <label class="v14-label">1. Pilih Kode SKU (Opsional)</label>
                <select id="calc_sku" class="v14-select">
                    <option value="0">-- Masukkan Langsung Jumlah Pallet --</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->cartons_per_pallet }}">
                            {{ $product->sku_code }} - {{ $product->name }} ({{ $product->cartons_per_pallet }} ktn/plt)
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label id="calc_input_label" class="v14-label">2. Perkiraan Barang Masuk (Pallet)</label>
                <input type="number" id="calc_qty" min="1" placeholder="Masukkan angka..." class="v14-input mono"
                    style="font-weight: 700; font-size: 15px;">
            </div>
        </div>

        <!-- Hasil Analisis Pengecekan Ganda -->
        <div id="calc_result_box"
            style="border-radius: 16px; padding: 18px 20px; border: 1.5px solid var(--border-subtle); background: rgba(255,255,255,0.65); font-size: 14px;">
            <span style="color: var(--text-muted);">Ketik jumlah perkiraan di atas untuk melihat hasil pengecekan fisik
                pallet dan slot ruang Gudang P2...</span>
        </div>
    </div>

    <script>
        const availablePallets = {{ $status->available_pallets }};
        const availableSlots = {{ $status->available_slots }};

        const skuSelect = document.getElementById('calc_sku');
        const qtyInput = document.getElementById('calc_qty');
        const inputLabel = document.getElementById('calc_input_label');
        const resultBox = document.getElementById('calc_result_box');

        function calculateSufficiency() {
            const cartonsPerPallet = parseInt(skuSelect.value);
            const rawQty = parseInt(qtyInput.value);

            if (!rawQty || rawQty <= 0) {
                resultBox.style.background = 'rgba(255,255,255,0.65)';
                resultBox.style.borderColor = 'var(--border-subtle)';
                resultBox.style.color = 'var(--text-muted)';
                resultBox.innerHTML =
                    '<span>Ketik jumlah perkiraan di atas untuk melihat hasil pengecekan fisik pallet dan slot ruang Gudang P2...</span>';
                return;
            }

            let neededPallets = rawQty;
            let conversionNote = '';

            if (cartonsPerPallet > 0) {
                neededPallets = Math.ceil(rawQty / cartonsPerPallet);
                conversionNote =
                    `<div style="font-size: 13px; margin-bottom: 6px;">Konversi: <strong class="mono">${rawQty}</strong> karton ÷ <strong class="mono">${cartonsPerPallet}</strong> ktn/plt = membutuhkan <strong class="mono">${neededPallets} pallet</strong></div>`;
            }

            const palletEnough = availablePallets >= neededPallets;
            const slotEnough = availableSlots >= neededPallets;

            if (palletEnough && slotEnough) {
                const remPallets = availablePallets - neededPallets;
                const remSlots = availableSlots - neededPallets;
                resultBox.style.background = 'rgba(236, 253, 245, 0.9)';
                resultBox.style.borderColor = '#34d399';
                resultBox.style.color = '#064e3b';
                resultBox.innerHTML = `
                ${conversionNote}
                <div style="font-size: 16px; font-weight: 800; color: #047857; margin-bottom: 4px;">STATUS: CUKUP / AMAN UNTUK DITERIMA</div>
                <div style="font-size: 13px;">Perkiraan sisa setelah barang masuk: <strong class="mono">${remPallets} pallet kosong</strong> & <strong class="mono">${remSlots} slot ruang</strong>.</div>
            `;
            } else {
                let reasons = [];
                if (!palletEnough) reasons.push(
                    `Fisik pallet kosong kurang <strong class="mono">${neededPallets - availablePallets} pallet</strong>`
                );
                if (!slotEnough) reasons.push(
                    `Kapasitas slot ruang kurang <strong class="mono">${neededPallets - availableSlots} slot</strong>`
                );

                resultBox.style.background = 'rgba(255, 241, 242, 0.92)';
                resultBox.style.borderColor = '#fb7185';
                resultBox.style.color = '#881337';
                resultBox.innerHTML = `
                ${conversionNote}
                <div style="font-size: 16px; font-weight: 800; color: #be123c; margin-bottom: 4px;">STATUS: TIDAK CUKUP / KAPASITAS PENUH</div>
                <div style="font-size: 13px;">Kendala: ${reasons.join(' dan ')}.</div>
            `;
            }
        }

        skuSelect.addEventListener('change', () => {
            inputLabel.textContent = parseInt(skuSelect.value) > 0 ?
                '2. Perkiraan Barang Masuk (Karton/Dus)' :
                '2. Perkiraan Barang Masuk (Pallet)';
            calculateSufficiency();
        });

        qtyInput.addEventListener('input', calculateSufficiency);
    </script>
@endsection
