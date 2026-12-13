<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\WarehouseStatus;
use Illuminate\Http\Request;

class MasterController extends Controller
{
    public function index()
    {
        $status = WarehouseStatus::firstOrFail();
        $products = Product::orderBy('sku_code')->get();

        return view('master.index', compact('status', 'products'));
    }

    public function updateStatus(Request $request)
    {
        $validated = $request->validate([
            'warehouse_name' => ['required', 'string', 'max:100'],
            'max_capacity_slots' => ['required', 'integer', 'min:1'],
            'used_slots' => ['required', 'integer', 'min:0'],
            'total_pallets' => ['required', 'integer', 'min:1'],
            'used_pallets' => ['required', 'integer', 'min:0'],
            'damaged_pallets' => ['required', 'integer', 'min:0'],
        ]);

        if ($validated['used_slots'] > $validated['max_capacity_slots']) {
            return back()->with('error', 'Slot terisi tidak boleh melebihi kapasitas maksimal Gudang P2.');
        }

        if (($validated['used_pallets'] + $validated['damaged_pallets']) > $validated['total_pallets']) {
            return back()->with('error', 'Total pallet terpakai + rusak tidak boleh melebihi total aset fisik pallet P2.');
        }

        $status = WarehouseStatus::firstOrFail();
        $status->update($validated);

        return back()->with('success', 'Data aset pallet & kapasitas Gudang P2 berhasil diperbarui!');
    }

    public function storeProduct(Request $request)
    {
        $validated = $request->validate([
            'sku_code' => ['required', 'string', 'max:50', 'unique:products,sku_code'],
            'name' => ['required', 'string', 'max:150'],
            'cartons_per_pallet' => ['required', 'integer', 'min:1'],
        ]);

        Product::create($validated);

        return back()->with('success', 'Kode SKU baru berhasil ditambahkan ke Gudang P2.');
    }

    public function destroyProduct(Product $product)
    {
        $product->delete();
        return back()->with('success', 'Kode SKU berhasil dihapus.');
    }
}
