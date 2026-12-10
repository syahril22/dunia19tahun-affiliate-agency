<?php

namespace App\Http\Controllers;

use App\Models\AffiliateAccount;
use App\Models\ContentPerformance;
use Illuminate\Support\Facades\DB;

class ContentPerformanceController extends Controller
{
    public function index()
    {
        $totals = ContentPerformance::query()
            ->selectRaw('COUNT(*) as total_contents')
            ->selectRaw('COALESCE(SUM(views), 0) as total_views')
            ->selectRaw('COALESCE(SUM(clicks), 0) as total_clicks')
            ->selectRaw('COALESCE(SUM(orders), 0) as total_orders')
            ->selectRaw('COALESCE(SUM(revenue), 0) as total_revenue')
            ->selectRaw('COALESCE(SUM(commission), 0) as total_commission')
            ->selectRaw('COALESCE(SUM(production_cost), 0) as total_cost')
            ->first();

        $totals->profit = (float) $totals->total_commission
            - (float) $totals->total_cost;

        $totals->ctr = $totals->total_views > 0
            ? ($totals->total_clicks / $totals->total_views) * 100
            : 0;

        $totals->conversion_rate = $totals->total_clicks > 0
            ? ($totals->total_orders / $totals->total_clicks) * 100
            : 0;

        $totals->commission_per_100_contents =
            $totals->total_contents > 0
                ? ($totals->total_commission / $totals->total_contents) * 100
                : 0;

        $accounts = AffiliateAccount::query()
            ->withCount('contentPerformances')
            ->withSum('contentPerformances', 'views')
            ->withSum('contentPerformances', 'clicks')
            ->withSum('contentPerformances', 'orders')
            ->withSum('contentPerformances', 'commission')
            ->withSum('contentPerformances', 'production_cost')
            ->orderBy('account_name')
            ->get();

        $products = ContentPerformance::query()
            ->select('product_name')
            ->selectRaw('COUNT(*) as total_contents')
            ->selectRaw('COALESCE(SUM(views), 0) as total_views')
            ->selectRaw('COALESCE(SUM(clicks), 0) as total_clicks')
            ->selectRaw('COALESCE(SUM(orders), 0) as total_orders')
            ->selectRaw('COALESCE(SUM(commission), 0) as total_commission')
            ->groupBy('product_name')
            ->orderByDesc('total_commission')
            ->limit(10)
            ->get();

        $contents = ContentPerformance::with('affiliateAccount')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(15);

        return view('pages.content-performances.index', compact(
            'totals',
            'accounts',
            'products',
            'contents'
        ));
    }
}
