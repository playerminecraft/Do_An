<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ArticleCategory;
class ArticlesSeeder extends Seeder
{
    public function run(): void
    {
           $defaultUserType = [
                ['name' => 'Dịch vụ thuê kho'],
                ['name' => 'Giới thiệu công ty'],
            ];

        foreach ($defaultUserType as $type) {
            ArticleCategory::updateOrCreate(
                ['name' => $type['name']],
            );
        }
    }
}
