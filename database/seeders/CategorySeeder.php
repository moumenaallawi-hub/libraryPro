<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name_ar' => 'برمجة', 'name_en' => 'Programming'],
            ['name_ar' => 'روايات', 'name_en' => 'Novels'],
            ['name_ar' => 'تاريخ', 'name_en' => 'History'],
            ['name_ar' => 'علوم', 'name_en' => 'Science'],
            ['name_ar' => 'تنمية ذاتية', 'name_en' => 'Self-Development'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['name_en' => $category['name_en']],
                $category
            );
        }
    }
}