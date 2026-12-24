<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
           ['name' => 'علم نفس', 'name_en' => 'Psychology'],
            ['name' => 'خيال علمي / سياسي', 'name_en' => 'Sci-Fi & Politics'],
            ['name' => 'واقعية سحرية', 'name_en' => 'Magical Realism'],
            ['name' => 'تاريخ وفلسفة', 'name_en' => 'History & Philosophy'],
            ['name' => 'دراما وإنسانيات', 'name_en' => 'Drama & Human Books'],  
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(['name' => $category['name']], $category);
        }
    }
}