<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            [
                'name' => '〇〇商事株式会社',
                'phone' => '03-1234-5678',
                'email' => 'info@marumaru-shoji.example.com',
                'address' => '東京都千代田区丸の内1-1-1',
            ],
            [
                'name' => '△△文具株式会社',
                'phone' => '06-2345-6789',
                'email' => 'order@sankaku-bungu.example.com',
                'address' => '大阪府大阪市中央区本町2-2-2',
            ],
            [
                'name' => '□□サプライ株式会社',
                'phone' => '022-345-6789',
                'email' => 'support@shikaku-supply.example.com',
                'address' => '宮城県仙台市青葉区中央3-3-3',
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }
    }
}