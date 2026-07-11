<?php

namespace Database\Seeders;

use App\Models\Preset\PresetCounter;
use Illuminate\Database\Seeder;

class PresetCounterSeeder extends Seeder
{
    public function run(): void
    {
        $counters = [
            [
                'counter_id' => 'AUTHOR',
                'counter_value' => 0,
                'counter_description' => 'COUNT NUMBER OF AUTHORS',
            ],
            [
                'counter_id' => 'BOOK',
                'counter_value' => 0,
                'counter_description' => 'COUNT NUMBER OF BOOKS',
            ],
        ];
        
        $data = [];

        foreach ($counters as $counter) {
            $data[] = $counter;
        }

        PresetCounter::insertOrIgnore($data);
    }
}
