<?php

namespace Database\Seeders;

use App\Models\Admin\Author;
use App\Models\Preset\PresetCounter;
use Illuminate\Database\Seeder;

class AuthorSeeder extends Seeder
{
    public function run(): void
    {
        $authors = [
            [
                'author_id' => PresetCounter::generateCustomId('AUTHOR'),
                'name' => 'AGBOORO OLUSOLA',
                'email' => 'librarian@example.com',
                'password' => 'password',
            ],
        ];

        foreach ($authors as $author) {
            Author::firstOrCreate($author);
        }
    }
}
