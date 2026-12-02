<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookingController extends Controller
{
    public const TIME_SLOTS = [
        '09:00',
        '11:00',
        '13:00',
        '15:00',
    ];

    public function create(Request $request): View
    {
        $services = Service::where('is_active', true)->orderBy('name')->get();
        $selectedDate = $request->input('date', now()->toDateString());

        $bookedSlots = Booking::whereDate('booking_date', $selectedDate)
            ->where('status', '!=', 'cancelled')
            ->pluck('booking_time')
            ->toArray();

        $myBookings = Booking::with(['service', 'mechanic'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return view('bookings.create', [
            'services' => $services,
            'timeSlots' => self::TIME_SLOTS,
            'bookedSlots' => $bookedSlots,
            'selectedDate' => $selectedDate,
            'myBookings' => $myBookings,
        ]);
    }
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'service_id' => ['required', 'exists:services,id'],
            'vehicle_model' => ['required', 'string', 'max:100'],
            'license_plate' => ['required', 'string', 'max:20'],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'booking_time' => ['required', Rule::in(self::TIME_SLOTS)],
            'complaint' => ['nullable', 'string', 'max:500'],
        ], [
            'service_id.required' => 'Pilih jenis layanan servis terlebih dahulu.',
            'vehicle_model.required' => 'Merek dan tipe motor/kendaraan wajib diisi.',
            'license_plate.required' => 'Plat nomor wajib diisi.',
            'booking_date.after_or_equal' => 'Tanggal booking tidak boleh di masa lalu.',
            'booking_time.in' => 'Jam slot yang dipilih tidak valid.',
        ]);

        $isSlotTaken = Booking::whereDate('booking_date', $validated['booking_date'])
            ->where('booking_time', $validated['booking_time'])
            ->where('status', '!=', 'cancelled')
            ->exists();

        if ($isSlotTaken) {
            return back()
                ->withInput()
                ->withErrors(['booking_time' => 'Slot jam tersebut pada tanggal ini sudah terisi. Pilih jam lain.']);
        }

        Booking::create([
            'user_id' => $request->user()->id,
            'service_id' => $validated['service_id'],
            'vehicle_model' => $validated['vehicle_model'],
            'license_plate' => strtoupper(trim($validated['license_plate'])),
            'booking_date' => $validated['booking_date'],
            'booking_time' => $validated['booking_time'],
            'complaint' => $validated['complaint'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('bookings.create')
            ->with('success', 'Booking berhasil dikirim dan sedang menunggu konfirmasi bengkel.');
    }

    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        if ($booking->user_id !== $request->user()->id) {
            abort(403, 'Kamu tidak berhak membatalkan booking ini.');
        }

        if ($booking->status !== 'pending') {
            return back()->with('error', 'Booking hanya bisa dibatalkan selama statusnya masih PENDING.');
        }

        $booking->update(['status' => 'cancelled']);

        return back()->with('success', 'Booking berhasil dibatalkan.');
    }
}
