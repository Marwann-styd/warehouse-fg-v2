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

        return view('dashboard.index', compact(
            'status',
            'products',
            'todayLogs',
            'todayIn',
            'todayOut'
        ));
    }

    public function storeLog(Request $request)
    {
        $validated = $request->validate([
            'type' => ['required', 'in:IN,OUT,ADD_PALLET,DAMAGED,REPAIR,DISPOSE'],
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
                'type' => $type,
                'pallet_qty' => $qty,
                'carton_qty' => $validated['carton_qty'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);

            return back()->with('success', 'Aktivitas Gudang P2 berhasil dicatat!');
        });
    }

    public function destroyLog(DailyLog $log)
    {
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

        $logs = DailyLog::with(['user', 'product'])
            ->whereBetween('log_date', [$startDate, $endDate])
            ->orderBy('log_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        $status = WarehouseStatus::first();

        return view('reports.index', compact('logs', 'status', 'startDate', 'endDate'));
    }
}
