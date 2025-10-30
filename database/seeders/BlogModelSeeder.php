<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\BlogModel;
use App\Models\User;
use App\Models\Category;

class BlogModelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        BlogModel::factory(50)->recycle(
            User::all(),
            Category::all()
        )->create();
    }
}
