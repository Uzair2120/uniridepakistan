<?php

namespace App\Http\Requests;

use App\Enums\BookingStatus;
use App\Enums\Gender;
use App\Enums\RideType;
use App\Models\Ride;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateRideRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Ride|null $ride */
        $ride = $this->route('ride');

        return $ride !== null && ($this->user()?->can('update', $ride) ?? false);
    }

    protected function prepareForValidation(): void
    {
        $payload = [
            'notes' => $this->filled('notes') ? trim((string) $this->input('notes')) : null,
        ];

        if ($this->has('from_location')) {
            $payload['from_location'] = trim((string) $this->input('from_location'));
        }
        if ($this->has('to_location')) {
            $payload['to_location'] = trim((string) $this->input('to_location'));
        }
        if ($this->has('ride_time')) {
            $time = trim((string) $this->input('ride_time'));
            if (strlen($time) === 8 && substr_count($time, ':') === 2) {
                $time = substr($time, 0, 5);
            }
            $payload['ride_time'] = $time;
        }
        if ($this->has('women_only')) {
            $payload['women_only'] = $this->boolean('women_only');
        }

        $this->merge($payload);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var Ride $ride */
        $ride = $this->route('ride');

        if ($this->hasAcceptedBookings($ride)) {
            return [
                'price_per_seat' => ['required', 'integer', 'min:0', 'max:10000'],
                'notes' => ['nullable', 'string', 'max:500'],
                'apply_to_series' => ['nullable', 'boolean'],
            ];
        }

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
            'apply_to_series' => ['nullable', 'boolean'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                /** @var Ride $ride */
                $ride = $this->route('ride');
                $acceptedSeats = (int) $ride->bookings()
                    ->where('status', BookingStatus::Accepted)
                    ->sum('seats');

                if ($acceptedSeats > 0) {
                    $this->validateLockedFields($validator, $ride);

                    return;
                }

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

    private function hasAcceptedBookings(Ride $ride): bool
    {
        return $ride->bookings()
            ->where('status', BookingStatus::Accepted)
            ->exists();
    }

    private function validateLockedFields(Validator $validator, Ride $ride): void
    {
        if ($this->has('from_location') && (string) $this->input('from_location') !== $ride->from_location) {
            $validator->errors()->add('from_location', 'Departure cannot be changed after a booking is accepted.');
        }

        if ($this->has('to_location') && (string) $this->input('to_location') !== $ride->to_location) {
            $validator->errors()->add('to_location', 'Destination cannot be changed after a booking is accepted.');
        }

        if ($this->has('ride_type') && (string) $this->input('ride_type') !== $ride->ride_type->value) {
            $validator->errors()->add('ride_type', 'Ride type cannot be changed after a booking is accepted.');
        }

        if ($this->has('ride_date') && (string) $this->input('ride_date') !== $ride->ride_date?->format('Y-m-d')) {
            $validator->errors()->add('ride_date', 'Ride date cannot be changed after a booking is accepted.');
        }

        if ($this->has('ride_time') && (string) $this->input('ride_time') !== substr((string) $ride->ride_time, 0, 5)) {
            $validator->errors()->add('ride_time', 'Ride time cannot be changed after a booking is accepted.');
        }

        if ($this->has('total_seats') && (int) $this->input('total_seats') !== $ride->total_seats) {
            $validator->errors()->add('total_seats', 'Total seats cannot be changed after a booking is accepted.');
        }

        if ($this->has('women_only') && $this->boolean('women_only') !== $ride->women_only) {
            $validator->errors()->add('women_only', 'Women-only setting cannot be changed after a booking is accepted.');
        }
    }
}
