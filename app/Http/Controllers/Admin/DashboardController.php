<?php
 
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\Diary;
use App\Models\Kategori;
 
class DashboardController extends Controller
{
    public function index()
    {
        $totalDiary     = Diary::count();
        $totalKategori = Kategori::count();
        $totalFoto = Diary::whereNotNull('foto')->where('foto', '!=', '')->count();
        $diaryTerbaru = Diary::latest()->first();

        return view('admin.dashboard', compact(
            'totalDiary', 'totalKategori', 'totalFoto', 'diaryTerbaru'
        ));
    }
}
