<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Publisher;
use App\Models\Book;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // create categories and publishers
        Category::factory(5)->create();
        Publisher::factory(5)->create();

        // create 12 books
        \App\Models\Book::factory(12)->make()->each(function($book){
            $book->category_id = Category::inRandomOrder()->first()->id;
            $book->publisher_id = Publisher::inRandomOrder()->first()->id;
            $book->save();
        });
    }
}
