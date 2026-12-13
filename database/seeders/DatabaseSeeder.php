<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use App\Models\WarehouseStatus;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@p2.local'],
            [
                'name' => 'Supervisor Gudang P2',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'petugas@p2.local'],
            [
                'name' => 'Petugas Gudang P2',
                'password' => Hash::make('password'),
                'role' => 'petugas',
            ]
        );

        WarehouseStatus::firstOrCreate(
            ['warehouse_code' => 'P2'],
            [
                'warehouse_name' => 'Gudang Finished Goods P2',
                'max_capacity_slots' => 500,
                'used_slots' => 320,
                'total_pallets' => 550,
                'used_pallets' => 320,
                'damaged_pallets' => 15,
            ]
        );

        Product::updateOrCreate(
            ['sku_code' => 'SKU-P2-001'],
            [
                'name' => 'Produk Contoh Varian A (Dummy)',
                'cartons_per_pallet' => 50,
                'is_active' => true,
            ]
        );

        Product::updateOrCreate(
            ['sku_code' => 'SKU-P2-002'],
            [
                'name' => 'Produk Contoh Varian B (Dummy)',
                'cartons_per_pallet' => 40,
                'is_active' => true,
            ]
        );
    }
}
