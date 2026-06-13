<?php

namespace Database\Seeders;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Review;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $booking = Booking::where('status', BookingStatus::Completed->value)->firstOrFail();

        Review::updateOrCreate(
            ['booking_id' => $booking->id],
            [
                'customer_id' => $booking->customer_id,
                'provider_id' => $booking->provider_id,
                'rating' => 5,
                'comment' => 'Datang tepat waktu, pengerjaan rapi, dan penjelasannya jelas.',
            ]
        );
    }
}

