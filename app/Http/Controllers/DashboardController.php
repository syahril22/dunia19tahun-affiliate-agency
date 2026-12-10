<?php

namespace App\Http\Controllers;

use App\Models\AffiliateAccount;

class DashboardController extends Controller
{
    public function index()
    {
        $accounts = AffiliateAccount::query();

        $totalAccounts = (clone $accounts)->count();

        $totalMembers = (clone $accounts)
            ->distinct()
            ->count('responsible_person');

        $totalTikTok = (clone $accounts)
            ->where('platform', 'TikTok')
            ->count();

        $totalShopee = (clone $accounts)
            ->where('platform', 'Shopee')
            ->count();

        $totalActive = (clone $accounts)
            ->where('status', 'Aktif')
            ->count();

        $totalEvaluation = (clone $accounts)
            ->where('status', 'Evaluasi')
            ->count();

        $totalMonthlyTarget = (clone $accounts)
            ->sum('monthly_target');

        $latestAccounts = AffiliateAccount::latest()
            ->take(5)
            ->get();

        return view('pages.dashboard.index', compact(
            'totalAccounts',
            'totalMembers',
            'totalTikTok',
            'totalShopee',
            'totalActive',
            'totalEvaluation',
            'totalMonthlyTarget',
            'latestAccounts'
        ));
    }
}
