<?php

namespace App\Http\Controllers;

use App\Models\Diary;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function toggle(Diary $diary)
    {
        $user = auth()->user();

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

        return back();
    }
}
