<?php

namespace App\Http\Requests\Provider;

use App\Enums\UserRole;
use App\Support\ProviderAvailability;
use App\Support\IndonesiaCities;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProviderProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isRole(UserRole::Provider) ?? false;
    }

    public function rules(): array
    {
        return [
            'business_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'portfolio_note' => ['nullable', 'string', 'max:3000'],
            'city' => ['required', 'string', 'max:100', Rule::in(IndonesiaCities::all())],
            'service_areas' => ['nullable', 'array', 'max:12'],
            'service_areas.*' => ['string', 'max:100', Rule::in(IndonesiaCities::all())],
            'address' => ['nullable', 'string', 'max:1000'],
            'phone' => ['nullable', 'string', 'max:30'],
            'operating_hours' => ['nullable', 'string', 'max:255'],
            'availability_schedule' => ['nullable', 'array'],
            'availability_schedule.*.enabled' => ['nullable', 'boolean'],
            'availability_schedule.*.start' => ['required_with:availability_schedule', 'date_format:H:i'],
            'availability_schedule.*.end' => ['required_with:availability_schedule', 'date_format:H:i'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    protected function passedValidation(): void
    {
        $this->merge([
            'availability_schedule' => ProviderAvailability::normalize($this->input('availability_schedule', [])),
        ]);
    }
}
