<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Book;
use App\Models\Rating;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Joao Cuculo',
            'email' => 'jv.cuculo@gmail.com',
        ]);

        Book::factory()->create([
            'title' => 'Metamorfose',
            'author' => 'Franz Kafka',
            'publisher' => 'Principis',
            'published_date' => '27/09/2019',
            'page_count' => 96
        ]);

        Rating::factory()->create([
            'user_id' => 1,
            'book_id' => 1,
            'score' => 5,
            'comment' => 'Livro muito bom!',
        ]);
    }
}
