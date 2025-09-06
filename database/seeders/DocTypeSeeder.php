<?php

namespace Database\Seeders;

use App\Features\DocTypes\Models\DocType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DocTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $docTypes = [
            'AMM',
            'IPC',
            'CMM',
            'EO',
            'FIM',
            'HSB',
            'ICA',
            'IS',
            'SRM',
            'SWSB',
            'WDM',
            'TEMPLATE',
            'TR',
            'EWIS',
            'SL',
            'TB',
            'test',
            'SPM',
            'OMM',
            'IPC-CRM',
            'MPD',
            'SOP',
            'ACT/PCT',
            'GRAPHICS',
            'SYS CODE',
            'DMRL',
            'CIR',
        ];

        foreach ($docTypes as $docType) {
            DocType::firstOrCreate(['title' => $docType]);
        }
    }
}
