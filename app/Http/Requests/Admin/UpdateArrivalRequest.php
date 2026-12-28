<?php

namespace App\Http\Requests\Admin;

use App\Services\ScheduleHelper;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateArrivalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->is_admin === true;
    }

    public function rules(): array
    {
        return [
            'arrival_date' => ['required', 'date'],
            'arrival_time' => ['required', 'date_format:H:i'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $date = $this->input('arrival_date');
            $time = $this->input('arrival_time');

            if (! filled($date) || ! filled($time)) {
                return;
            }

            try {
                $arrivalAt = Carbon::parse("{$date} {$time}");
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
                $validator->errors()->add('arrival_time', 'Format tanggal atau jam tidak valid.');
            }
        });
    }
}
