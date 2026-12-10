<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $categories = Service::active()->distinct()->orderBy('category')->pluck('category');

        $services = Service::active()
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
            ->orderBy('price')
            ->get();

        $profile = CompanyProfile::current();

        return view('pages.services.index', compact('services', 'categories', 'profile'));
    }

    public function show(Service $service)
    {
        abort_unless($service->is_active, 404);

        $others = Service::active()->whereKeyNot($service->id)->inRandomOrder()->take(3)->get();
        $profile = CompanyProfile::current();

        return view('pages.services.show', compact('service', 'others', 'profile'));
    }
}
