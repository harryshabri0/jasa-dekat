<?php

namespace App\Http\Controllers\Provider;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $provider = $request->user()->providerProfile()->firstOrCreate([
            'user_id' => $request->user()->id,
        ], [
            'business_name' => $request->user()->name,
            'city' => $request->user()->city,
            'phone' => $request->user()->phone,
        ]);

        $bookingStatusCounts = $provider->bookings()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');
        $totalServiceViews = (int) $provider->services()->sum('view_count');
        $bookingsLast30Days = $provider->bookings()->where('created_at', '>=', now()->subDays(30))->count();
        $completedLast30Days = $provider->bookings()
            ->where('status', BookingStatus::Completed->value)
            ->where('created_at', '>=', now()->subDays(30))
            ->count();
        $revenueLast30Days = $provider->bookings()
            ->where('status', BookingStatus::Completed->value)
            ->where('created_at', '>=', now()->subDays(30))
            ->sum('estimated_price');

        return view('provider.dashboard', [
            'provider' => $provider,
            'totalServices' => $provider->services()->count(),
            'totalBookings' => $provider->bookings()->count(),
            'completedBookings' => $provider->bookings()->where('status', BookingStatus::Completed->value)->count(),
            'averageRating' => $provider->averageRating(),
            'estimatedRevenue' => $provider->bookings()->where('status', BookingStatus::Completed->value)->sum('estimated_price'),
            'pendingBookings' => $provider->bookings()->where('status', BookingStatus::Pending->value)->count(),
            'trustScore' => $provider->trustScore(),
            'totalServiceViews' => $totalServiceViews,
            'conversionRate' => $totalServiceViews > 0 ? round(($provider->bookings()->count() / $totalServiceViews) * 100, 1) : 0,
            'bookingsLast30Days' => $bookingsLast30Days,
            'completedLast30Days' => $completedLast30Days,
            'revenueLast30Days' => $revenueLast30Days,
            'openComplaints' => $provider->complaints()->whereIn('status', ['open', 'in_review'])->count(),
            'bookingTrend' => $this->bookingTrend($provider->bookings()),
            'bookingStatusBreakdown' => collect(BookingStatus::cases())->map(fn (BookingStatus $status): array => [
                'label' => $status->label(),
                'value' => (int) ($bookingStatusCounts[$status->value] ?? 0),
                'class' => $status->badgeClass(),
            ]),
            'topServices' => $provider->services()
                ->withCount('bookings')
                ->orderByDesc('bookings_count')
                ->orderByDesc('view_count')
                ->take(5)
                ->get(),
            'recentBookings' => $provider->bookings()->with(['customer', 'service'])->latest()->take(6)->get(),
            'notifications' => $request->user()->notifications()->latest()->take(5)->get(),
        ]);
    }

    private function bookingTrend(mixed $query): Collection
    {
        return collect(range(6, 0))
            ->map(function (int $daysAgo) use ($query): array {
                $date = today()->subDays($daysAgo);

                return [
                    'label' => $date->format('d M'),
                    'value' => (clone $query)->whereDate('created_at', $date)->count(),
                ];
            });
    }
}
