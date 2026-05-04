<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $books = [
            ['name' => 'Matematika Kelas X', 'stock' => 10],
            ['name' => 'Matematika Kelas XI', 'stock' => 8],
            ['name' => 'Matematika Kelas XII', 'stock' => 6],
            ['name' => 'Bahasa Indonesia Kelas X', 'stock' => 12],
            ['name' => 'Bahasa Indonesia Kelas XI', 'stock' => 10],
            ['name' => 'Bahasa Indonesia Kelas XII', 'stock' => 8],
            ['name' => 'Bahasa Inggris Kelas X', 'stock' => 10],
            ['name' => 'Bahasa Inggris Kelas XI', 'stock' => 8],
            ['name' => 'Bahasa Inggris Kelas XII', 'stock' => 6],
            ['name' => 'Fisika Kelas X', 'stock' => 8],
            ['name' => 'Fisika Kelas XI', 'stock' => 6],
            ['name' => 'Fisika Kelas XII', 'stock' => 5],
            ['name' => 'Kimia Kelas X', 'stock' => 8],
            ['name' => 'Kimia Kelas XI', 'stock' => 6],
            ['name' => 'Kimia Kelas XII', 'stock' => 5],
            ['name' => 'Biologi Kelas X', 'stock' => 8],
            ['name' => 'Biologi Kelas XI', 'stock' => 6],
            ['name' => 'Biologi Kelas XII', 'stock' => 5],
            ['name' => 'Sejarah Kelas X', 'stock' => 10],
            ['name' => 'Sejarah Kelas XI', 'stock' => 8],
            ['name' => 'Sejarah Kelas XII', 'stock' => 6],
            ['name' => 'Geografi Kelas X', 'stock' => 8],
            ['name' => 'Geografi Kelas XI', 'stock' => 6],
            ['name' => 'Geografi Kelas XII', 'stock' => 5],
            ['name' => 'Ekonomi Kelas X', 'stock' => 8],
            ['name' => 'Ekonomi Kelas XI', 'stock' => 6],
            ['name' => 'Ekonomi Kelas XII', 'stock' => 5],
            ['name' => 'Sosiologi Kelas X', 'stock' => 8],
            ['name' => 'Sosiologi Kelas XI', 'stock' => 6],
            ['name' => 'Sosiologi Kelas XII', 'stock' => 5],
        ];

        foreach ($books as $book) {
            Item::create($book);
        }
    }
}
