<?php

namespace App\Models;

use App\Enums\RideStatus;
use App\Enums\RideType;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Database\Factories\RideFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ride extends Model
{
    /** @use HasFactory<RideFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'from_location',
        'to_location',
        'ride_type',
        'ride_date',
        'ride_time',
        'total_seats',
        'available_seats',
        'price_per_seat',
        'women_only',
        'notes',
        'status',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'ride_type' => RideType::class,
            'status' => RideStatus::class,
            'total_seats' => 'integer',
            'available_seats' => 'integer',
            'price_per_seat' => 'integer',
            'women_only' => 'boolean',
        ];
    }

    /**
     * Store ride_date strictly as Y-m-d so date comparisons match across MySQL and SQLite.
     */
    protected function rideDate(): Attribute
    {
        return Attribute::make(
            get: function (mixed $value): ?Carbon {
                if ($value instanceof CarbonInterface) {
                    return Carbon::instance($value)->startOfDay();
                }

                return $value ? Carbon::parse((string) $value)->startOfDay() : null;
            },
            set: function (mixed $value): ?string {
                if ($value instanceof CarbonInterface) {
                    return $value->format('Y-m-d');
                }

                return $value ? Carbon::parse((string) $value)->format('Y-m-d') : null;
            },
        );
    }

    /**
     * Normalize ride_time to HH:MM:SS for consistent sorting and comparisons across MySQL and SQLite.
     */
    protected function rideTime(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value): ?string => $value ? substr($value, 0, 8) : null,
            set: fn (?string $value): ?string => $value ? Carbon::parse($value)->format('H:i:s') : null,
        );
    }

    /**
     * Driver offering this ride.
     *
     * @return BelongsTo<User, $this>
     */
    public function driver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    /**
     * University associated with the ride.
     *
     * @return BelongsTo<University, $this>
     */
    public function university(): BelongsTo
    {
        return $this->belongsTo(University::class);
    }

    /**
     * Bookings made for this ride.
     *
     * @return HasMany<Booking, $this>
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Chat messages on this ride.
     *
     * @return HasMany<Message, $this>
     */
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    /**
     * Reviews submitted for this ride.
     *
     * @return HasMany<Review, $this>
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Reports referencing this ride.
     *
     * @return HasMany<Report, $this>
     */
    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    public function departureAt(): Carbon
    {
        $date = $this->ride_date?->format('Y-m-d') ?? now()->toDateString();
        $time = $this->ride_time ?? '00:00:00';

        return Carbon::parse($date.' '.$time, config('app.timezone'));
    }

    public function formattedDate(): string
    {
        return $this->ride_date?->format('d M Y') ?? '';
    }

    public function formattedTime(): string
    {
        return $this->ride_time ? Carbon::parse($this->ride_time)->format('g:i A') : '';
    }

    public function isPast(): bool
    {
        return $this->departureAt()->lte(now());
    }

    public function isUpcoming(): bool
    {
        return in_array($this->status, [RideStatus::Open, RideStatus::Full], true) && ! $this->isPast();
    }

    public function canBeCompleted(): bool
    {
        return in_array($this->status, [RideStatus::Open, RideStatus::Full], true)
            && $this->departureAt()->lte(now());
    }

    public function isChatClosed(): bool
    {
        if ($this->status === RideStatus::Cancelled) {
            return true;
        }

        if ($this->status === RideStatus::Completed) {
            return $this->updated_at !== null && $this->updated_at->lt(now()->subHours(48));
        }

        return false;
    }
}
