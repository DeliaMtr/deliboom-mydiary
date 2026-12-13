<?php

namespace App\Http\Controllers;

use App\Models\Diary;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    // Fungsi toggle (mengubah kondisi)
    public function toggle(Diary $diary)
    {
        // Mengambil pengguna yang sedang login
        $user = auth()->user();

        // Memeriksa like
        $like = $user->likes()
            ->where('diary_id', $diary->id)
            ->first();

        if ($like) {
            $like->delete();
        } else {
            $user->likes()->create([
                'diary_id' => $diary->id,
            ]);
        }

        // Kembali ke halaman sebelumnya
        return back();
    }
}
