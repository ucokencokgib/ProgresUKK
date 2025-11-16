<?php

namespace App\Http\Controllers;

use App\Models\News;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::orderByDesc('tanggal_publikasi')->orderByDesc('id')->paginate(9);
        return view('informasi', compact('news'));
    }
}
