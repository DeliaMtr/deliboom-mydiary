<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Diary;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DiaryController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->search;

        $diary = Diary::with('kategori')
            ->when($keyword, function ($query) use ($keyword) {
                $query->where(function ($query) use ($keyword) {
                    $query->where('judul', 'like', "%{$keyword}%")
                        ->orWhere('deskripsi', 'like', "%{$keyword}%")
                        ->orWhereHas('kategori', function ($kategori) use ($keyword) {
                            $kategori->where('nama_kategori', 'like', "%{$keyword}%");
                        });
                });
            })
            ->orderBy('judul')
            ->get();

        return view('admin.data-diary', compact('diary', 'keyword'));
    }

    public function search(Request $request)
    {
        return redirect()->route('admin.data-diary', [
            'search' => $request->search
        ]);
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

    public function show(Diary $diary)
    {
        $diary->load('kategori');

        return view('admin.diary.show', compact('diary'));
    }

    public function edit(Diary $diary)
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('admin.diary.edit', compact('diary', 'kategori'));
    }

    public function update(Request $request, Diary $diary)
    {
        $data = $request->validate([
            'kategori_id' => 'required|exists:kategori,id',
            'judul' => 'required|string|max:150',
            'deskripsi' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($diary->foto) {
                Storage::disk('public')->delete($diary->foto);
            }

            $data['foto'] = $request->file('foto')->store('diary', 'public');
        } else {
            unset($data['foto']);
        }

        $diary->update($data);

        return redirect()->route('admin.data-diary')
            ->with('success', 'Data diary berhasil diperbarui.');
    }

    public function destroy(Diary $diary)
    {
        if ($diary->foto) {
            Storage::disk('public')->delete($diary->foto);
        }

        $judul = $diary->judul;
        $diary->delete();

        return redirect()->route('admin.data-diary')
            ->with('success', 'Diary "' . $judul . '" berhasil dihapus.');
    }
}
