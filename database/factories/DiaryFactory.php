<?php
 
namespace Database\Factories;
 
use App\Models\Kategori;
use Illuminate\Database\Eloquent\Factories\Factory;
 
class DiaryFactory extends Factory
{
    /**
     * "Cetakan" satu data diary palsu.
     */
    public function definition(): array
    {
         return [
            'kategori_id' => Kategori::inRandomOrder()->value('id'),
            'judul'       => fake()->randomElement([
                'Liburan ke Pantai',
                'Menjelajahi Curug',
                'Petualangan di Gunung',
                'Jalan-Jalan ke Kota',
                'Kenangan Akhir Pekan'
            ]),
            'deskripsi'   => fake()->sentence(),
            'tanggal'     => fake()->date(),
            'foto'        => 'diary/' . fake()->numberBetween(1, 6) . '.jpg',
        ];
    }
}
