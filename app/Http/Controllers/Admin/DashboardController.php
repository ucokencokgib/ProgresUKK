<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Photo;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPhotos = Photo::count();
        $totalCategories = Category::count();
        $recentPhotos = Photo::with('category')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('totalPhotos', 'totalCategories', 'recentPhotos'));
    }
}
