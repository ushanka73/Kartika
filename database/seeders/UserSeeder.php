<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');
        $now = now();

        $users = [['username' => 'admin', 'role' => 'admin']];


        foreach (range(1, 27) as $n) {
            $users[] = ['username' => 'guru' . $n, 'role' => 'guru'];
        }

        foreach (range(1, 810) as $n) {
            $users[] = ['username' => 'siswa' . $n, 'role' => 'siswa'];
        }

        foreach ($users as $user) {
            DB::table('users')->insert([
                'username' => $user['username'],
                'password' => $password,
                'role' => $user['role'],
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
