<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CurriculumSeeder::class,
        ]);

        User::updateOrCreate(
            ['email' => 'admin@ruangrumus.test'],
            [
                'name' => 'Admin Utama',
                'password' => Hash::make('adminrrmtk'),
                'role' => 'admin',
            ]
        );
    }
}
