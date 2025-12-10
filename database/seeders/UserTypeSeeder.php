<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\UserType;

class UserTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $defaultUserType = [
            ['name' => 'admin', 'descriptions' => 'Quản trị viên hệ thống'],
            ['name' => 'staff', 'descriptions' => 'Nhân viên quản lý dữ liệu'],
            ['name' => 'customer', 'descriptions' => 'Khách hàng'],
        ];

        foreach ($defaultUserType as $type) {
            UserType::updateOrCreate(
                ['name' => $type['name']],
                ['descriptions' => $type['descriptions']]
            );
        }
    }
}
