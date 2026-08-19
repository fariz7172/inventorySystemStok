<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Roles
        $adminRole = \App\Models\Role::firstOrCreate(['name' => 'Admin']);
        $gudangRole = \App\Models\Role::firstOrCreate(['name' => 'Gudang']);
        $kasirRole = \App\Models\Role::firstOrCreate(['name' => 'Kasir']);

        // Create Users
        \App\Models\User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin Utama',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'role_id' => $adminRole->id,
            ]
        );

        \App\Models\User::firstOrCreate(
            ['email' => 'gudang@gmail.com'],
            [
                'name' => 'Staf Gudang',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'role_id' => $gudangRole->id,
            ]
        );

        \App\Models\User::firstOrCreate(
            ['email' => 'kasir@gmail.com'],
            [
                'name' => 'Kasir Pusat',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'role_id' => $kasirRole->id,
            ]
        );
    }
}
