<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $defaultRoles = [
            ['user_type_id' => 1, 'functions_id' => 7],
        ];

        foreach ($defaultRoles as $role) {
            Role::updateOrCreate(
                ['user_type_id' => $role['user_type_id']],
                ['functions_id' => $role['functions_id']]
            );
        }
    }
}
