<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Appointment $appointment)
    {
        abort_if($appointment->customer_id !== auth()->id(), 403);
        abort_if($appointment->status !== 'completed', 422, 'Can only review completed appointments.');
        abort_if($appointment->review, 422, 'Review already submitted.');

        $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
        ]);

        Review::create([
            'customer_id'   => auth()->id(),
            'provider_id'   => $appointment->provider_id,
            'appointment_id' => $appointment->id,
            'rating'        => $request->rating,
            'comment'       => $request->comment,
        ]);

        return back()->with('success', 'Thank you for your review!');
    }

    public function update(Request $request, Review $review)
    {
        abort_if($review->customer_id !== auth()->id(), 403);

        $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
        ]);

        $review->update($request->only(['rating', 'comment']));

        return back()->with('success', 'Review updated successfully.');
    }
}
