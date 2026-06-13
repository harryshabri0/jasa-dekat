<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\ProviderProfile;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Support\IndonesiaCities;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('public.home', [
            'categories' => ServiceCategory::withCount('services')->orderBy('name')->get(),
            'services' => Service::active()->with(['category', 'provider.reviews'])->latest()->take(6)->get(),
            'availableCities' => IndonesiaCities::availableForCustomers(),
            'providers' => ProviderProfile::withCount('services')
                ->withAvg('reviews', 'rating')
                ->where('is_verified', true)
                ->where('is_blocked', false)
                ->latest()
                ->take(4)
                ->get(),
        ]);
    }
}
