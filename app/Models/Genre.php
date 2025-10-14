<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
     private $genres = [
        [
            'name' => 'Fiction',
            'description' => 'Stories created from imagination, not based on real events.'
        ],
        [
            'name' => 'Non-Fiction',
            'description' => 'Books based on facts, real people, or true events.'
        ],
        [
            'name' => 'Science Fiction',
            'description' => 'Stories exploring futuristic science, technology, or space.'
        ],
        [
            'name' => 'Romance',
            'description' => 'A genre that focuses on love and relationships.'
        ],
        [
            'name' => 'Thriller',
            'description' => 'A genre full of tension, suspense, and unexpected twists.'
        ]
    ];

    public function getGenres()
    {
        return $this->genres;
    }
}
