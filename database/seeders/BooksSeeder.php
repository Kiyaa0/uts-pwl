<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BooksSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    
    public function run(): void
    {
        $categories = [
            'Fiksi',
            'Non-Fiksi',
            'Sains',
            'Teknologi',
            'Sejarah',
            'Biografi',
            'Fantasi',
            'Misteri',
            'Romantis',
            'Petualangan',
        ];

        foreach ($categories as $cat){
            \App\Models\Books::factory()->create([
                'judul' => $cat . ' Book',
                'penulis' => 'Author of ' . $cat,
                'harga' => 50000,
                'stock' => 10,
            ]);
        }
    }
}
