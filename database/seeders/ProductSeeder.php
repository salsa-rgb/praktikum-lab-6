<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [

            [
                'category_id' => 5,
                'supplier_id' => 1,
                'product_code' => 'PRD001',
                'product_name' => 'Logitech Mouse M185',
                'unit' => 'pcs',
                'minimum_stock' => 10,
                'safety_stock' => 20,
                'lead_time' => 5,
                'avg_daily_sales' => 4,
                'selling_price' => 180000,
                'purchase_price' => 140000,
            ],

            [
                'category_id' => 5,
                'supplier_id' => 1,
                'product_code' => 'PRD002',
                'product_name' => 'Logitech Keyboard K120',
                'unit' => 'pcs',
                'minimum_stock' => 8,
                'safety_stock' => 15,
                'lead_time' => 5,
                'avg_daily_sales' => 3,
                'selling_price' => 220000,
                'purchase_price' => 170000,
            ],

            [
                'category_id' => 1,
                'supplier_id' => 5,
                'product_code' => 'PRD003',
                'product_name' => 'Epson L3210 Printer',
                'unit' => 'pcs',
                'minimum_stock' => 5,
                'safety_stock' => 10,
                'lead_time' => 7,
                'avg_daily_sales' => 1,
                'selling_price' => 2750000,
                'purchase_price' => 2450000,
            ],

            [
                'category_id' => 4,
                'supplier_id' => 3,
                'product_code' => 'PRD004',
                'product_name' => 'TP-Link Archer AX1800',
                'unit' => 'pcs',
                'minimum_stock' => 5,
                'safety_stock' => 8,
                'lead_time' => 7,
                'avg_daily_sales' => 1,
                'selling_price' => 950000,
                'purchase_price' => 800000,
            ],

            [
                'category_id' => 1,
                'supplier_id' => 4,
                'product_code' => 'PRD005',
                'product_name' => 'Dell Monitor 24 Inch',
                'unit' => 'pcs',
                'minimum_stock' => 6,
                'safety_stock' => 10,
                'lead_time' => 7,
                'avg_daily_sales' => 2,
                'selling_price' => 2450000,
                'purchase_price' => 2100000,
            ],

            [
                'category_id' => 1,
                'supplier_id' => 5,
                'product_code' => 'PRD006',
                'product_name' => 'HP LaserJet MFP',
                'unit' => 'pcs',
                'minimum_stock' => 4,
                'safety_stock' => 8,
                'lead_time' => 7,
                'avg_daily_sales' => 1,
                'selling_price' => 3400000,
                'purchase_price' => 3000000,
            ],

            [
                'category_id' => 4,
                'supplier_id' => 3,
                'product_code' => 'PRD007',
                'product_name' => 'Cisco Switch 24 Port',
                'unit' => 'pcs',
                'minimum_stock' => 3,
                'safety_stock' => 5,
                'lead_time' => 10,
                'avg_daily_sales' => 1,
                'selling_price' => 4200000,
                'purchase_price' => 3850000,
            ],

            [
                'category_id' => 3,
                'supplier_id' => 4,
                'product_code' => 'PRD008',
                'product_name' => 'Office Chair',
                'unit' => 'pcs',
                'minimum_stock' => 5,
                'safety_stock' => 10,
                'lead_time' => 10,
                'avg_daily_sales' => 1,
                'selling_price' => 950000,
                'purchase_price' => 750000,
            ],

            [
                'category_id' => 3,
                'supplier_id' => 4,
                'product_code' => 'PRD009',
                'product_name' => 'Office Desk',
                'unit' => 'pcs',
                'minimum_stock' => 5,
                'safety_stock' => 8,
                'lead_time' => 10,
                'avg_daily_sales' => 1,
                'selling_price' => 1700000,
                'purchase_price' => 1450000,
            ],

            [
                'category_id' => 5,
                'supplier_id' => 1,
                'product_code' => 'PRD010',
                'product_name' => 'Webcam Logitech C270',
                'unit' => 'pcs',
                'minimum_stock' => 7,
                'safety_stock' => 12,
                'lead_time' => 5,
                'avg_daily_sales' => 2,
                'selling_price' => 420000,
                'purchase_price' => 350000,
            ],

        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}