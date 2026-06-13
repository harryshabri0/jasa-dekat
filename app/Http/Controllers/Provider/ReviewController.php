<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        $provider = $request->user()->providerProfile()->firstOrFail();

        return view('provider.reviews.index', [
            'reviews' => $provider->reviews()->with(['customer', 'booking.service'])->latest()->paginate(10),
            'averageRating' => $provider->averageRating(),
        ]);
    }
}

