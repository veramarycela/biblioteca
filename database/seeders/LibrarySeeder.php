<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;

class LibrarySeeder extends Seeder
{
    public function run(): void
    {
        $ficcion = Category::firstOrCreate(['name' => 'Ficción']);
        $programacion = Category::firstOrCreate(['name' => 'Programación']);
        $historia = Category::firstOrCreate(['name' => 'Historia']);

        Book::firstOrCreate(
            ['title' => 'Cien años de soledad'],
            [
                'author' => 'Gabriel García Márquez',
                'description' => 'Novela emblemática del realismo mágico.',
                'published_year' => 1967,
                'category_id' => $ficcion->id,
            ]
        );

        Book::firstOrCreate(
            ['title' => 'Clean Code'],
            [
                'author' => 'Robert C. Martin',
                'description' => 'Guía práctica para escribir código mantenible.',
                'published_year' => 2008,
                'category_id' => $programacion->id,
            ]
        );
    }
}