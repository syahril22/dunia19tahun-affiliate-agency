<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $categories = Article::published()->distinct()->orderBy('category')->pluck('category');

        $articles = Article::published()
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
            ->when($request->filled('q'), fn ($q) => $q->where('title', 'like', '%' . $request->q . '%'))
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        return view('pages.articles.index', compact('articles', 'categories'));
    }

    public function show(Article $article)
    {
        abort_unless(
            $article->status === 'Publish' && (! $article->published_at || $article->published_at->lte(now())),
            404
        );

        $related = Article::published()
            ->whereKeyNot($article->id)
            ->orderByRaw('CASE WHEN category = ? THEN 0 ELSE 1 END', [$article->category])
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('pages.articles.show', compact('article', 'related'));
    }
}
