<?php

namespace Database\Seeders;

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\Unit;
use App\Models\Product;
use App\Models\Warehouse;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        $piece = Unit::create([
            'name' => 'Piece',
            'abbreviation' => 'pc'
        ]);

        $electronics = Category::create([
            'name' => 'Electronics',
            'description' => 'Electronic products'
        ]);

        $supplier = Supplier::create([
            'company_name' => 'ABC Trading',
            'contact_person' => 'Juan Dela Cruz',
            'email' => 'supplier@example.com',
            'phone' => '09123456789',
            'address' => 'Manila, Philippines'
        ]);

        Product::create([
            'sku' => 'SKU-001',
            'barcode' => '123456789',
            'name' => 'Wireless Mouse',
            'description' => 'Bluetooth Mouse',
            'category_id' => $electronics->id,
            'supplier_id' => $supplier->id,
            'unit_id' => $piece->id,
            'price' => 799,
            'cost' => 500,
            'minimum_stock' => 10,
            'status' => 'active'
        ]);

        Warehouse::create([
            'name' => 'Main Warehouse',
            'address' => 'Laguna'
        ]);
    }
}
