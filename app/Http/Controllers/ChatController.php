<?php

namespace App\Http\Controllers;

use App\Enums\BookingStatus;
use App\Http\Requests\StoreMessageRequest;
use App\Models\Booking;
use App\Models\Message;
use App\Models\Ride;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChatController extends Controller
{
    public function show(Request $request, Ride $ride): View
    {
        $this->authorize('chat', $ride);

        $ride->load(['driver:id,name', 'university.city']);

        $requestedBookingId = $request->filled('booking') ? (int) $request->query('booking') : null;
        [$activeBooking, $threads, $isDriver] = $this->resolveThread($request->user(), $ride, $requestedBookingId);

        $messages = $activeBooking !== null
            ? $ride->messages()
                ->where('booking_id', $activeBooking->id)
                ->with('sender:id,name')
                ->latest('id')
                ->take(100)
                ->get()
                ->reverse()
                ->values()
            : collect();

        return view('rides.chat', [
            'ride' => $ride,
            'isDriver' => $isDriver,
            'threads' => $threads,
            'activeBooking' => $activeBooking,
            'messages' => $messages,
            'lastMessageId' => $messages->last()?->id ?? 0,
            'isClosed' => $ride->isChatClosed(),
        ]);
    }

    public function store(StoreMessageRequest $request, Ride $ride): JsonResponse|RedirectResponse
    {
        $this->authorize('chat', $ride);

        if ($ride->isChatClosed()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'This ride chat is closed.'], 422);
            }

            return back()->with('error', 'This ride chat is closed.');
        }

        $requestedBookingId = $request->filled('booking_id')
            ? (int) $request->input('booking_id')
            : ($request->filled('booking') ? (int) $request->query('booking') : null);

        [$activeBooking] = $this->resolveThread($request->user(), $ride, $requestedBookingId);

        if ($activeBooking === null) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'No passenger booking is available to chat with yet.'], 422);
            }

            return back()->with('error', 'No passenger booking is available to chat with yet.');
        }

        $message = new Message([
            'body' => $request->validated('body'),
        ]);
        $message->ride_id = $ride->id;
        $message->booking_id = $activeBooking->id;
        $message->sender_id = $request->user()->id;
        $message->save();
        $message->load('sender:id,name');

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $this->formatMessage($message),
            ], 201);
        }

        return redirect()->route('rides.chat', ['ride' => $ride, 'booking' => $activeBooking->id]);
    }

    public function messages(Request $request, Ride $ride): JsonResponse
    {
        $this->authorize('chat', $ride);

        $requestedBookingId = $request->filled('booking') ? (int) $request->query('booking') : null;
        [$activeBooking] = $this->resolveThread($request->user(), $ride, $requestedBookingId);

        if ($activeBooking === null) {
            return response()->json([
                'messages' => [],
                'closed' => $ride->isChatClosed(),
            ])->header('Cache-Control', 'no-store, no-cache, must-revalidate');
        }

        $afterId = max(0, (int) $request->query('after', 0));

        if ($afterId > 0) {
            $messages = $ride->messages()
                ->where('booking_id', $activeBooking->id)
                ->with('sender:id,name')
                ->where('id', '>', $afterId)
                ->orderBy('id')
                ->take(100)
                ->get();
        } else {
            $messages = $ride->messages()
                ->where('booking_id', $activeBooking->id)
                ->with('sender:id,name')
                ->latest('id')
                ->take(100)
                ->get()
                ->reverse()
                ->values();
        }

        return response()->json([
            'messages' => $messages->map(fn (Message $m): array => $this->formatMessage($m))->all(),
            'closed' => $ride->isChatClosed(),
        ])->header('Cache-Control', 'no-store, no-cache, must-revalidate');
    }

    /**
     * Resolve the authorized 1-on-1 booking chat thread for the viewer.
     *
     * @return array{0: Booking|null, 1: Collection<int, Booking>, 2: bool}
     */
    private function resolveThread(User $viewer, Ride $ride, ?int $requestedBookingId): array
    {
        $isDriver = $viewer->id === $ride->driver_id;

        if ($isDriver) {
            /** @var Collection<int, Booking> $threads */
            $threads = $ride->bookings()
                ->whereIn('status', [BookingStatus::Pending, BookingStatus::Accepted])
                ->with('passenger:id,name')
                ->withCount('messages')
                ->orderBy('id')
                ->get();

            if ($requestedBookingId !== null) {
                $active = $threads->firstWhere('id', $requestedBookingId);
                if ($active === null) {
                    abort(404, 'Passenger chat thread not found for this ride.');
                }

                return [$active, $threads, true];
            }

            return [$threads->first(), $threads, true];
        }

        /** @var Booking|null $ownBooking */
        $ownBooking = $ride->bookings()
            ->where('passenger_id', $viewer->id)
            ->whereIn('status', [BookingStatus::Pending, BookingStatus::Accepted])
            ->with('passenger:id,name')
            ->withCount('messages')
            ->first();

        if ($ownBooking === null) {
            abort(403, 'Only booked passengers can access this chat.');
        }

        if ($requestedBookingId !== null && $requestedBookingId !== $ownBooking->id) {
            abort(403, 'You cannot view another passenger\'s private chat.');
        }

        return [$ownBooking, new Collection([$ownBooking]), false];
    }

    /**
     * @return array{id: int, sender_id: int, sender_name: string, body: string, created_at_formatted: string}
     */
    private function formatMessage(Message $message): array
    {
        return [
            'id' => $message->id,
            'sender_id' => $message->sender_id,
            'sender_name' => $message->sender->name,
            'body' => $message->body,
            'created_at_formatted' => $message->created_at?->format('d M Y, g:i A') ?? '',
        ];
    }
}
