<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DefaultSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call([
            FunctionSeeder::class,
            UserTypeSeeder::class,
            UserSeeder::class,
            RoleSeeder::class, 
            PageSeeder::class,
            SectionsSeeder::class,
            PageSectionsSeeder::class,
            ArticlesSeeder::class,
            // CompanyInfoSeeder::class, ...
        ]);
    }
}
