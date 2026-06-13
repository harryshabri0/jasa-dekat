<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingComplaint;
use App\Models\ProviderProfile;
use App\Models\Review;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $bookingStatusCounts = Booking::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.dashboard', [
            'totalUsers' => User::count(),
            'totalProviders' => User::where('role', UserRole::Provider->value)->count(),
            'totalServices' => Service::count(),
            'totalBookings' => Booking::count(),
            'totalReviews' => Review::count(),
            'openComplaints' => BookingComplaint::whereIn('status', ['open', 'in_review'])->count(),
            'pendingProviders' => ProviderProfile::where('is_verified', false)->count(),
            'bookingsToday' => Booking::whereDate('booking_date', today())->count(),
            'usersLast30Days' => User::where('created_at', '>=', now()->subDays(30))->count(),
            'bookingsLast30Days' => Booking::where('created_at', '>=', now()->subDays(30))->count(),
            'completedLast30Days' => Booking::where('status', BookingStatus::Completed->value)
                ->where('created_at', '>=', now()->subDays(30))
                ->count(),
            'revenueLast30Days' => Booking::where('status', BookingStatus::Completed->value)
                ->where('created_at', '>=', now()->subDays(30))
                ->sum('estimated_price'),
            'bookingTrend' => $this->bookingTrend(),
            'bookingStatusBreakdown' => collect(BookingStatus::cases())->map(fn (BookingStatus $status): array => [
                'label' => $status->label(),
                'value' => (int) ($bookingStatusCounts[$status->value] ?? 0),
                'class' => $status->badgeClass(),
            ]),
            'activeProviders' => ProviderProfile::whereHas('services', fn ($query) => $query->active())->count(),
            'topProviders' => ProviderProfile::withCount([
                'bookings',
                'bookings as completed_bookings_count' => fn ($query) => $query->where('status', BookingStatus::Completed->value),
            ])
                ->withSum([
                    'bookings as completed_revenue_sum' => fn ($query) => $query->where('status', BookingStatus::Completed->value),
                ], 'estimated_price')
                ->orderByDesc('completed_bookings_count')
                ->orderByDesc('completed_revenue_sum')
                ->take(5)
                ->get(),
            'topCategories' => ServiceCategory::withCount([
                'services as active_services_count' => fn ($query) => $query->active(),
            ])
                ->orderByDesc('active_services_count')
                ->orderBy('name')
                ->take(5)
                ->get(),
            'topCities' => Service::active()
                ->select('location_area')
                ->selectRaw('count(*) as services_count')
                ->whereNotNull('location_area')
                ->groupBy('location_area')
                ->orderByDesc('services_count')
                ->orderBy('location_area')
                ->take(5)
                ->get(),
            'topViewedServices' => Service::active()
                ->with(['category', 'provider'])
                ->orderByDesc('view_count')
                ->take(5)
                ->get(),
        ]);
    }

    private function bookingTrend(): Collection
    {
        return collect(range(6, 0))
            ->map(function (int $daysAgo): array {
                $date = today()->subDays($daysAgo);

                return [
                    'label' => $date->format('d M'),
                    'value' => Booking::whereDate('created_at', $date)->count(),
                ];
            });
    }
}
