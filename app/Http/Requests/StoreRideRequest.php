<?php

namespace App\Http\Requests;

use App\Enums\Gender;
use App\Enums\RideType;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreRideRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isStudent() ?? false;
    }

    protected function prepareForValidation(): void
    {
        $time = trim((string) $this->input('ride_time', ''));
        if (strlen($time) === 8 && substr_count($time, ':') === 2) {
            $time = substr($time, 0, 5);
        }

        $this->merge([
            'from_location' => trim((string) $this->input('from_location', '')),
            'to_location' => trim((string) $this->input('to_location', '')),
            'ride_time' => $time,
            'women_only' => $this->boolean('women_only'),
            'is_repeat' => $this->boolean('is_repeat'),
            'notes' => $this->filled('notes') ? trim((string) $this->input('notes')) : null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'from_location' => ['required', 'string', 'max:150'],
            'to_location' => ['required', 'string', 'max:150'],
            'ride_type' => ['required', Rule::enum(RideType::class)],
            'ride_date' => ['required', 'date_format:Y-m-d'],
            'ride_time' => ['required', 'date_format:H:i'],
            'total_seats' => ['required', 'integer', 'min:1', 'max:6'],
            'price_per_seat' => ['required', 'integer', 'min:0', 'max:10000'],
            'women_only' => ['boolean'],
            'notes' => ['nullable', 'string', 'max:500'],
            'is_repeat' => ['boolean'],
            'repeat_days' => ['required_if:is_repeat,true', 'array', 'min:1'],
            'repeat_days.*' => ['string', Rule::in(['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'])],
            'repeat_weeks' => ['required_if:is_repeat,true', 'integer', 'min:1', 'max:4'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $from = mb_strtolower((string) $this->input('from_location'));
                $to = mb_strtolower((string) $this->input('to_location'));

                if ($from !== '' && $to !== '' && $from === $to) {
                    $validator->errors()->add('to_location', 'Destination must differ from departure location.');
                }

                if ($this->boolean('women_only') && $this->user()?->gender !== Gender::Female) {
                    $validator->errors()->add('women_only', 'Only female drivers can offer women-only rides.');
                }

                $date = (string) $this->input('ride_date');
                $time = (string) $this->input('ride_time');
                if ($date !== '' && $time !== '' && ! $validator->errors()->hasAny(['ride_date', 'ride_time'])) {
                    $departure = Carbon::createFromFormat('Y-m-d H:i', "{$date} {$time}", config('app.timezone'));
                    if ($departure === false || $departure->lt(now()->startOfMinute()->addMinutes(15))) {
                        $validator->errors()->add('ride_time', 'Ride departure must be at least 15 minutes in the future.');
                    }
                }
            },
        ];
    }
}
