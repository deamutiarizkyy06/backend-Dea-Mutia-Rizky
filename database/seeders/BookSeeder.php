<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void {
        DB::table('books')->insert([
            ['title' => 'Bumi', 'author_id' => 1, 'publisher_id' => 1, 'category' => 'Novel', 'isbn' => '978-602-03-3211-7', 'published_year' => 2014],
            ['title' => 'Laskar Pelangi', 'author_id' => 2, 'publisher_id' => 2, 'category' => 'Novel', 'isbn' => '978-979-3062-79-2', 'published_year' => 2005],
        ]);   
    }
}