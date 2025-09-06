<?php

namespace Database\Seeders;

use App\Features\Watermarks\Models\Watermark;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WatermarkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Watermark::firstOrCreate(
            ['code' => 'watermark'],
            [
                'name' => 'Superseded',
                'value' => 'Superseded',
                'type' => 'text',
                'color' => '#ff0000',
                'opacity' => 1.0,
                'font_size' => 72,
                'rotate' => -45,
                'is_default' => true,
            ]
        );
    }
}
