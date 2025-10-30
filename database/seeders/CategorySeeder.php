<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::create([
            'categories' => 'Technology',
            'slug' => 'technology',
        ]);

        Category::create([
            'categories' => 'Health',
            'slug' => 'health',
        ]);

        Category::create([
            'categories' => 'Lifestyle',
            'slug' => 'lifestyle',
        ]);
    }
}
