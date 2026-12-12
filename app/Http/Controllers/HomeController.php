<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Diary;

class HomeController extends Controller
{
    public function beranda()
    {
        return view('user.beranda');
    }

    public function explore()
    {
        $diaries = Diary::withCount('likes')->with(['likes' => function ($query) {$query->where('user_id', auth()->id());}])->get();
        return view('user.explore', compact('diaries'));
    }
}
