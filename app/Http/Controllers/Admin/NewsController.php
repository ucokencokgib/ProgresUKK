<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::orderByDesc('tanggal_publikasi')->orderByDesc('id')->paginate(10);
        return view('admin.news.index', compact('news'));
    }

    public function create()
    {
        return view('admin.news.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'tanggal_publikasi' => 'required|date',
            'isi_berita' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:40960', // 40MB
        ]);

        if ($request->hasFile('gambar')) {
            if (!is_dir(public_path('berita'))) {
                @mkdir(public_path('berita'), 0775, true);
            }
            $file = $request->file('gambar');
            $filename = $file->hashName();
            $file->move(public_path('berita'), $filename);
            $data['gambar'] = $filename;
        }

        News::create($data);

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil ditambahkan');
    }

    public function edit(News $news)
    {
        return view('admin.news.edit', compact('news'));
    }

    public function update(Request $request, News $news)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'tanggal_publikasi' => 'required|date',
            'isi_berita' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:40960',
        ]);

        if ($request->hasFile('gambar')) {
            if (!is_dir(public_path('berita'))) {
                @mkdir(public_path('berita'), 0775, true);
            }
            $file = $request->file('gambar');
            $filename = $file->hashName();
            $file->move(public_path('berita'), $filename);

            if ($news->gambar && file_exists(public_path('berita/' . $news->gambar))) {
                @unlink(public_path('berita/' . $news->gambar));
            }

            $data['gambar'] = $filename;
        }

        $news->update($data);

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil diperbarui');
    }

    public function destroy(News $news)
    {
        if ($news->gambar && file_exists(public_path('berita/' . $news->gambar))) {
            @unlink(public_path('berita/' . $news->gambar));
        }

        $news->delete();

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil dihapus');
    }
}
