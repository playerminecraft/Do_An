<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PageSection;

class PageSectionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $defaultFunctions = [

        ];

        foreach ($defaultFunctions as $function) {
            PageSection::updateOrCreate(
                ['section_id' => $function['section_id']],
            );
        }
    }
}
