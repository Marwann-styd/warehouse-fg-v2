@extends('layouts.app')

@section('content')
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-2">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">{{ $status->warehouse_name }} ({{ $status->warehouse_code }})
            </h1>
            <p class="text-sm text-slate-500">Monitoring Ketersediaan Fisik Pallet & Kapasitas Ruang —
                {{ now()->translatedFormat('l, d F Y') }}</p>
        </div>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('master.index') }}"
                class="inline-flex items-center gap-2 bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 px-4 py-2 rounded-xl text-sm font-semibold shadow-sm">
                ⚙️ Atur Aset Pallet & SKU P2
            </a>
        @endif
    </div>

    <!-- 4 Kartu Status Real-Time -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <!-- Card 1: Fisik Pallet -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Sisa Fisik Pallet Kosong</p>
            <div class="mt-2 flex items-baseline gap-2">
                <span class="text-3xl font-extrabold text-emerald-600">{{ $status->available_pallets }}</span>
                <span class="text-sm font-medium text-slate-500">Pallet Siap Pakai</span>
            </div>
            <p class="mt-3 text-xs text-slate-500 border-t pt-2">
                Total: <b>{{ $status->total_pallets }}</b> | Terpakai: <b>{{ $status->used_pallets }}</b> | Rusak: <b
                    class="text-rose-600">{{ $status->damaged_pallets }}</b>
            </p>
        </div>

        <!-- Card 2: Kapasitas Slot Gudang P2 -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Sisa Kapasitas Ruang P2</p>
            <div class="mt-2 flex items-baseline gap-2">
                <span class="text-3xl font-extrabold text-blue-600">{{ $status->available_slots }}</span>
                <span class="text-sm font-medium text-slate-500">Slot Kosong</span>
            </div>
            <div class="mt-3 border-t pt-2">
                <div class="flex justify-between text-xs text-slate-500 mb-1">
                    <span>Terisi: {{ $status->used_slots }} / {{ $status->max_capacity_slots }}</span>
                    <span class="font-bold">{{ $status->occupancy_percentage }}%</span>
                </div>
                <div class="w-full bg-slate-200 rounded-full h-1.5">
                    <div class="bg-blue-600 h-1.5 rounded-full"
                        style="width: {{ min(100, $status->occupancy_percentage) }}%"></div>
                </div>
            </div>
        </div>

        <!-- Card 3: Masuk Hari Ini -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Barang Masuk Hari Ini</p>
            <div class="mt-2 flex items-baseline gap-2">
                <span class="text-3xl font-extrabold text-slate-800">+{{ $todayIn }}</span>
                <span class="text-sm font-medium text-slate-500">Pallet</span>
            </div>
            <p class="mt-3 text-xs text-slate-500 border-t pt-2">Akumulasi input masuk tanggal {{ now()->format('d/m/Y') }}
            </p>
        </div>

        <!-- Card 4: Keluar Hari Ini -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Barang Keluar Hari Ini</p>
            <div class="mt-2 flex items-baseline gap-2">
                <span class="text-3xl font-extrabold text-amber-600">-{{ $todayOut }}</span>
                <span class="text-sm font-medium text-slate-500">Pallet</span>
            </div>
            <p class="mt-3 text-xs text-slate-500 border-t pt-2">Akumulasi pengiriman tanggal {{ now()->format('d/m/Y') }}
            </p>
        </div>
    </div>

    <!-- Kalkulator Cek Kecukupan Hari Ini (Core Feature) -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 mb-6">
        <h2 class="text-lg font-extrabold text-slate-800 mb-1">🔍 Simulasi Cepat: Cukup Nggak Buat Barang Masuk Hari Ini?
        </h2>
        <p class="text-xs text-slate-500 mb-4">Masukkan rencana barang masuk hari ini (langsung jumlah pallet atau hitung
            otomatis dari jumlah dus/karton SKU).</p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Pilih SKU (Opsional - Jika Hitung Karton)</label>
                <select id="calc_sku" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm">
                    <option value="0">-- Input Langsung Jumlah Pallet --</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->cartons_per_pallet }}">
                            {{ $product->sku_code }} - {{ $product->name }} ({{ $product->cartons_per_pallet }} ktn/plt)
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label id="calc_input_label" class="block text-xs font-bold text-slate-600 mb-1">Estimasi Barang Masuk
                    (Pallet)</label>
                <input type="number" id="calc_qty" min="1" placeholder="Contoh: 50"
                    class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm font-bold">
            </div>

            <div id="calc_result_box" class="rounded-xl p-3.5 border bg-slate-50 border-slate-200 text-sm">
                <span class="text-slate-500">Ketik angka estimasi di samping untuk cek kecukupan otomatis...</span>
            </div>
        </div>
    </div>

    <!-- Grid Bawah: Form Input Cepat & Tabel Log Hari Ini -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Input Aktivitas -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 h-fit">
            <h3 class="text-base font-extrabold text-slate-800 mb-4">⚡ Catat Aktivitas Gudang P2</h3>
            <form action="{{ route('logs.store') }}" method="POST" class="space-y-3.5">
                @csrf
                <div class="grid grid-cols-3 gap-2">
                    <div class="col-span-2">
                        <label class="block text-xs font-bold text-slate-600 mb-1">Jenis Aktivitas</label>
                        <select name="type" required
                            class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs font-semibold">
                            <option value="IN">🟢 Barang Masuk</option>
                            <option value="OUT">🟠 Barang Keluar / Kirim</option>
                            <option value="ADD_PALLET">🔵 + Pallet Baru (Aset)</option>
                            <option value="DAMAGED">🔴 Pallet Rusak (Bad)</option>
                            <option value="REPAIR">🟣 Pallet Repair</option>
                            <option value="DISPOSE">⚫ Afkir Permanen</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Shift Kerja</label>
                        <select name="shift" required
                            class="w-full border border-slate-300 rounded-xl px-2.5 py-2 text-xs font-bold bg-slate-50">
                            <option value="Shift 1" {{ $currentShift === 'Shift 1' ? 'selected' : '' }}>Shift 1</option>
                            <option value="Shift 2" {{ $currentShift === 'Shift 2' ? 'selected' : '' }}>Shift 2</option>
                            <option value="Shift 3" {{ $currentShift === 'Shift 3' ? 'selected' : '' }}>Shift 3</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Kode SKU (Opsional)</label>
                    <select name="product_id" id="form_sku"
                        class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm">
                        <option value="" data-cpp="0">-- Tanpa SKU Spesifik --</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}" data-cpp="{{ $product->cartons_per_pallet }}">
                                {{ $product->sku_code }} - {{ $product->name }} ({{ $product->cartons_per_pallet }}
                                ktn/plt)
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Jumlah Karton (Opsional)</label>
                        <input type="number" name="carton_qty" id="form_carton" min="0" placeholder="0"
                            class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Jumlah Pallet *</label>
                        <input type="number" name="pallet_qty" id="form_pallet" min="1" required placeholder="0"
                            class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm font-bold">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Keterangan / No. DO / Line</label>
                    <input type="text" name="notes" placeholder="Contoh: Line Produksi 2 / DO-8812"
                        class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm">
                </div>

                <button type="submit"
                    class="w-full bg-slate-900 hover:bg-slate-800 text-white font-bold py-2.5 rounded-xl text-sm transition">
                    Simpan & Update Stok P2
                </button>
            </form>
        </div>

        <!-- Tabel Log Hari Ini -->
        <div class="lg:col-span-2 bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-extrabold text-slate-800">📋 Log Pergerakan Hari Ini
                    ({{ now()->format('d M Y') }})</h3>
                <a href="{{ route('reports.index') }}" class="text-xs font-bold text-emerald-600 hover:underline">Lihat
                    Semua Rekap →</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 text-xs uppercase text-slate-400">
                            <th class="py-2.5 px-2">Jam / Shift</th>
                            <th class="py-2.5 px-2">Aktivitas</th>
                            <th class="py-2.5 px-2">SKU</th>
                            <th class="py-2.5 px-2 text-right">Pallet</th>
                            <th class="py-2.5 px-2">Keterangan</th>
                            <th class="py-2.5 px-2 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($todayLogs as $log)
                            <tr class="hover:bg-slate-50">
                                <td class="py-2.5 px-2 text-xs">
                                    <span
                                        class="font-semibold text-slate-700">{{ $log->created_at->format('H:i') }}</span>
                                    <span class="block text-[11px] text-slate-400">{{ $log->shift }}</span>
                                </td>
                                <td class="py-2.5 px-2 font-semibold text-xs">
                                    @switch($log->type)
                                        @case('IN')
                                            <span class="bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded">MASUK</span>
                                        @break

                                        @case('OUT')
                                            <span class="bg-amber-100 text-amber-700 px-2 py-0.5 rounded">KELUAR</span>
                                        @break

                                        @case('ADD_PALLET')
                                            <span class="bg-blue-100 text-blue-700 px-2 py-0.5 rounded">+ PALLET BARU</span>
                                        @break

                                        @case('DAMAGED')
                                            <span class="bg-rose-100 text-rose-700 px-2 py-0.5 rounded">RUSAK</span>
                                        @break

                                        @case('REPAIR')
                                            <span class="bg-purple-100 text-purple-700 px-2 py-0.5 rounded">REPAIR</span>
                                        @break

                                        @case('DISPOSE')
                                            <span class="bg-slate-200 text-slate-700 px-2 py-0.5 rounded">AFKIR</span>
                                        @break
                                    @endswitch
                                </td>
                                <td class="py-2.5 px-2 text-xs font-mono">{{ $log->product->sku_code ?? '-' }}</td>
                                <td class="py-2.5 px-2 text-right font-bold">{{ $log->pallet_qty }}</td>
                                <td class="py-2.5 px-2 text-xs text-slate-600">{{ $log->notes ?? '-' }}</td>
                                <td class="py-2.5 px-2 text-center">
                                    <form action="{{ route('logs.destroy', $log) }}" method="POST"
                                        onsubmit="return confirm('Batalkan log ini dan kembalikan stok?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="text-xs text-rose-600 hover:underline font-semibold">Batal</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-8 text-center text-slate-400 text-sm">Belum ada aktivitas
                                        tercatat hari ini di Gudang P2.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Script Kalkulator Instan & Auto-Convert Form -->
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
                    resultBox.className = 'rounded-xl p-3.5 border bg-slate-50 border-slate-200 text-sm';
                    resultBox.innerHTML =
                        '<span class="text-slate-500">Ketik angka estimasi di samping untuk cek kecukupan otomatis...</span>';
                    return;
                }

                let neededPallets = rawQty;
                let conversionNote = '';

                if (cartonsPerPallet > 0) {
                    neededPallets = Math.ceil(rawQty / cartonsPerPallet);
                    conversionNote =
                        `<div class="text-xs mb-1 opacity-80">${rawQty} karton ÷ ${cartonsPerPallet} = butuh <b>${neededPallets} pallet</b></div>`;
                }

                const palletEnough = availablePallets >= neededPallets;
                const slotEnough = availableSlots >= neededPallets;

                if (palletEnough && slotEnough) {
                    const remPallets = availablePallets - neededPallets;
                    const remSlots = availableSlots - neededPallets;
                    resultBox.className = 'rounded-xl p-3.5 border bg-emerald-50 border-emerald-400 text-emerald-900 text-sm';
                    resultBox.innerHTML = `
                ${conversionNote}
                <div class="font-extrabold text-emerald-700">🟢 STATUS: CUKUP / AMAN</div>
                <div class="text-xs mt-0.5">Sisa setelah masuk: <b>${remPallets} pallet kosong</b> & <b>${remSlots} slot P2</b>.</div>
            `;
                } else {
                    let reasons = [];
                    if (!palletEnough) reasons.push(`Fisik pallet kurang <b>${neededPallets - availablePallets}</b>`);
                    if (!slotEnough) reasons.push(`Slot Gudang P2 kurang <b>${neededPallets - availableSlots}</b>`);

                    resultBox.className = 'rounded-xl p-3.5 border bg-rose-50 border-rose-400 text-rose-900 text-sm';
                    resultBox.innerHTML = `
                ${conversionNote}
                <div class="font-extrabold text-rose-700">🔴 STATUS: TIDAK CUKUP!</div>
                <div class="text-xs mt-0.5">${reasons.join(' & ')}.</div>
            `;
                }
            }

            skuSelect.addEventListener('change', () => {
                inputLabel.textContent = parseInt(skuSelect.value) > 0 ?
                    'Estimasi Barang Masuk (Karton/Dus)' :
                    'Estimasi Barang Masuk (Pallet)';
                calculateSufficiency();
            });

            qtyInput.addEventListener('input', calculateSufficiency);

            const formSku = document.getElementById('form_sku');
            const formCarton = document.getElementById('form_carton');
            const formPallet = document.getElementById('form_pallet');

            function autoCalculateFormPallet() {
                const selectedOption = formSku.options[formSku.selectedIndex];
                const cpp = parseInt(selectedOption.getAttribute('data-cpp')) || 0;
                const cartons = parseInt(formCarton.value) || 0;

                if (cpp > 0 && cartons > 0) {
                    formPallet.value = Math.ceil(cartons / cpp);
                }
            }

            formSku.addEventListener('change', autoCalculateFormPallet);
            formCarton.addEventListener('input', autoCalculateFormPallet);
        </script>
    @endsection
