<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use App\Models\WarehouseStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class MasterController extends Controller
{
    private function authorizeAdmin(): void
    {
        if (Auth::user()?->role !== 'admin') {
            abort(403, 'Akses ditolak. Halaman ini khusus Supervisor / Admin Gudang P2.');
        }
    }

    public function index()
    {
        $this->authorizeAdmin();

        $status = WarehouseStatus::firstOrFail();
        $products = Product::orderBy('sku_code')->get();
        $users = User::orderBy('role')->orderBy('name')->get();

        return view('master.index', compact('status', 'products', 'users'));
    }

    public function updateStatus(Request $request)
    {
        $this->authorizeAdmin();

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
        $this->authorizeAdmin();

        $validated = $request->validate([
            'sku_code' => ['required', 'string', 'max:50', 'unique:products,sku_code'],
            'name' => ['required', 'string', 'max:150'],
            'cartons_per_pallet' => ['required', 'integer', 'min:1'],
        ]);

        Product::create($validated);

        return back()->with('success', 'Kode SKU baru berhasil ditambahkan ke Gudang P2.');
    }

    public function updateProduct(Request $request, Product $product)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'sku_code' => ['required', 'string', 'max:50', 'unique:products,sku_code,' . $product->id],
            'name' => ['required', 'string', 'max:150'],
            'cartons_per_pallet' => ['required', 'integer', 'min:1'],
        ]);

        $product->update($validated);

        return back()->with('success', "Data SKU {$product->sku_code} berhasil diperbarui!");
    }

    public function destroyProduct(Product $product)
    {
        $this->authorizeAdmin();

        try {
            $product->delete();
            return back()->with('success', 'Kode SKU berhasil dihapus.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Kode SKU tidak dapat dihapus karena sudah tercatat pada riwayat pergerakan Gudang P2.');
        }
    }

    public function downloadSkuTemplate()
    {
        $this->authorizeAdmin();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="template_sku_gudang_p2.csv"',
        ];

        $callback = function () {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['sku_code', 'name', 'cartons_per_pallet']);
            fputcsv($file, ['SKU-P2-101', 'Contoh Produk Indomie Goreng', '50']);
            fputcsv($file, ['SKU-P2-102', 'Contoh Produk Indomie Soto', '50']);
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function importProducts(Request $request)
    {
        $this->authorizeAdmin();

        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ]);

        $file = fopen($request->file('csv_file')->getRealPath(), 'r');
        $header = fgetcsv($file);

        $imported = 0;
        while (($row = fgetcsv($file)) !== false) {
            if (count($row) === 1 && str_contains($row[0], ';')) {
                $row = explode(';', $row[0]);
            }

            if (count($row) < 3) {
                continue;
            }

            $skuCode = trim($row[0]);
            $name = trim($row[1]);
            $cartons = (int) trim($row[2]);

            if ($skuCode === '' || $name === '' || $cartons < 1) {
                continue;
            }

            Product::updateOrCreate(
                ['sku_code' => $skuCode],
                [
                    'name' => $name,
                    'cartons_per_pallet' => $cartons,
                    'is_active' => true,
                ]
            );
            $imported++;
        }
        fclose($file);

        return back()->with('success', "Berhasil mengimpor / memperbarui {$imported} data SKU Gudang P2!");
    }

    public function storeUser(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email'],
            'role' => ['required', 'in:admin,petugas'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Akun pengguna baru berhasil dibuat!');
    }

    public function updateUser(Request $request, User $user)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email,' . $user->id],
            'role' => ['required', 'in:admin,petugas'],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return back()->with('success', "Data akun {$user->name} berhasil diperbarui!");
    }

    public function destroyUser(User $user)
    {
        $this->authorizeAdmin();

        if ($user->id === Auth::id()) {
            return back()->with('error', 'Gagal! Anda tidak dapat menghapus akun yang sedang Anda gunakan.');
        }

        try {
            $user->delete();
            return back()->with('success', "Akun {$user->name} berhasil dihapus.");
        } catch (\Throwable $e) {
            return back()->with('error', 'Akun tidak dapat dihapus karena masih memiliki riwayat catatan aktivitas Gudang P2.');
        }
    }
}
