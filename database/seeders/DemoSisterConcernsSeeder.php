<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SisterConcern;

class DemoSisterConcernsSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name'=>'New Journey Bangladesh Ltd','slug'=>'new-journey-bd','short_description'=>'Logistics and trade solutions.'],
            ['name'=>'SM Medical College & Hospital','slug'=>'sm-medical','short_description'=>'Healthcare and medical education.'],
            ['name'=>'SL Health & Education Society','slug'=>'sl-health','short_description'=>'Education & community health.'],
            ['name'=>'RM Apon Housing','slug'=>'rm-apon','short_description'=>'Affordable housing projects.'],
            ['name'=>'SB 3Star Hotel','slug'=>'sb-3star','short_description'=>'Hospitality services.'],
            ['name'=>'SB Resort & Housing','slug'=>'sb-resort','short_description'=>'Resort & residential development.'],
            ['name'=>'SB Developers','slug'=>'sb-developers','short_description'=>'Real estate development.'],
            ['name'=>'SB Constructions','slug'=>'sb-constructions','short_description'=>'Construction and infrastructure.'],
            ['name'=>'SB Cosmetics','slug'=>'sb-cosmetics','short_description'=>'Home & beauty products.'],
            ['name'=>'SB Pharmaceuticals','slug'=>'sb-pharma','short_description'=>'Pharmaceutical manufacturing.'],
        ];

        SisterConcern::truncate();

        foreach ($items as $it) {
            SisterConcern::create($it);
        }
    }
}

