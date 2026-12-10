<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $categories = Gallery::distinct()->orderBy('category')->pluck('category');

        $galleries = Gallery::query()
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
            ->latest('taken_at')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('pages.galleries.index', compact('galleries', 'categories'));
    }
}
