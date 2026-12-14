<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Diary;
use App\Models\Kategori;
use Illuminate\Http\Request;

class DiaryController extends Controller
{
    public function index()
    {
        $diary = Diary::with('kategori')
            ->orderBy('judul')
            ->get();

        return view('admin.data-diary', compact('diary'));
    }

    public function create()
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();
        $diary = new Diary();

        return view('admin.diary.create', compact('kategori', 'diary'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kategori_id' => 'required|exists:kategori,id',
            'judul' => 'required|string|max:150',
            'deskripsi' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'foto' => 'required|image|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        $data['foto'] = $request->file('foto')->store('diary', 'public');

        Diary::create($data);

        return redirect()->route('admin.data-diary')
            ->with('success', 'Diary berhasil ditambahkan.');
    }
}
