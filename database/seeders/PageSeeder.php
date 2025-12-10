<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pages;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $defaultFunctions = [
            ['template_name' => 'Trang chủ',      'slug' => 'pages.home.home'],
            ['template_name' => 'Tin tức',        'slug' => ''],
            ['template_name' => 'Sản phẩm',         'slug' => ''],
            ['template_name' => 'Nhà cung cấp', 'slug' => ''],
            ['template_name' => 'Giới thiệu',   'slug' => ''],
            ['template_name' => 'Dịch vụ thuê kho','slug' => ''],
        ];

        foreach ($defaultFunctions as $function) {
            Pages::updateOrCreate(
                ['template_name' => $function['template_name']],
                ['slug' => $function['slug']]
            );
        }
    }
}
