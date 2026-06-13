<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        if (config('app.force_https')) {
            URL::forceScheme('https');
        }

        RateLimiter::for('login', function (Request $request): Limit {
            $email = Str::lower((string) $request->input('email'));

            return Limit::perMinute(5)->by($email.'|'.$request->ip());
        });

        RateLimiter::for('register', function (Request $request): Limit {
            return Limit::perMinute(3)->by($request->ip());
        });

        RateLimiter::for('booking-write', function (Request $request): Limit {
            return Limit::perMinute(10)->by($this->userKey($request));
        });

        RateLimiter::for('booking-message', function (Request $request): Limit {
            $booking = $request->route('booking');
            $bookingId = is_object($booking) && isset($booking->id) ? $booking->id : (string) $booking;

            return Limit::perMinute(20)->by($this->userKey($request).'|booking:'.$bookingId);
        });

        RateLimiter::for('ai-chat', function (Request $request): Limit {
            return Limit::perMinute(10)->by($this->userKey($request));
        });
    }

    private function userKey(Request $request): string
    {
        return $request->user()
            ? 'user:'.$request->user()->id
            : 'ip:'.$request->ip();
    }
}
