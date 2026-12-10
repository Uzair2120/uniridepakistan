<?php

namespace App\Http\Controllers;

use App\Enums\RideStatus;
use App\Http\Requests\UpdateProfileRequest;
use App\Models\Ride;
use App\Models\User;
use App\Services\ReviewService;
use App\Support\PhoneNormalizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __construct(private readonly ReviewService $reviewService) {}

    public function edit(Request $request): View
    {
        $user = $request->user()->load('university.city');
        $ratingSummary = $this->reviewService->summaryForUser($user->id);

        return view('profile.edit', [
            'user' => $user,
            'ratingSummary' => $ratingSummary,
        ]);
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        if (($validated['update_type'] ?? null) === 'password') {
            $user->update([
                'password' => Hash::make((string) $validated['password']),
            ]);

            return redirect()
                ->route('profile.edit')
                ->with('success', 'Password updated successfully.');
        }

        $user->update([
            'name' => $validated['name'],
            'phone' => isset($validated['phone']) && $validated['phone'] !== ''
                ? PhoneNormalizer::normalize((string) $validated['phone'])
                : null,
            'vehicle_details' => $validated['vehicle_details'] ?? null,
        ]);

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Profile updated successfully.');
    }

    public function show(Request $request, User $user): View
    {
        if ($user->isAdmin()) {
            abort(404);
        }

        $user->load('university.city');

        $ratingSummary = $this->reviewService->summaryForUser($user->id);

        $completedRidesCount = Ride::query()
            ->where('driver_id', $user->id)
            ->where('status', RideStatus::Completed)
            ->count();

        $reviews = $user->reviewsReceived()
            ->with([
                'reviewer:id,name',
                'ride:id,from_location,to_location,ride_date',
            ])
            ->latest('id')
            ->take(10)
            ->get();

        return view('users.show', [
            'profileUser' => $user,
            'ratingSummary' => $ratingSummary,
            'completedRidesCount' => $completedRidesCount,
            'reviews' => $reviews,
            'canReport' => $request->user()->isStudent() && $request->user()->id !== $user->id,
        ]);
    }
}
