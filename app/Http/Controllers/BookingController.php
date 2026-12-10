<?php

namespace App\Http\Controllers;

use App\Enums\BookingStatus;
use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Ride;
use App\Services\BookingService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function __construct(private readonly BookingService $bookingService) {}

    public function index(Request $request): View
    {
        $statusFilter = $request->query('status');
        $validStatuses = array_map(static fn (BookingStatus $s): string => $s->value, BookingStatus::cases());

        $query = Booking::query()
            ->with([
                'ride.driver:id,name,phone',
                'ride.university.city',
            ])
            ->where('passenger_id', $request->user()->id)
            ->latest('id');

        if (is_string($statusFilter) && in_array($statusFilter, $validStatuses, true)) {
            $query->where('status', $statusFilter);
        } else {
            $statusFilter = 'all';
        }

        $bookings = $query->paginate(10)->withQueryString();

        return view('bookings.index', [
            'bookings' => $bookings,
            'statusFilter' => $statusFilter,
        ]);
    }

    public function store(StoreBookingRequest $request, Ride $ride): RedirectResponse
    {
        $this->authorize('create', [Booking::class, $ride]);

        try {
            $this->bookingService->requestSeat(
                $request->user(),
                $ride,
                (int) $request->validated('seats')
            );
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('rides.show', $ride)
            ->with('success', 'Booking request submitted.');
    }

    public function accept(Booking $booking): RedirectResponse
    {
        $booking->loadMissing('ride');
        $this->authorize('accept', $booking);

        try {
            $this->bookingService->accept($booking);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Booking accepted.');
    }

    public function reject(Booking $booking): RedirectResponse
    {
        $booking->loadMissing('ride');
        $this->authorize('reject', $booking);

        try {
            $this->bookingService->reject($booking);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Booking rejected.');
    }

    public function cancel(Booking $booking): RedirectResponse
    {
        $booking->loadMissing('ride');
        $this->authorize('cancel', $booking);

        try {
            $this->bookingService->cancel($booking);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Booking cancelled.');
    }
}
