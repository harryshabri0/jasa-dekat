<?php

namespace App\Http\Requests\Customer;

use App\Enums\UserRole;
use App\Models\Service;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isRole(UserRole::Customer) ?? false;
    }

    public function rules(): array
    {
        return [
            'service_package_id' => [
                'nullable',
                'integer',
                Rule::exists('service_packages', 'id')
                    ->where(fn ($query) => $query->where('service_id', $this->route('service')?->id)->where('is_active', true)),
            ],
            'booking_date' => ['required', 'date', 'after:now'],
            'address' => ['required', 'string', 'min:10', 'max:1000'],
            'note' => ['nullable', 'string', 'max:2000'],
            'problem_description' => ['nullable', 'string', 'max:3000'],
            'item_type' => ['nullable', 'string', 'max:255'],
            'item_detail' => ['nullable', 'string', 'max:255'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:50'],
            'estimated_price' => ['nullable', 'numeric', 'min:0'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $service = $this->route('service');
                $bookingDate = $this->date('booking_date');

                if (! $service instanceof Service || ! $bookingDate) {
                    return;
                }

                $service->loadMissing(['provider', 'packages']);

                if (! $service->provider->isAvailableAt($bookingDate)) {
                    $validator->errors()->add('booking_date', 'Provider tidak tersedia pada jadwal tersebut.');
                }

                if ($service->packages->where('is_active', true)->isNotEmpty() && ! $this->filled('service_package_id')) {
                    $validator->errors()->add('service_package_id', 'Pilih detail pekerjaan yang ingin dipesan.');
                }
            },
        ];
    }
}
