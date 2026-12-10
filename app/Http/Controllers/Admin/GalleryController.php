<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Support\ImageUpload;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $galleries = Gallery::query()
            ->when($request->filled('q'), fn ($q) => $q->where('title', 'like', '%' . $request->q . '%'))
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
            ->latest('taken_at')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('admin.galleries.index', [
            'galleries' => $galleries,
            'categories' => Gallery::CATEGORIES,
        ]);
    }

    public function create()
    {
        return view('admin.galleries.form', [
            'gallery' => new Gallery(['taken_at' => now()]),
            'categories' => Gallery::CATEGORIES,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, true);
        $data['image'] = ImageUpload::store($request->file('image'), 'galleries');

        Gallery::create($data);

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function edit(Gallery $gallery)
    {
        return view('admin.galleries.form', [
            'gallery' => $gallery,
            'categories' => Gallery::CATEGORIES,
        ]);
    }

    public function update(Request $request, Gallery $gallery)
    {
        $data = $this->validated($request, false);

        if ($request->hasFile('image')) {
            ImageUpload::delete($gallery->image);
            $data['image'] = ImageUpload::store($request->file('image'), 'galleries');
        }

        $gallery->update($data);

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Foto galeri berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery)
    {
        ImageUpload::delete($gallery->image);
        $gallery->delete();

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Foto galeri berhasil dihapus.');
    }

    private function validated(Request $request, bool $imageRequired): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'min:3', 'max:150'],
            'category' => ['required', Rule::in(Gallery::CATEGORIES)],
            'description' => ['nullable', 'string', 'max:1000'],
            'taken_at' => ['nullable', 'date', 'before_or_equal:today'],
            'image' => [$imageRequired ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        unset($data['image']);

        return $data;
    }
}
