<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => config('waroeng.admin.email')],
            [
                'name' => config('waroeng.admin.name'),
                'password' => Hash::make((string) config('waroeng.admin.password')),
                'is_admin' => true,
            ]
        );
    }
}
