<?php

namespace App\Http\Requests\Admin;

use App\Models\PickupDelivery;
use App\Services\ScheduleHelper;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdatePickupDeliveryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->is_admin === true;
    }

    public function rules(): array
    {
        return [
            'pickup_date' => ['nullable', 'date'],
            'pickup_slot' => ['nullable', Rule::in(PickupDelivery::SLOTS)],
            'delivery_date' => ['nullable', 'date'],
            'delivery_slot' => ['nullable', Rule::in(PickupDelivery::SLOTS)],
            'pickup_status' => ['nullable', Rule::in(PickupDelivery::STATUSES)],
            'delivery_status' => ['nullable', Rule::in(PickupDelivery::STATUSES)],
            'notes' => ['nullable', 'string'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $pickupDate = $this->input('pickup_date');
            $pickupSlot = $this->input('pickup_slot');
            $deliveryDate = $this->input('delivery_date');
            $deliverySlot = $this->input('delivery_slot');

            if (filled($pickupDate) && filled($deliveryDate)) {
                $pDate = Carbon::parse((string) $pickupDate)->startOfDay();
                $dDate = Carbon::parse((string) $deliveryDate)->startOfDay();

                if ($dDate->lt($pDate)) {
                    $validator->errors()->add('delivery_date', 'Tanggal pengantaran harus setelah tanggal penjemputan.');
                } elseif ($dDate->eq($pDate) && filled($pickupSlot) && filled($deliverySlot)) {
                    if (ScheduleHelper::slotOrder($deliverySlot) <= ScheduleHelper::slotOrder($pickupSlot)) {
                        $validator->errors()->add('delivery_slot', 'Slot pengantaran harus lebih akhir dari slot penjemputan pada tanggal yang sama.');
                    }
                }
            }
        });
    }
}
