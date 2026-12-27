<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Supplier;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            [
                'supplier_name' => 'PT Maju Jaya',
                'phone' => '081234567890',
                'email' => 'majujaya@email.com',
                'address' => 'Jakarta',
            ],
            [
                'supplier_name' => 'CV Sumber Makmur',
                'phone' => '081234567891',
                'email' => 'sumber@email.com',
                'address' => 'Bandung',
            ],
            [
                'supplier_name' => 'PT Nusantara Teknologi',
                'phone' => '081234567892',
                'email' => 'nusantara@email.com',
                'address' => 'Surabaya',
            ],
            [
                'supplier_name' => 'CV Berkah Abadi',
                'phone' => '081234567893',
                'email' => 'berkah@email.com',
                'address' => 'Yogyakarta',
            ],
            [
                'supplier_name' => 'PT Sentosa Indonesia',
                'phone' => '081234567894',
                'email' => 'sentosa@email.com',
                'address' => 'Semarang',
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }
    }
}