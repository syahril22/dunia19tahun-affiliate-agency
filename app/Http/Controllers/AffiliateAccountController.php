<?php

namespace App\Http\Controllers;

use App\Models\AffiliateAccount;

class AffiliateAccountController extends Controller
{
    public function index()
    {
        $accounts = AffiliateAccount::orderBy('account_name')->get();

        return view(
            'pages.affiliate-accounts.index',
            compact('accounts')
        );
    }

    public function show(AffiliateAccount $affiliateAccount)
    {
        return view(
            'pages.affiliate-accounts.show',
            ['account' => $affiliateAccount]
        );
    }
}


