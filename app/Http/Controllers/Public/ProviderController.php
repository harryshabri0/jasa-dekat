<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\ProviderProfile;
use Illuminate\View\View;

class ProviderController extends Controller
{
    public function show(ProviderProfile $providerProfile): View
    {
        abort_if($providerProfile->is_blocked, 404);

        $providerProfile->load([
            'user',
            'services.category',
            'services.images',
            'services.provider.reviews',
            'services.bookings',
            'reviews.customer',
        ]);

        return view('public.providers.show', [
            'provider' => $providerProfile,
            'completedBookings' => $providerProfile->bookings()->where('status', 'completed')->count(),
        ]);
    }
}
