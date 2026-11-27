<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'id_category' => 1,
                'category_name' => 'Makanan US',
                'description' => 'Berisikan list makanan sedap khas Amerika',
            ],
            [
                'id_category' => 2,
                'category_name' => 'Makanan Asia',
                'description' => 'Berisikan list makanan sedap khas Asia',
            ],
            [
                'id_category' => 3,
                'category_name' => 'Makanan Ringan',
                'description' => 'Berisikan list makanan ringan',
            ],
        ];

        foreach ($categories as $category) {
            DB::table('category_product')->updateOrInsert(
                ['id_category' => $category['id_category']],
                [
                    'category_name' => $category['category_name'],
                    'description' => $category['description'],
                    'created_at' => now(),
                ]
            );
        }
    }
}
