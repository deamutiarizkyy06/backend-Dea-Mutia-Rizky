<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; // <-- Tambahkan baris ini

class PublisherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void {
        DB::table('publishers')->insert([
            ['name' => 'Gramedia', 'address' => 'Jakarta', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Mizan', 'address' => 'Bandung', 'created_at' => now(), 'updated_at' => now()],
        ]); // <-- Lengkapi penutup array dan insert di sini
    }
}