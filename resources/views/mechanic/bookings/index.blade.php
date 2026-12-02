<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            GalingGarage — Antrean Kerja Mekanik
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="p-4 rounded-lg bg-green-100 text-green-800 text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Tugas Servis Saya</h3>

                <div class="space-y-4">
                    @forelse ($bookings as $booking)
                        <div
                            class="border rounded-lg p-4 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                            <div class="space-y-1">
                                <div class="flex items-center gap-2">
                                    <span class="font-semibold text-gray-900">
                                        {{ $booking->vehicle_model }} ({{ $booking->license_plate }})
                                    </span>
                                    <span
                                        class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-800">
                                        {{ strtoupper($booking->status) }}
                                    </span>
                                </div>
                                <p class="text-sm text-gray-700">Layanan: <strong>{{ $booking->service->name }}</strong>
                                    — Jadwal: {{ $booking->booking_date }} {{ $booking->booking_time }}</p>
                                <p class="text-xs text-gray-500">Pelanggan: {{ $booking->user->name }} | Keluhan:
                                    {{ $booking->complaint ?? '-' }}</p>
                            </div>

                            <form action="{{ route('mechanic.bookings.updateStatus', $booking) }}" method="POST"
                                class="flex flex-col sm:flex-row gap-2">
                                @csrf
                                @method('PATCH')

                                <select name="status" class="rounded-md border-gray-300 text-xs">
                                    <option value="in_progress"
                                        {{ $booking->status === 'in_progress' ? 'selected' : '' }}>IN PROGRESS</option>
                                    <option value="completed" {{ $booking->status === 'completed' ? 'selected' : '' }}>
                                        COMPLETED</option>
                                </select>

                                <input type="text" name="notes" value="{{ $booking->notes }}"
                                    placeholder="Catatan pengerjaan..." class="rounded-md border-gray-300 text-xs">

                                <button type="submit"
                                    class="px-3 py-2 bg-gray-900 text-white text-xs font-medium rounded-md hover:bg-gray-800">
                                    Update
                                </button>
                            </form>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">Belum ada booking yang ditugaskan ke akun mekanik ini.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
