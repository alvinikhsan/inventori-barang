<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ManagerSeeder extends Seeder
{
    public function run()
    {
        User::updateOrCreate(
            ['email' => 'manager@jaylatech.id'],
            [
                'name' => 'Manager',
                'username' => 'manager',
                'password' => Hash::make('rahasia123'),
                'role' => 'manager',
            ]
        );
    }
}
