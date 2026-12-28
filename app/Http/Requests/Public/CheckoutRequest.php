<?php

namespace App\Http\Requests\Public;

use App\Models\LaundryService;
use App\Models\PickupDelivery;
use App\Services\ScheduleHelper;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'min:8', 'max:20'],
            'address' => ['required', 'string'],
            'area' => ['required', Rule::in(['lidah_kulon', 'other'])],
            'service_type' => ['nullable', Rule::in(PickupDelivery::SERVICE_TYPES)],
            'pickup_address' => ['nullable', 'string'],
            'delivery_address' => ['nullable', 'string'],
            'pickup_date' => ['nullable', 'date'],
            'pickup_slot' => ['nullable', Rule::in(PickupDelivery::SLOTS)],
            'delivery_date' => ['nullable', 'date'],
            'delivery_slot' => ['nullable', Rule::in(PickupDelivery::SLOTS)],
            'arrival_date' => ['nullable', 'date'],
            'arrival_time' => ['nullable', 'date_format:H:i'],
            'promotion_id' => ['nullable', 'exists:promotions,id'],
            'agree_estimation' => ['accepted'],
            'notes' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'agree_estimation.accepted' => 'Anda harus menyetujui bahwa harga di website masih bersifat estimasi.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $cart = session('cart', []);
            if (empty($cart)) {
                return;
            }

            $serviceIds = collect($cart)->pluck('laundry_service_id')->all();
            $services = LaundryService::with('category')->active()->whereIn('id', $serviceIds)->get();

            $hasMainService = $services->contains(fn ($s) => ! $s->isAddon());
            if (! $hasMainService) {
                $validator->errors()->add('cart', 'Minimal satu layanan utama harus dipilih. Add-on tidak dapat dipesan sendiri.');
            }

            $hasSelfService = $services->contains(fn ($s) => $s->isSelfService());
            $area = $this->input('area');
            $serviceType = $this->input('service_type');

            if ($area !== 'lidah_kulon' && filled($serviceType)) {
                $validator->errors()->add(
                    'service_type',
                    'Layanan antar-jemput gratis hanya tersedia untuk wilayah Lidah Kulon, Surabaya.'
                );

                return;
            }

            if ($hasSelfService && filled($serviceType)) {
                $validator->errors()->add(
                    'service_type',
                    'Pesanan Self Service tidak dapat menggunakan layanan antar-jemput.'
                );

                return;
            }

            $needsPickup = $area === 'lidah_kulon'
                && in_array($serviceType, [PickupDelivery::TYPE_PICKUP, PickupDelivery::TYPE_PICKUP_DELIVERY], true);
            $needsDelivery = $area === 'lidah_kulon'
                && in_array($serviceType, [PickupDelivery::TYPE_DELIVERY, PickupDelivery::TYPE_PICKUP_DELIVERY], true);

            // R-13: Arrival time required for all orders without pickup (including self service & delivery-only)
            if (! $needsPickup) {
                $arrivalDate = $this->input('arrival_date');
                $arrivalTime = $this->input('arrival_time');

                if (! filled($arrivalDate) || ! filled($arrivalTime)) {
                    $validator->errors()->add('arrival_time', 'Tanggal dan jam kedatangan wajib diisi.');
                } else {
                    try {
                        $arrivalAt = Carbon::parse("{$arrivalDate} {$arrivalTime}");
                        if ($arrivalAt->lt(now())) {
                            $validator->errors()->add('arrival_time', 'Jam kedatangan tidak boleh waktu yang sudah lewat.');
                        } elseif (! ScheduleHelper::isWithinOpeningHours($arrivalAt)) {
                            $hours = ScheduleHelper::openingHoursFor($arrivalAt);
                            $validator->errors()->add(
                                'arrival_time',
                                "Jam kedatangan di luar jam buka. Jam buka hari tersebut: {$hours['label']}."
                            );
                        }
                    } catch (\Throwable) {
                        $validator->errors()->add('arrival_time', 'Format tanggal atau jam kedatangan tidak valid.');
                    }
                }
            }

            // R-16: Pickup & Delivery Date + Slot validation
            if ($needsPickup) {
                $pickupDate = $this->input('pickup_date');
                $pickupSlot = $this->input('pickup_slot');

                if (! filled($this->input('pickup_address'))) {
                    $validator->errors()->add('pickup_address', 'Alamat jemput wajib diisi.');
                }
                if (! filled($pickupDate)) {
                    $validator->errors()->add('pickup_date', 'Tanggal jemput wajib diisi.');
                }
                if (! filled($pickupSlot)) {
                    $validator->errors()->add('pickup_slot', 'Time slot jemput wajib dipilih.');
                }

                if (filled($pickupDate) && filled($pickupSlot) && ScheduleHelper::isSlotPast((string) $pickupDate, (string) $pickupSlot)) {
                    $validator->errors()->add('pickup_slot', 'Slot penjemputan yang dipilih sudah berakhir.');
                }
            }

            if ($needsDelivery) {
                $deliveryDate = $this->input('delivery_date');
                $deliverySlot = $this->input('delivery_slot');

                if (! filled($this->input('delivery_address'))) {
                    $validator->errors()->add('delivery_address', 'Alamat antar wajib diisi.');
                }
                if (! filled($deliveryDate)) {
                    $validator->errors()->add('delivery_date', 'Tanggal antar wajib diisi.');
                }
                if (! filled($deliverySlot)) {
                    $validator->errors()->add('delivery_slot', 'Time slot antar wajib dipilih.');
                }

                if (filled($deliveryDate) && filled($deliverySlot) && ScheduleHelper::isSlotPast((string) $deliveryDate, (string) $deliverySlot)) {
                    $validator->errors()->add('delivery_slot', 'Slot pengantaran yang dipilih sudah berakhir.');
                }

                if ($needsPickup && filled($this->input('pickup_date')) && filled($deliveryDate)) {
                    $pDate = Carbon::parse((string) $this->input('pickup_date'))->startOfDay();
                    $dDate = Carbon::parse((string) $deliveryDate)->startOfDay();

                    if ($dDate->lt($pDate)) {
                        $validator->errors()->add('delivery_date', 'Tanggal pengantaran harus setelah tanggal penjemputan.');
                    } elseif ($dDate->eq($pDate)) {
                        $pOrder = ScheduleHelper::slotOrder($this->input('pickup_slot'));
                        $dOrder = ScheduleHelper::slotOrder($deliverySlot);
                        if ($dOrder <= $pOrder) {
                            $validator->errors()->add('delivery_slot', 'Slot pengantaran harus lebih akhir dari slot penjemputan pada tanggal yang sama.');
                        }
                    }
                }
            }
        });
    }
}
