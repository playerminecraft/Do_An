<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Sections;

class SectionsSeeder extends Seeder
{
    public function run(): void
    {
        $sections=[
            ['name'=>'Giới thiệu công ty','page_id'=>1],
            ['name'=>'Sản phẩm nổi bật','page_id'=>1],
            ['name'=>'Dịch vụ kho bãi','page_id'=>1],
            ['name'=>'Tại sao chọn chúng tôi','page_id'=>1],
            ['name'=>'Đối tác','page_id'=>1],
            ['name'=>'Tin tức nổi bật','page_id'=>1],
            ['name'=>'Liên hệ','page_id'=>1],
        ];
        foreach($sections as $s){
            Sections::updateOrCreate(['name'=>$s['name']],['page_id'=>$s['page_id']]);
        }
    }
}
