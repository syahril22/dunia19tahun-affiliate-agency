<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Support\ImageUpload;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $articles = Article::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('title', 'like', '%' . $request->q . '%')
                        ->orWhere('author', 'like', '%' . $request->q . '%');
                });
            })
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest('published_at')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.articles.index', [
            'articles' => $articles,
            'categories' => Article::CATEGORIES,
            'statuses' => Article::STATUSES,
        ]);
    }

    public function create()
    {
        return view('admin.articles.form', [
            'article' => new Article([
                'author' => session('admin_name'),
                'status' => 'Publish',
                'published_at' => now(),
            ]),
            'categories' => Article::CATEGORIES,
            'statuses' => Article::STATUSES,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $data['slug'] = Article::uniqueSlug($data['title']);

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = ImageUpload::store($request->file('thumbnail'), 'articles');
        }

        Article::create($data);

        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Article $article)
    {
        return view('admin.articles.form', [
            'article' => $article,
            'categories' => Article::CATEGORIES,
            'statuses' => Article::STATUSES,
        ]);
    }

    public function update(Request $request, Article $article)
    {
        $data = $this->validated($request, $article);

        if ($article->title !== $data['title']) {
            $data['slug'] = Article::uniqueSlug($data['title'], $article->id);
        }

        if ($request->hasFile('thumbnail')) {
            ImageUpload::delete($article->thumbnail);
            $data['thumbnail'] = ImageUpload::store($request->file('thumbnail'), 'articles');
        } elseif ($request->boolean('remove_image')) {
            ImageUpload::delete($article->thumbnail);
            $data['thumbnail'] = null;
        }

        $article->update($data);

        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Article $article)
    {
        ImageUpload::delete($article->thumbnail);
        $article->delete();

        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Artikel berhasil dihapus.');
    }

    private function validated(Request $request, ?Article $article = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'min:5', 'max:200', Rule::unique('articles', 'title')->ignore($article?->id)],
            'category' => ['required', Rule::in(Article::CATEGORIES)],
            'excerpt' => ['required', 'string', 'min:20', 'max:300'],
            'content' => ['required', 'string', 'min:50'],
            'author' => ['required', 'string', 'max:100'],
            'status' => ['required', Rule::in(Article::STATUSES)],
            'published_at' => ['nullable', 'date'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        unset($data['thumbnail']);

        if ($data['status'] === 'Publish' && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        return $data;
    }
}
