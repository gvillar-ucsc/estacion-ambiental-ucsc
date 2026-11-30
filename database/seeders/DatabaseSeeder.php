<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'gvillar@it.ucsc.cl'],
            [
                'name'           => 'a',
                'password'       => Hash::make('1234'),
                'is_active'      => true,
                'receive_alerts' => true,
            ]
        );
    }
}