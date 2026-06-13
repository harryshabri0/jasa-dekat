<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use App\Http\Requests\Provider\UpdateProviderProfileRequest;
use App\Support\IndonesiaCities;
use App\Support\ProviderAvailability;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $provider = $request->user()->providerProfile()->firstOrCreate([
            'user_id' => $request->user()->id,
        ], [
            'business_name' => $request->user()->name,
            'city' => $request->user()->city,
            'phone' => $request->user()->phone,
        ]);

        return view('provider.profile.edit', [
            'provider' => $provider,
            'allCities' => IndonesiaCities::all(),
            'availabilityDays' => ProviderAvailability::DAYS,
            'availabilitySchedule' => ProviderAvailability::normalize($provider->availability_schedule),
        ]);
    }

    public function update(UpdateProviderProfileRequest $request): RedirectResponse
    {
        $provider = $request->user()->providerProfile()->firstOrFail();
        $data = $request->validated();
        $data['service_areas'] = $data['service_areas'] ?? [];
        $data['availability_schedule'] = ProviderAvailability::normalize($data['availability_schedule'] ?? []);

        if ($request->hasFile('photo')) {
            if ($provider->photo) {
                Storage::disk('public')->delete($provider->photo);
            }

            $data['photo'] = $request->file('photo')->store('provider-photos', 'public');
        }

        $provider->update($data);

        return back()->with('success', 'Profil provider berhasil diperbarui.');
    }
}
