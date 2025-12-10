<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $defaultUsers = [
            ['name' => 'admin','user_type_id' => 1,'password' => Hash::make('luongthucbacha') ,'email' => '','phone' => ''],
        ];

        foreach ($defaultUsers as $function) {
            User::updateOrCreate(
                ['name' => $function['name']], 
                [
                    'user_type_id' => $function['user_type_id'],
                    'password' => $function['password'],
                    'email' => $function['email'],
                    'phone' => $function['phone'],
                ] 
            );
        }

    }
}
