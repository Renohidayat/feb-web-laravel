<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DocumentCategory;
use Illuminate\Support\Str;

class DocumentCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Manajemen',
                'code' => 'MNJ',
                'description' => 'Program Studi Manajemen',
                'color' => '#3B82F6', // Blue
                'icon' => 'fa-briefcase',
                'order' => 1,
            ],
            [
                'name' => 'Akuntansi',
                'code' => 'AKT',
                'description' => 'Program Studi Akuntansi',
                'color' => '#10B981', // Green
                'icon' => 'fa-calculator',
                'order' => 2,
            ],
            [
                'name' => 'Magister Manajemen',
                'code' => 'MM',
                'description' => 'Program Magister Manajemen',
                'color' => '#8B5CF6', // Purple
                'icon' => 'fa-graduation-cap',
                'order' => 3,
            ],
        ];

        foreach ($categories as $category) {
            DocumentCategory::create([
                'name' => $category['name'],
                'slug' => Str::slug($category['name']),
                'code' => $category['code'],
                'description' => $category['description'],
                'color' => $category['color'],
                'icon' => $category['icon'],
                'order' => $category['order'],
                'is_active' => true,
            ]);
        }
    }
}