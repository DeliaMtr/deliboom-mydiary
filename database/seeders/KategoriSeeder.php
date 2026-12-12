<?php

namespace Database\Seeders;
use App\Models\Kategori;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategori = [
            'wisata Alam',
            'Kuliner',
            'Jelajah Kota',
            'Momen berharga',    
        ];

        foreach ($kategori as $name){
            Kategori::create([
                'title' => $name,
            ]);
        }  
    }
}
