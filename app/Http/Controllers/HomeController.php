<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Diary;
use App\Models\Kategori;
use App\Models\Like;

class HomeController extends Controller
{
    // Fungsi beranda
    public function beranda()
    {
        $totalDiary = Diary::count();
        $totalKategori = Kategori::count();
        $momenTersimpan = Like::where('user_id', auth()->id())->count();
        return view('user.beranda', compact('totalDiary', 'totalKategori', 'momenTersimpan'));
    }

    // Membuat method beranda
    public function explore()
    // Mengirim data ke view
    {
        $diaries = Diary::withCount('likes')->with(['likes' => function ($query) {$query->where('user_id', auth()->id());}])->get();
        return view('user.explore', compact('diaries'));
    }
}
