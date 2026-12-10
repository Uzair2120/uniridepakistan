<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReviewRequest;
use App\Models\Ride;
use App\Services\ReviewService;
use DomainException;
use Illuminate\Http\RedirectResponse;

class ReviewController extends Controller
{
    public function __construct(private readonly ReviewService $reviewService) {}

    public function store(StoreReviewRequest $request, Ride $ride): RedirectResponse
    {
        try {
            $this->reviewService->createReview($request->user(), $ride, $request->validated());
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Thank you for submitting your rating.');
    }
}
