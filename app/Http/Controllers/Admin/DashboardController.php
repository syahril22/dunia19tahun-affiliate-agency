<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AffiliateAccount;
use App\Models\Article;
use App\Models\Employee;
use App\Models\Gallery;
use App\Models\Service;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'articles' => Article::count(),
            'articles_published' => Article::where('status', 'Publish')->count(),
            'articles_draft' => Article::where('status', 'Draft')->count(),
            'services' => Service::count(),
            'services_active' => Service::where('is_active', true)->count(),
            'galleries' => Gallery::count(),
            'accounts' => AffiliateAccount::count(),
            'accounts_active' => AffiliateAccount::where('status', 'Aktif')->count(),
            'employees' => Employee::count(),
            'monthly_target' => (int) AffiliateAccount::sum('monthly_target'),
        ];

        $articlesByCategory = Article::query()
            ->selectRaw('category, COUNT(*) as total')
            ->groupBy('category')
            ->orderByDesc('total')
            ->pluck('total', 'category');

        $latestArticles = Article::latest()->take(5)->get();
        $latestGalleries = Gallery::latest()->take(6)->get();

        return view('admin.dashboard', compact(
            'stats',
            'articlesByCategory',
            'latestArticles',
            'latestGalleries'
        ));
    }
}
