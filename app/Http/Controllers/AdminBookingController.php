<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminBookingController extends Controller
{
    public function index(Request $request): View
    {
        $statusCounts = Booking::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $summary = [
            'pending' => $statusCounts['pending'] ?? 0,
            'confirmed' => $statusCounts['confirmed'] ?? 0,
            'in_progress' => $statusCounts['in_progress'] ?? 0,
            'completed' => $statusCounts['completed'] ?? 0,
        ];

        $selectedStatus = $request->input('status');
        $selectedDate = $request->input('date');

        $bookingsQuery = Booking::with(['user', 'service', 'mechanic'])->latest();

        if (! empty($selectedStatus) && in_array($selectedStatus, ['pending', 'confirmed', 'in_progress', 'completed', 'cancelled'], true)) {
            $bookingsQuery->where('status', $selectedStatus);
        }

        if (! empty($selectedDate)) {
            $bookingsQuery->whereDate('booking_date', $selectedDate);
        }

        $bookings = $bookingsQuery->get();

        $mechanics = User::where('role', 'mechanic')
            ->orderBy('name')
            ->get();

        $services = Service::orderBy('name')->get();

        return view('admin.bookings.index', [
            'bookings' => $bookings,
            'mechanics' => $mechanics,
            'services' => $services,
            'summary' => $summary,
            'selectedStatus' => $selectedStatus,
            'selectedDate' => $selectedDate,
        ]);
    }

    public function update(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'mechanic_id' => [
                'nullable',
                Rule::exists('users', 'id')->where(fn($query) => $query->where('role', 'mechanic')),
            ],
            'status' => [
                'required',
                Rule::in(['pending', 'confirmed', 'in_progress', 'completed', 'cancelled']),
            ],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        if ($validated['status'] !== 'pending' && empty($validated['mechanic_id'])) {
            return back()->with('error', 'Pilih mekanik terlebih dahulu sebelum mengubah status booking.');
        }

        $booking->update([
            'mechanic_id' => $validated['mechanic_id'] ?? null,
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? $booking->notes,
        ]);

        return back()->with('success', 'Data booking berhasil diperbarui.');
    }

    public function storeService(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:300'],
            'estimated_duration_minutes' => ['required', 'integer', 'min:10', 'max:480'],
            'price' => ['required', 'numeric', 'min:0'],
        ]);

        Service::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'estimated_duration_minutes' => $validated['estimated_duration_minutes'],
            'price' => $validated['price'],
            'is_active' => true,
        ]);

        return back()->with('success', 'Layanan baru berhasil ditambahkan.');
    }
}
