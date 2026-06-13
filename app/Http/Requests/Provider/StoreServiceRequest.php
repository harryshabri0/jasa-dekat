<?php

namespace App\Http\Requests\Provider;

use App\Enums\ServiceStatus;
use App\Enums\UserRole;
use App\Support\IndonesiaCities;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isRole(UserRole::Provider) ?? false;
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:service_categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:20', 'max:5000'],
            'price_start' => ['nullable', 'numeric', 'min:0'],
            'price_max' => ['nullable', 'numeric', 'min:0', 'gte:price_start'],
            'price_type' => ['nullable', Rule::in(['fixed', 'start_from', 'per_hour', 'per_day', 'negotiable'])],
            'price_note' => ['nullable', 'string', 'max:1000'],
            'warranty_days' => ['nullable', 'integer', 'min:0', 'max:365'],
            'supports_emergency' => ['nullable', 'boolean'],
            'emergency_response_minutes' => ['nullable', 'integer', 'min:15', 'max:1440'],
            'location_area' => ['nullable', 'string', 'max:255', Rule::in(IndonesiaCities::all())],
            'status' => ['required', Rule::enum(ServiceStatus::class)],
            'packages' => ['nullable', 'array', 'max:12'],
            'packages.*.id' => ['nullable', 'integer', 'exists:service_packages,id'],
            'packages.*.name' => ['nullable', 'string', 'max:255'],
            'packages.*.description' => ['nullable', 'string', 'max:1000'],
            'packages.*.price' => ['nullable', 'numeric', 'min:0', 'max:999999999'],
            'packages.*.price_type' => ['nullable', Rule::in(['fixed', 'start_from', 'per_hour', 'per_day', 'negotiable'])],
            'packages.*.is_inspection' => ['nullable', 'boolean'],
            'packages.*.keywords' => ['nullable', 'string', 'max:500'],
            'packages.*.sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'packages.*.is_active' => ['nullable', 'boolean'],
            'images' => ['nullable', 'array', 'max:5'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
