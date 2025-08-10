<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $books = [
            [
                'nama' => 'Ayuwoke',
                'penulis' => 'AyuWoke',
                'penerbit' => 'ayuWoke',
            ],
            [
                'nama' => 'TRapist Skot',
                'penulis' => 'Mike Dean',
                'penerbit' => 'Kompas',
            ],
            [
                'nama' => 'Kulukulukulu',
                'penulis' => 'Kulukulukulu',
                'penerbit' => 'Kulukulukulu',
            ],
        ];

        foreach($books as $book){
            Book::create($book);
        }
    }
}
