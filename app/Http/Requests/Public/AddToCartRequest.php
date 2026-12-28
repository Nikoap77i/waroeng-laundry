<?php

namespace App\Http\Requests\Public;

use App\Models\LaundryService;
use Illuminate\Foundation\Http\FormRequest;

class AddToCartRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('quantity')) {
            $this->merge([
                'quantity' => str_replace(',', '.', (string) $this->input('quantity')),
            ]);
        }
    }

    public function rules(): array
    {
        $service = LaundryService::find($this->input('laundry_service_id'));

        $qtyRules = ['required', 'numeric'];
        if ($service && $service->isPerKg()) {
            $qtyRules[] = 'min:0.1';
            $qtyRules[] = 'regex:/^\d+(\.\d)?$/';
            if ($service->max_weight) {
                $qtyRules[] = 'max:' . $service->max_weight;
            }
        } else {
            $qtyRules[] = 'integer';
            $qtyRules[] = 'min:1';
            $qtyRules[] = 'max:1000';
        }

        return [
            'laundry_service_id' => ['required', 'exists:laundry_services,id'],
            'quantity' => $qtyRules,
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'quantity.regex' => 'Berat maksimal 1 angka di belakang koma (contoh: 3.5 atau 3,5).',
            'quantity.max' => 'Berat melebihi batas maksimal layanan ini (:max kg).',
        ];
    }
}
