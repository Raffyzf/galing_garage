<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                GalingGarage — Booking Servis Pelanggan
            </h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="p-4 rounded-lg bg-green-100 text-green-800 text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="p-4 rounded-lg bg-red-100 text-red-800 text-sm font-medium">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 rounded-lg bg-red-100 text-red-800 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {{-- Form Booking --}}
                <div class="lg:col-span-2 bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Form Booking Servis</h3>

                    <form action="{{ route('bookings.store') }}" method="POST" class="space-y-4">
                        @csrf

                        <div>
                            <label for="service_id" class="block text-sm font-medium text-gray-700 mb-1">
                                Layanan Servis
                            </label>
                            <select name="service_id" id="service_id" required
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900">
                                <option value="">-- Pilih Layanan --</option>
                                @foreach ($services as $service)
                                    <option value="{{ $service->id }}"
                                        {{ old('service_id') == $service->id ? 'selected' : '' }}>
                                        {{ $service->name }} — Rp {{ number_format($service->price, 0, ',', '.') }}
                                        ({{ $service->estimated_duration_minutes }} mnt)
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="vehicle_model" class="block text-sm font-medium text-gray-700 mb-1">
                                    Merek & Tipe Motor/Kendaraan
                                </label>
                                <input type="text" name="vehicle_model" id="vehicle_model"
                                    value="{{ old('vehicle_model') }}" placeholder="Contoh: Yamaha Mio Sporty" required
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900">
                            </div>

                            <div>
                                <label for="license_plate" class="block text-sm font-medium text-gray-700 mb-1">
                                    Plat Nomor
                                </label>
                                <input type="text" name="license_plate" id="license_plate"
                                    value="{{ old('license_plate') }}" placeholder="Contoh: D 1234 ABC" required
                                    class="w-full rounded-md border-gray-300 shadow-sm uppercase focus:border-gray-900 focus:ring-gray-900">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="booking_date" class="block text-sm font-medium text-gray-700 mb-1">
                                    Tanggal Booking
                                </label>
                                <input type="date" name="booking_date" id="booking_date"
                                    value="{{ old('booking_date', $selectedDate) }}" min="{{ now()->toDateString() }}"
                                    required
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900">
                            </div>

                            <div>
                                <label for="booking_time" class="block text-sm font-medium text-gray-700 mb-1">
                                    Jam Slot
                                </label>
                                <select name="booking_time" id="booking_time" required
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900">
                                    <option value="">-- Pilih Jam --</option>
                                    @foreach ($timeSlots as $slot)
                                        @php $taken = in_array($slot, $bookedSlots, true); @endphp
                                        <option value="{{ $slot }}"
                                            {{ old('booking_time') === $slot ? 'selected' : '' }}
                                            {{ $taken ? 'disabled' : '' }}>
                                            {{ $slot }} {{ $taken ? '(Terisi)' : '(Tersedia)' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div>
                            <label for="complaint" class="block text-sm font-medium text-gray-700 mb-1">
                                Keluhan / Catatan Tambahan (Opsional)
                            </label>
                            <textarea name="complaint" id="complaint" rows="3"
                                placeholder="Contoh: Tarikan berat saat putaran bawah, perlu cek CVT dan busi."
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900">{{ old('complaint') }}</textarea>
                        </div>

                        <div class="pt-2">
                            <button type="submit"
                                class="px-5 py-2.5 bg-gray-900 text-white text-sm font-medium rounded-md hover:bg-gray-800">
                                Kirim Booking
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Daftar Layanan Aktif --}}
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Daftar Layanan</h3>
                    <div class="space-y-3">
                        @forelse ($services as $service)
                            <div class="border rounded-lg p-3">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="font-semibold text-gray-900 text-sm">{{ $service->name }}</p>
                                    <span class="text-xs font-medium text-gray-700 whitespace-nowrap">
                                        Rp {{ number_format($service->price, 0, ',', '.') }}
                                    </span>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">{{ $service->description }}</p>
                                <p class="text-xs text-gray-400 mt-1">Estimasi:
                                    {{ $service->estimated_duration_minutes }} menit</p>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">Belum ada layanan aktif.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Riwayat Booking Pelanggan --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Booking Saya</h3>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left font-medium text-gray-600">Layanan</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-600">Kendaraan</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-600">Jadwal</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-600">Mekanik</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-600">Status</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-600">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($myBookings as $booking)
                                <tr>
                                    <td class="px-4 py-3 font-medium text-gray-900">{{ $booking->service->name }}</td>
                                    <td class="px-4 py-3 text-gray-700">
                                        {{ $booking->vehicle_model }} <span
                                            class="text-xs text-gray-500">({{ $booking->license_plate }})</span>
                                    </td>
                                    <td class="px-4 py-3 text-gray-700">{{ $booking->booking_date }} —
                                        {{ $booking->booking_time }}</td>
                                    <td class="px-4 py-3 text-gray-700">
                                        {{ $booking->mechanic->name ?? 'Belum ditentukan' }}</td>
                                    <td class="px-4 py-3">
                                        <span
                                            class="px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-800">
                                            {{ strtoupper($booking->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        @if (in_array($booking->status, ['pending', 'confirmed'], true))
                                            <form action="{{ route('bookings.cancel', $booking) }}" method="POST"
                                                onsubmit="return confirm('Batalkan booking ini?')">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                    class="text-xs text-red-600 hover:underline font-medium">
                                                    Batalkan
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-xs text-gray-400">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-4 text-center text-gray-500">
                                        Belum ada booking servis. Silakan isi form di atas.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const dateInput = document.getElementById('booking_date');
            if (!dateInput) return;

            dateInput.addEventListener('change', function() {
                if (!this.value) return;

                const url = new URL(@json(route('bookings.create')));
                url.searchParams.set('date', this.value);
                window.location.href = url.toString();
            });
        });
    </script>
</x-app-layout>
