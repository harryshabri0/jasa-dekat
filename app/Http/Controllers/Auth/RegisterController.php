<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\ProviderProfile;
use App\Models\User;
use App\Support\IndonesiaCities;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function create(): View
    {
        return view('auth.register', [
            'allCities' => IndonesiaCities::all(),
            'availableCities' => IndonesiaCities::availableForCustomers(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'role' => ['required', new Enum(UserRole::class)],
            'phone' => ['nullable', 'string', 'max:30'],
            'city' => [
                'nullable',
                'string',
                'max:100',
                Rule::when(
                    $request->input('role') === UserRole::Provider->value,
                    Rule::in(IndonesiaCities::all()),
                    Rule::in(IndonesiaCities::availableForCustomers())
                ),
            ],
            'business_name' => ['nullable', 'string', 'max:255'],
        ]);

        $role = UserRole::from($validated['role']);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => $role,
            'phone' => $validated['phone'] ?? null,
            'city' => $validated['city'] ?? null,
        ]);

        if ($role === UserRole::Provider) {
            ProviderProfile::create([
                'user_id' => $user->id,
                'business_name' => $validated['business_name'] ?: $validated['name'],
                'city' => $validated['city'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'description' => 'Profil provider baru di JasaDekat.',
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route($user->role->dashboardRoute());
    }
}
