<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Books;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $book = new Books();
        $book->title = 'Don Quijote de la Mancha';
        $book->description = 'Aventuras de un caballero loco';
        $book->ISBN = '9788424115531'; 
        $book->total_copies = 5;
        $book->available_copies = 5;
        $book->is_available = true;
        $book->save();

        $book = new Books();
        $book->title = 'Cien años de soledad';
        $book->description = 'Historia de la familia Buendía';
        $book->ISBN = '9780307350435'; 
        $book->total_copies = 3;
        $book->available_copies = 3;
        $book->is_available = true;
        $book->save();

        $book = new Books();
        $book->title = 'Orgullo y Prejuicio';
        $book->description = 'Novela de costumbres y amor';
        $book->ISBN = '9788467040418'; 
        $book->total_copies = 4;
        $book->available_copies = 4;
        $book->is_available = true;
        $book->save();

        $book = new Books();
        $book->title = 'Crimen y Castigo';
        $book->description = 'Dilemas morales y justicia';
        $book->ISBN = '9788420651330'; 
        $book->total_copies = 2;
        $book->available_copies = 2;
        $book->is_available = true;
        $book->save();

        $book = new Books();
        $book->title = 'El Principito';
        $book->description = 'Relato corto sobre la vida';
        $book->ISBN = '9780156013987'; 
        $book->total_copies = 10;
        $book->available_copies = 10;
        $book->is_available = true;
        $book->save();

        $book = new Books();
        $book->title = '1984';
        $book->description = 'Distopía política y vigilancia';
        $book->ISBN = '9788466332514'; 
        $book->total_copies = 6;
        $book->available_copies = 6;
        $book->is_available = true;
        $book->save();

        $book = new Books();
        $book->title = 'La Odisea';
        $book->description = 'Viaje épico de Ulises';
        $book->ISBN = '9788424924515'; 
        $book->total_copies = 3;
        $book->available_copies = 3;
        $book->is_available = true;
        $book->save();

        $book = new Books();
        $book->title = 'El Gran Gatsby';
        $book->description = 'El sueño americano en los años 20';
        $book->ISBN = '9788467036411'; 
        $book->total_copies = 4;
        $book->available_copies = 4;
        $book->is_available = true;
        $book->save();

        $book = new Books();
        $book->title = 'Rayuela';
        $book->description = 'Novela experimental de Cortázar';
        $book->ISBN = '9788420431321'; 
        $book->total_copies = 2;
        $book->available_copies = 2;
        $book->is_available = true;
        $book->save();

        $book = new Books();
        $book->title = 'Hamlet';
        $book->description = 'Tragedia de venganza y duda';
        $book->ISBN = '9788437600123'; 
        $book->total_copies = 5;
        $book->available_copies = 5;
        $book->is_available = true;
        $book->save();
    }
}
