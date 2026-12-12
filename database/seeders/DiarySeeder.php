<?php
 
namespace Database\Seeders;
 
use App\Models\Diary;
use App\Models\Kategori;
use Illuminate\Database\Seeder;
 
class DiarySeeder extends Seeder
{
    public function run(): void
    {
        // 1) Data manual diary perjalanan
        $alam = Kategori::where('nama_kategori', 'Wisata Alam')->first();
        $pantai = Kategori::where('nama_kategori', 'Wisata Pantai')->first();
        $kota = Kategori::where('nama_kategori', 'Jelajah Kota')->first();

        Diary::create([
            'kategori_id' => $pantai->id,
            'judul'       => 'Liburan ke Pantai',
            'deskripsi'   => 'Menikmati keindahan pantai bersama keluarga.',
            'tanggal'     => '2026-01-10',
            'foto'        => 'diary/1.jpg',
        ]);

        Diary::create([
            'kategori_id' => $alam->id,
            'judul'       => 'Menjelajahi Curug',
            'deskripsi'   => 'Pengalaman menyenangkan menjelajahi keindahan alam.',
            'tanggal'     => '2026-02-15',
            'foto'        => 'diary/2.jpg',
        ]);

        Diary::create([
            'kategori_id' => $kota->id,
            'judul'       => 'Jalan-Jalan ke Kota',
            'deskripsi'   => 'Mengabadikan momen saat menjelajahi suasana kota.',
            'tanggal'     => '2026-03-20',
            'foto'        => 'diary/3.jpg',
        ]);
        
        // 2) Data dummy: 12 buku acak dibuat oleh BukuFactory
        Buku::factory()->count(12)->create();
    }
}
