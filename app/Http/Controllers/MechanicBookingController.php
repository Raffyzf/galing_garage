<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MechanicBookingController extends Controller
{
    public function index(Request $request): View
    {
        $bookings = Booking::with(['user', 'service'])
            ->where('mechanic_id', $request->user()->id)
            ->orderBy('booking_date')
            ->orderBy('booking_time')
            ->get();

        return view('mechanic.bookings.index', [
            'bookings' => $bookings,
        ]);
    }

    public function updateStatus(Request $request, Booking $booking): RedirectResponse
    {
        if ($booking->mechanic_id !== $request->user()->id) {
            abort(403, 'Booking ini tidak ditugaskan kepada kamu.');
        }

        $validated = $request->validate([
            'status' => ['required', Rule::in(['in_progress', 'completed'])],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $booking->update([
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? $booking->notes,
        ]);

        return back()->with('success', 'Status pengerjaan booking berhasil diperbarui.');
    }
}
