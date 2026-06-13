<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\StoreReviewRequest;
use App\Models\Booking;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function create(Request $request, Booking $booking): View
    {
        abort_unless($booking->canBeReviewedBy($request->user()), 403);

        return view('customer.reviews.create', [
            'booking' => $booking->load(['service', 'provider']),
        ]);
    }

    public function store(StoreReviewRequest $request, Booking $booking): RedirectResponse
    {
        Review::create([
            'booking_id' => $booking->id,
            'customer_id' => $request->user()->id,
            'provider_id' => $booking->provider_id,
            'rating' => $request->validated('rating'),
            'punctuality_rating' => $request->validated('punctuality_rating'),
            'quality_rating' => $request->validated('quality_rating'),
            'communication_rating' => $request->validated('communication_rating'),
            'value_rating' => $request->validated('value_rating'),
            'comment' => $request->validated('comment'),
        ]);

        return redirect()
            ->route('customer.bookings.show', $booking)
            ->with('success', 'Terima kasih, review Anda sudah disimpan.');
    }
}
