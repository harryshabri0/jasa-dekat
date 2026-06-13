<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProviderProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProviderController extends Controller
{
    public function index(): View
    {
        return view('admin.providers.index', [
            'providers' => ProviderProfile::with(['user'])
                ->withCount('services')
                ->withAvg('reviews', 'rating')
                ->latest()
                ->paginate(12),
        ]);
    }

    public function verify(ProviderProfile $provider): RedirectResponse
    {
        $provider->update(['is_verified' => true]);

        return back()->with('success', 'Provider berhasil diverifikasi.');
    }

    public function block(ProviderProfile $provider): RedirectResponse
    {
        $provider->update(['is_blocked' => true]);

        return back()->with('success', 'Provider berhasil diblokir.');
    }

    public function unblock(ProviderProfile $provider): RedirectResponse
    {
        $provider->update(['is_blocked' => false]);

        return back()->with('success', 'Provider berhasil diaktifkan kembali.');
    }
}

