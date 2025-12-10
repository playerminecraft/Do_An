<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\functions;

class FunctionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $defaultFunctions = [
        ['name' => 'Quản lý người dùng',       'descriptions' => 'Xem, tạo, sửa, xóa tài khoản người dùng'],
        ['name' => 'Quản lý kho hàng',         'descriptions' => 'Thêm, sửa, xóa thông tin kho'],
        ['name' => 'Quản lý dịch vụ',          'descriptions' => 'Tạo và cập nhật dịch vụ cho thuê'],
        ['name' => 'Xem phản hồi khách hàng',  'descriptions' => 'Truy cập và xử lý feedback'],
        ['name' => 'Quản lý hợp đồng thuê',    'descriptions' => 'Theo dõi và cập nhật thông tin thuê kho'],
        ['name' => 'Quản lý thông tin công ty','descriptions' => 'Cập nhật thông tin doanh nghiệp'],
        ['name' => 'Phân quyền',               'descriptions' => 'Cập nhật quyền người dùng'],
    ];

    foreach ($defaultFunctions as $function) {
        Functions::updateOrCreate(
            ['name' => $function['name']],
            ['descriptions' => $function['descriptions']]
        );
    }
    }   
}
