<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Genre; 

class GenreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Genre::create([
            'name' => 'Fiction',
            'description' => 'Stories created from imagination, not based on real events.'
        ]);
        Genre::create([
            'name' => 'Non-Fiction',
            'description' => 'Books based on facts, real people, or true events.'
        ]);
        Genre::create([
            'name' => 'Science Fiction',
            'description' => 'Stories exploring futuristic science, technology, or space.'
        ]);
        Genre::create([
            'name' => 'Romance',
            'description' => 'A genre that focuses on love and relationships.'
        ]);
        Genre::create([
            'name' => 'Thriller',
            'description' => 'A genre full of tension, suspense, and unexpected twists.'
        ]);
    }
}
