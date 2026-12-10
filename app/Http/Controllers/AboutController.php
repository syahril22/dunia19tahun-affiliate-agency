<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use App\Models\Service;

class AboutController extends Controller
{
    public function index()
    {
        $profile = CompanyProfile::current();
        $services = Service::active()->orderBy('id')->take(3)->get();

        return view('pages.about.index', compact('profile', 'services'));
    }
}
