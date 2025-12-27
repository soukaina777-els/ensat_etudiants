<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@ensat.ma'],
            [
                'name' => 'Admin ENSAT',
                'password' => Hash::make('admin12345'),
                'role' => 'ADMIN',
            ]
        );
    }
}
