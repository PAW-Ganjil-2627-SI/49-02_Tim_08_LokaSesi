<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admins = [
            ['name' => 'Admin',  'email' => 'admin@gmail.com'],
        ];

        foreach ($admins as $admin) {
            $user = User::firstOrNew(['email' => $admin['email']]);
            $user->name = $admin['name'];
            $user->password = Hash::make('12345678');
            $user->role = 'admin';
            $user->save();
        }
    }
}