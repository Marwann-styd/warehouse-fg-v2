<?php

namespace App\Http\Controllers;

use App\Models\DailyLog;
use App\Models\Product;
use App\Models\WarehouseStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $status = WarehouseStatus::firstOrCreate(
            ['warehouse_code' => 'P2'],
            [
                'warehouse_name' => 'Gudang Finished Goods P2',
                'max_capacity_slots' => 500,
                'used_slots' => 0,
                'total_pallets' => 500,
                'used_pallets' => 0,
                'damaged_pallets' => 0,
            ]
        );

        $products = Product::where('is_active', true)->orderBy('sku_code')->get();

        $today = now()->toDateString();
        $todayLogs = DailyLog::with(['user', 'product'])
            ->whereDate('log_date', $today)
            ->latest()
            ->get();

        $todayIn = $todayLogs->where('type', 'IN')->sum('pallet_qty');
        $todayOut = $todayLogs->where('type', 'OUT')->sum('pallet_qty');

        // Auto-deteksi saran shift berdasarkan jam sekarang
        $hour = now()->hour;
        $currentShift = ($hour >= 6 && $hour < 14) ? 'Shift 1' : (($hour >= 14 && $hour < 22) ? 'Shift 2' : 'Shift 3');

        // Data grafik pergerakan 7 hari terakhir (untuk kolom kanan Bento Grid)
        $startDate = now()->subDays(6)->toDateString();
        $recentLogs = DailyLog::whereBetween('log_date', [$startDate, $today])
            ->whereIn('type', ['IN', 'OUT'])
            ->get();

        $weeklyStats = [];
        $maxWeeklyVolume = 1;
        for ($i = 6; $i >= 0; $i--) {
            $dateObj = now()->subDays($i);
            $dateStr = $dateObj->toDateString();
            $dayLogs = $recentLogs->filter(fn($item) => $item->log_date->toDateString() === $dateStr);

            $inQty = $dayLogs->where('type', 'IN')->sum('pallet_qty');
            $outQty = $dayLogs->where('type', 'OUT')->sum('pallet_qty');
            $totalVol = $inQty + $outQty;

            if ($totalVol > $maxWeeklyVolume) {
                $maxWeeklyVolume = $totalVol;
            }

            $weeklyStats[] = [
                'day' => $dateObj->translatedFormat('D'),
                'date' => $dateObj->format('d/m'),
                'in' => $inQty,
                'out' => $outQty,
                'total' => $totalVol,
                'is_today' => $i === 0,
            ];
        }

        return view('dashboard.index', compact(
            'status',
            'products',
            'todayLogs',
            'todayIn',
            'todayOut',
            'currentShift',
            'weeklyStats',
            'maxWeeklyVolume'
        ));
    }

    public function simulasi()
    {
        $status = WarehouseStatus::firstOrCreate(
            ['warehouse_code' => 'P2'],
            [
                'warehouse_name' => 'Gudang Finished Goods P2',
                'max_capacity_slots' => 500,
                'used_slots' => 0,
                'total_pallets' => 500,
                'used_pallets' => 0,
                'damaged_pallets' => 0,
            ]
        );

        $products = Product::where('is_active', true)->orderBy('sku_code')->get();

        return view('dashboard.simulasi', compact('status', 'products'));
    }

    public function aktivitas(Request $request)
    {
        $status = WarehouseStatus::firstOrCreate(
            ['warehouse_code' => 'P2'],
            [
                'warehouse_name' => 'Gudang Finished Goods P2',
                'max_capacity_slots' => 500,
                'used_slots' => 0,
                'total_pallets' => 500,
                'used_pallets' => 0,
                'damaged_pallets' => 0,
            ]
        );

        $products = Product::where('is_active', true)->orderBy('sku_code')->get();

        $today = now()->toDateString();
        $todayLogs = DailyLog::with(['user', 'product'])
            ->whereDate('log_date', $today)
            ->latest()
            ->get();

        $hour = now()->hour;
        $currentShift = ($hour >= 6 && $hour < 14) ? 'Shift 1' : (($hour >= 14 && $hour < 22) ? 'Shift 2' : 'Shift 3');

        // Menangkap parameter ?type=IN atau ?type=OUT dari tombol cepat di Dashboard
        $selectedType = in_array($request->query('type'), ['IN', 'OUT', 'ADD_PALLET', 'DAMAGED', 'REPAIR', 'DISPOSE'])
            ? $request->query('type')
            : 'IN';

        return view('dashboard.aktivitas', compact(
            'status',
            'products',
            'todayLogs',
            'currentShift',
            'selectedType'
        ));
    }

    public function storeLog(Request $request)
    {
        $validated = $request->validate([
            'type' => ['required', 'in:IN,OUT,ADD_PALLET,DAMAGED,REPAIR,DISPOSE'],
            'shift' => ['required', 'in:Shift 1,Shift 2,Shift 3'],
            'product_id' => ['nullable', 'exists:products,id'],
            'pallet_qty' => ['required', 'integer', 'min:1'],
            'carton_qty' => ['nullable', 'integer', 'min:0'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $qty = (int) $validated['pallet_qty'];
        $type = $validated['type'];

        return DB::transaction(function () use ($validated, $qty, $type) {
            $status = WarehouseStatus::lockForUpdate()->firstOrFail();

            if ($type === 'IN') {
                if ($qty > $status->available_pallets) {
                    return back()->with('error', "Gagal! Fisik pallet kosong cuma sisa {$status->available_pallets} pallet (kurang " . ($qty - $status->available_pallets) . " pallet).");
                }
                if ($qty > $status->available_slots) {
                    return back()->with('error', "Gagal! Kapasitas slot Gudang P2 cuma sisa {$status->available_slots} slot (kurang " . ($qty - $status->available_slots) . " slot).");
                }
                $status->used_pallets += $qty;
                $status->used_slots += $qty;
            } elseif ($type === 'OUT') {
                if ($qty > $status->used_pallets || $qty > $status->used_slots) {
                    return back()->with('error', "Gagal! Jumlah pallet terisi saat ini cuma {$status->used_pallets} pallet.");
                }
                $status->used_pallets -= $qty;
                $status->used_slots -= $qty;
            } elseif ($type === 'ADD_PALLET') {
                $status->total_pallets += $qty;
            } elseif ($type === 'DAMAGED') {
                if ($qty > $status->available_pallets) {
                    return back()->with('error', "Gagal! Sisa pallet kosong siap pakai cuma {$status->available_pallets} pallet.");
                }
                $status->damaged_pallets += $qty;
            } elseif ($type === 'REPAIR') {
                if ($qty > $status->damaged_pallets) {
                    return back()->with('error', "Gagal! Jumlah pallet rusak tercatat cuma {$status->damaged_pallets} pallet.");
                }
                $status->damaged_pallets -= $qty;
            } elseif ($type === 'DISPOSE') {
                if ($qty > $status->damaged_pallets) {
                    return back()->with('error', "Gagal! Jumlah pallet rusak tercatat cuma {$status->damaged_pallets} pallet.");
                }
                $status->damaged_pallets -= $qty;
                $status->total_pallets -= $qty;
            }

            $status->save();

            DailyLog::create([
                'user_id' => Auth::id(),
                'product_id' => $validated['product_id'] ?? null,
                'log_date' => now()->toDateString(),
                'shift' => $validated['shift'],
                'type' => $type,
                'pallet_qty' => $qty,
                'carton_qty' => $validated['carton_qty'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);

            return back()->with('success', "Aktivitas ({$validated['shift']}) Gudang P2 berhasil dicatat!");
        });
    }

    public function destroyLog(DailyLog $log)
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (! $user || ! $user->isAdmin()) {
            abort(403, 'Hanya Supervisor / Admin yang dapat membatalkan transaksi.');
        }
        return DB::transaction(function () use ($log) {
            $status = WarehouseStatus::lockForUpdate()->firstOrFail();
            $qty = $log->pallet_qty;

            if ($log->type === 'IN') {
                $status->used_pallets = max(0, $status->used_pallets - $qty);
                $status->used_slots = max(0, $status->used_slots - $qty);
            } elseif ($log->type === 'OUT') {
                $status->used_pallets += $qty;
                $status->used_slots += $qty;
            } elseif ($log->type === 'ADD_PALLET') {
                $status->total_pallets = max(0, $status->total_pallets - $qty);
            } elseif ($log->type === 'DAMAGED') {
                $status->damaged_pallets = max(0, $status->damaged_pallets - $qty);
            } elseif ($log->type === 'REPAIR') {
                $status->damaged_pallets += $qty;
            } elseif ($log->type === 'DISPOSE') {
                $status->damaged_pallets += $qty;
                $status->total_pallets += $qty;
            }

            $status->save();
            $log->delete();

            return back()->with('success', 'Log dibatalkan & stok pallet/slot otomatis dikembalikan.');
        });
    }

    public function reports(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());
        $shift = $request->input('shift', 'ALL');

        $query = DailyLog::with(['user', 'product'])
            ->whereBetween('log_date', [$startDate, $endDate]);

        if ($shift !== 'ALL') {
            $query->where('shift', $shift);
        }

        $logs = $query->orderBy('log_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        // Hitung ringkasan per Shift untuk serah terima
        $shiftSummary = [
            'Shift 1' => [
                'in' => $logs->where('shift', 'Shift 1')->where('type', 'IN')->sum('pallet_qty'),
                'out' => $logs->where('shift', 'Shift 1')->where('type', 'OUT')->sum('pallet_qty'),
                'bad' => $logs->where('shift', 'Shift 1')->where('type', 'DAMAGED')->sum('pallet_qty'),
            ],
            'Shift 2' => [
                'in' => $logs->where('shift', 'Shift 2')->where('type', 'IN')->sum('pallet_qty'),
                'out' => $logs->where('shift', 'Shift 2')->where('type', 'OUT')->sum('pallet_qty'),
                'bad' => $logs->where('shift', 'Shift 2')->where('type', 'DAMAGED')->sum('pallet_qty'),
            ],
            'Shift 3' => [
                'in' => $logs->where('shift', 'Shift 3')->where('type', 'IN')->sum('pallet_qty'),
                'out' => $logs->where('shift', 'Shift 3')->where('type', 'OUT')->sum('pallet_qty'),
                'bad' => $logs->where('shift', 'Shift 3')->where('type', 'DAMAGED')->sum('pallet_qty'),
            ],
        ];

        // Ringkasan pergerakan per Kode SKU
        $skuSummary = $logs->whereNotNull('product_id')
            ->groupBy('product_id')
            ->map(function ($items) {
                $product = $items->first()->product;
                return [
                    'sku_code' => $product->sku_code,
                    'name' => $product->name,
                    'in_pallets' => $items->where('type', 'IN')->sum('pallet_qty'),
                    'in_cartons' => $items->where('type', 'IN')->sum('carton_qty'),
                    'out_pallets' => $items->where('type', 'OUT')->sum('pallet_qty'),
                    'out_cartons' => $items->where('type', 'OUT')->sum('carton_qty'),
                ];
            })
            ->sortBy('sku_code');

        $status = WarehouseStatus::first();

        return view('reports.index', compact('logs', 'status', 'startDate', 'endDate', 'shift', 'shiftSummary', 'skuSummary'));
    }

    public function exportReportsCsv(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());
        $shift = $request->input('shift', 'ALL');

        $query = DailyLog::with(['user', 'product'])
            ->whereBetween('log_date', [$startDate, $endDate]);

        if ($shift !== 'ALL') {
            $query->where('shift', $shift);
        }

        $logs = $query->orderBy('log_date', 'asc')->orderBy('created_at', 'asc')->get();

        $filename = "laporan_pallet_p2_{$startDate}_sd_{$endDate}.csv";
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($logs) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Tanggal', 'Jam', 'Shift', 'Aktivitas', 'Kode SKU', 'Nama Produk', 'Jumlah Pallet', 'Jumlah Karton', 'Petugas', 'Keterangan']);

            foreach ($logs as $log) {
                fputcsv($file, [
                    $log->log_date->format('Y-m-d'),
                    $log->created_at->format('H:i'),
                    $log->shift,
                    $log->type,
                    $log->product->sku_code ?? '-',
                    $log->product->name ?? '-',
                    $log->pallet_qty,
                    $log->carton_qty ?? 0,
                    $log->user->name,
                    $log->notes ?? '-',
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
