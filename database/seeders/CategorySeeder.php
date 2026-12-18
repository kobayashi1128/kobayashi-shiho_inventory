<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            '文房具',
            'OA用品',
            '日用品',
            '食品',
            '清掃用品',
        ];

        foreach ($categories as $name) {
            Category::create(['name' => $name]);
        }
    }
}