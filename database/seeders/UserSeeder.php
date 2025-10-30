<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'admin backup',
            'email' => 'yosuaebenezerr@gmail.com',
            'username' => 'admin_backup',
            'password' => Hash::make('admin123')
        ]);

        User::factory(10)->create();
    }
}
