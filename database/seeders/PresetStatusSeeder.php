<?php

namespace Database\Seeders;

use App\Models\Preset\PresetStatus;
use Illuminate\Database\Seeder;

class PresetStatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            'ACTIVE',
            'INACTIVE',
            'SUSPENDED',
            'PUBLISHED',
            'UNPUBLISHED',
            'AVAILABLE',
            'UNAVAILABLE',
        ];

        $data = [];

        foreach ($statuses as $status) {
            $data[] = [
                'status_name' => $status,
            ];
        }

        PresetStatus::insertOrIgnore($data);
    }
}
