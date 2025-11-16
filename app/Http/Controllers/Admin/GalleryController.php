<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Photo;
use App\Models\Category;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index()
    {
        $photos = Photo::with('category')->latest()->paginate(10);
        return view('admin.gallery.index', compact('photos'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.gallery.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'image' => 'required|image|max:40960', // 40MB in KB (40 * 1024)
        ]);

        if (!is_dir(public_path('uploads'))) {
            @mkdir(public_path('uploads'), 0775, true);
        }
        $file = $request->file('image');
        $filename = $file->hashName();
        $file->move(public_path('uploads'), $filename);
        $imagePath = 'uploads/' . $filename;

        Photo::create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'category_id' => $data['category_id'] ?? null,
            'image_path' => $imagePath,
        ]);

        return redirect()->route('admin.gallery.index')->with('status', 'Foto berhasil ditambahkan');
    }

    public function edit(Photo $photo)
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.gallery.edit', compact('photo','categories'));
    }

    public function update(Request $request, Photo $photo)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'image' => 'nullable|image|max:4096',
        ]);

        if ($request->hasFile('image')) {
            if (!is_dir(public_path('uploads'))) {
                @mkdir(public_path('uploads'), 0775, true);
            }
            $file = $request->file('image');
            $filename = $file->hashName();
            $file->move(public_path('uploads'), $filename);
            $photo->image_path = 'uploads/' . $filename;
        }

        $photo->title = $data['title'];
        $photo->description = $data['description'] ?? null;
        $photo->category_id = $data['category_id'] ?? null;
        $photo->save();

        return redirect()
            ->route('admin.gallery.index')
            ->with('success', 'Foto berhasil diperbarui');
    }

    public function destroy(Photo $photo)
    {
        // Optional: hapus file fisik jika ingin
        // @unlink(public_path($photo->image_path));
        $photo->delete();

        return back()
            ->with('success', 'Foto berhasil dihapus');
    }
}
