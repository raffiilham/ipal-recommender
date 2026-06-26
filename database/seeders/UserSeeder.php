<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus dulu kalau sudah ada, agar tidak duplikat
        DB::table('users')->whereIn('email', ['admin@ipal.id', 'user@ipal.id'])->delete();

        User::create([
            'name'     => 'Administrator',
            'email'    => 'admin@ipal.id',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'User IPAL',
            'email'    => 'user@ipal.id',
            'password' => Hash::make('password'),
            'role'     => 'user',
        ]);

        $this->command->info('✓ User seeder selesai: admin@ipal.id & user@ipal.id dibuat.');
    }
}
