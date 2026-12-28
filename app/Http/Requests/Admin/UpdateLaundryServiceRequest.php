<?php

namespace App\Http\Requests\Admin;

use App\Models\LaundryService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLaundryServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->is_admin === true;
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:service_categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'unit' => ['required', 'string', 'max:30'],
            'estimated_time' => ['required', 'string', 'max:50'],
            'status' => ['required', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
            'pricing_type' => ['required', Rule::in(LaundryService::PRICING_TYPES)],
            'extra_kg_price' => ['nullable', 'numeric', 'min:0'],
            'max_weight' => ['nullable', 'numeric', 'min:1'],
            'package_weight' => ['nullable', 'integer', 'min:1'],
            'package_price' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}
