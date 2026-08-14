<?php

namespace Database\Seeders;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@birthdaydeco.test'],
            [
                'name' => 'Admin RUANGRIA',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        $member = User::updateOrCreate(
            ['email' => 'member@birthdaydeco.test'],
            [
                'name' => 'Anggota Contoh',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]
        );

        Profile::updateOrCreate(
            ['user_id' => $member->id],
            [
                'phone' => '081234567890',
                'address' => 'Jl. Contoh No. 1, Jakarta',
                'identity_number' => '3171234567890001',
                'birth_date' => '1998-05-10',
                'gender' => 'L',
            ]
        );
    }
}
