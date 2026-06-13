<?php

namespace App\Http\Controllers\Customer;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $bookings = $request->user()->customerBookings();

        return view('customer.dashboard', [
            'totalBookings' => (clone $bookings)->count(),
            'pendingBookings' => (clone $bookings)->where('status', BookingStatus::Pending->value)->count(),
            'completedBookings' => (clone $bookings)->where('status', BookingStatus::Completed->value)->count(),
            'recentBookings' => (clone $bookings)->with(['service', 'provider'])->latest()->take(5)->get(),
            'notifications' => $request->user()->notifications()->latest()->take(5)->get(),
        ]);
    }
}
