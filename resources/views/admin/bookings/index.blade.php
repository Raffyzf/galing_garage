<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            GalingGarage — Panel Admin
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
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

            {{-- Ringkasan Counter Status --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-white shadow-sm sm:rounded-lg p-4 border border-gray-100">
                    <p class="text-xs font-medium uppercase text-gray-500">Pending</p>
                    <p class="text-2xl font-bold text-amber-600 mt-1">{{ $summary['pending'] }}</p>
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg p-4 border border-gray-100">
                    <p class="text-xs font-medium uppercase text-gray-500">Confirmed</p>
                    <p class="text-2xl font-bold text-blue-600 mt-1">{{ $summary['confirmed'] }}</p>
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg p-4 border border-gray-100">
                    <p class="text-xs font-medium uppercase text-gray-500">In Progress</p>
                    <p class="text-2xl font-bold text-indigo-600 mt-1">{{ $summary['in_progress'] }}</p>
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg p-4 border border-gray-100">
                    <p class="text-xs font-medium uppercase text-gray-500">Completed</p>
                    <p class="text-2xl font-bold text-emerald-600 mt-1">{{ $summary['completed'] }}</p>
                </div>
            </div>

            {{-- Daftar Booking Masuk, Filter & Assign Mekanik --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Daftar Booking Masuk</h3>

                    <form action="{{ route('admin.bookings.index') }}" method="GET"
                        class="flex flex-wrap items-center gap-2">
                        <select name="status" class="rounded-md border-gray-300 text-sm">
                            <option value="">Semua Status</option>
                            @foreach (['pending', 'confirmed', 'in_progress', 'completed', 'cancelled'] as $status)
                                <option value="{{ $status }}"
                                    {{ ($selectedStatus ?? '') === $status ? 'selected' : '' }}>
                                    {{ strtoupper($status) }}
                                </option>
                            @endforeach
                        </select>

                        <input type="date" name="date" value="{{ $selectedDate ?? '' }}"
                            class="rounded-md border-gray-300 text-sm">

                        <button type="submit"
                            class="px-3.5 py-2 bg-gray-900 text-white text-xs font-medium rounded-md hover:bg-gray-800">
                            Filter
                        </button>

                        @if (!empty($selectedStatus) || !empty($selectedDate))
                            <a href="{{ route('admin.bookings.index') }}"
                                class="px-3.5 py-2 border border-gray-300 text-gray-700 text-xs font-medium rounded-md hover:bg-gray-50">
                                Reset
                            </a>
                        @endif
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left font-medium text-gray-600">Pelanggan</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-600">Kendaraan & Layanan</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-600">Jadwal</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-600">Keluhan</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-600">Assign & Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($bookings as $booking)
                                <tr>
                                    <td class="px-4 py-3">
                                        <p class="font-medium text-gray-900">{{ $booking->user->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $booking->user->phone ?? '-' }}</p>
                                    </td>
                                    <td class="px-4 py-3">
                                        <p class="font-medium text-gray-900">{{ $booking->vehicle_model }}
                                            ({{ $booking->license_plate }})</p>
                                        <p class="text-xs text-gray-600">{{ $booking->service->name }}</p>
                                    </td>
                                    <td class="px-4 py-3 text-gray-700">
                                        {{ $booking->booking_date }}<br>
                                        <span class="text-xs text-gray-500">{{ $booking->booking_time }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-gray-700 max-w-xs">
                                        {{ $booking->complaint ?? '-' }}
                                        @if ($booking->notes)
                                            <p class="text-xs text-blue-700 mt-1">Catatan: {{ $booking->notes }}</p>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        <form action="{{ route('admin.bookings.update', $booking) }}" method="POST"
                                            class="flex flex-wrap items-center gap-2">
                                            @csrf
                                            @method('PATCH')

                                            <select name="mechanic_id" class="rounded-md border-gray-300 text-xs">
                                                <option value="">-- Pilih Mekanik --</option>
                                                @foreach ($mechanics as $mechanic)
                                                    <option value="{{ $mechanic->id }}"
                                                        {{ $booking->mechanic_id == $mechanic->id ? 'selected' : '' }}>
                                                        {{ $mechanic->name }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <select name="status" class="rounded-md border-gray-300 text-xs">
                                                @foreach (['pending', 'confirmed', 'in_progress', 'completed', 'cancelled'] as $status)
                                                    <option value="{{ $status }}"
                                                        {{ $booking->status === $status ? 'selected' : '' }}>
                                                        {{ strtoupper($status) }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <button type="submit"
                                                class="px-3 py-1.5 bg-gray-900 text-white text-xs font-medium rounded-md hover:bg-gray-800">
                                                Simpan
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-4 text-center text-gray-500">Tidak ada data
                                        booking sesuai filter.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Form Tambah Layanan Bengkel --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Tambah Layanan Bengkel</h3>
                <form action="{{ route('admin.services.store') }}" method="POST"
                    class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    @csrf
                    <input type="text" name="name" placeholder="Nama layanan" required
                        class="rounded-md border-gray-300 text-sm">
                    <input type="number" name="estimated_duration_minutes" placeholder="Durasi (menit)" min="10"
                        required class="rounded-md border-gray-300 text-sm">
                    <input type="number" name="price" placeholder="Harga (Rp)" min="0" required
                        class="rounded-md border-gray-300 text-sm">
                    <div class="flex gap-2">
                        <input type="text" name="description" placeholder="Deskripsi singkat"
                            class="w-full rounded-md border-gray-300 text-sm">
                        <button type="submit"
                            class="px-4 py-2 bg-gray-900 text-white text-sm font-medium rounded-md hover:bg-gray-800 whitespace-nowrap">
                            Tambah
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
