<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GalingGarage — Booking Servis & Perawatan Kendaraan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 text-gray-900 antialiased">
    {{-- Navbar --}}
    <header class="bg-white border-b border-gray-200 sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ url('/') }}"
                class="flex items-center gap-2.5 font-bold text-lg tracking-tight text-gray-900">
                <span>GalingGarage</span>
            </a>

            <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-gray-600">
                <a href="#layanan" class="hover:text-gray-900 transition">Layanan</a>
                <a href="#alur" class="hover:text-gray-900 transition">Alur Booking</a>
                <a href="#info" class="hover:text-gray-900 transition">Jam & Lokasi</a>
            </nav>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ url('/dashboard') }}"
                        class="px-4 py-2 text-sm font-medium rounded-md bg-gray-900 text-white hover:bg-gray-800 transition">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                        class="px-3.5 py-2 text-sm font-medium text-gray-700 hover:text-gray-900 transition">
                        Masuk
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                            class="px-4 py-2 text-sm font-medium rounded-md bg-gray-900 text-white hover:bg-gray-800 transition">
                            Booking Sekarang
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </header>

    {{-- Hero Section --}}
    <section class="bg-white border-b border-gray-200">
        <div
            class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-20 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-7 space-y-5">
                <span
                    class="inline-block px-3 py-1 text-xs font-semibold uppercase tracking-wider rounded-full bg-gray-100 text-gray-700">
                    Bengkel & Perawatan Kendaraan
                </span>
                <h1 class="text-3xl sm:text-5xl font-bold tracking-tight text-gray-900 leading-tight">
                    Booking jadwal servis lebih rapi tanpa antre lama di bengkel.
                </h1>
                <p class="text-base text-gray-600 max-w-2xl leading-relaxed">
                    <strong>GalingGarage</strong> membantu pelanggan memilih jadwal slot servis, mencatat keluhan
                    kendaraan, serta memantau progres pengerjaan mulai dari konfirmasi hingga selesai.
                </p>
                <div class="flex flex-wrap items-center gap-3 pt-2">
                    @auth
                        <a href="{{ url('/dashboard') }}"
                            class="px-5 py-3 text-sm font-semibold rounded-md bg-gray-900 text-white hover:bg-gray-800 transition">
                            Buka Halaman Booking
                        </a>
                    @else
                        <a href="{{ route('register') }}"
                            class="px-5 py-3 text-sm font-semibold rounded-md bg-gray-900 text-white hover:bg-gray-800 transition">
                            Daftar & Booking Servis
                        </a>
                        <a href="{{ route('login') }}"
                            class="px-5 py-3 text-sm font-semibold rounded-md border border-gray-300 bg-white text-gray-800 hover:bg-gray-50 transition">
                            Login Akun
                        </a>
                    @endauth
                </div>
            </div>

            {{-- Ringkasan Operasional --}}
            <div class="lg:col-span-5">
                <div class="rounded-xl border border-gray-200 bg-gray-50 p-6 space-y-4">
                    <div class="flex items-center justify-between border-b border-gray-200 pb-3">
                        <span class="text-sm font-semibold text-gray-900">Slot Harian Tersedia</span>
                        <span class="text-xs font-mono px-2 py-0.5 rounded bg-gray-900 text-white">4 SLOT / HARI</span>
                    </div>
                    <div class="grid grid-cols-2 gap-2.5 text-sm font-mono">
                        <div class="p-2.5 rounded-md bg-white border border-gray-200 text-center text-gray-800">09:00
                            WIB</div>
                        <div class="p-2.5 rounded-md bg-white border border-gray-200 text-center text-gray-800">11:00
                            WIB</div>
                        <div class="p-2.5 rounded-md bg-white border border-gray-200 text-center text-gray-800">13:00
                            WIB</div>
                        <div class="p-2.5 rounded-md bg-white border border-gray-200 text-center text-gray-800">15:00
                            WIB</div>
                    </div>
                    <p class="text-xs text-gray-500 leading-relaxed">
                        Setiap slot yang sudah dipesan pada tanggal tertentu otomatis dikunci agar jadwal pengerjaan
                        tidak saling bertabrakan.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Daftar Layanan --}}
    <section id="layanan" class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Layanan Tersedia</h2>
                <p class="text-sm text-gray-600 mt-1">Pilih paket servis sesuai kebutuhan kendaraan saat membuat
                    booking.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse ($services as $service)
                <div class="bg-white rounded-xl border border-gray-200 p-6 flex flex-col justify-between">
                    <div class="space-y-2">
                        <div class="flex items-start justify-between gap-3">
                            <h3 class="text-base font-semibold text-gray-900">{{ $service->name }}</h3>
                            <span
                                class="text-xs font-mono font-semibold text-gray-700 bg-gray-100 px-2.5 py-1 rounded whitespace-nowrap">
                                {{ $service->estimated_duration_minutes }} mnt
                            </span>
                        </div>
                        <p class="text-sm text-gray-600 leading-relaxed">
                            {{ $service->description ?? 'Pemeriksaan dan perawatan rutin kendaraan oleh mekanik bengkel.' }}
                        </p>
                    </div>

                    <div class="mt-6 pt-4 border-t border-gray-100 flex items-center justify-between">
                        <div>
                            <span class="text-xs text-gray-500 block">Estimasi Biaya</span>
                            <span class="text-base font-bold text-gray-900">
                                Rp {{ number_format($service->price, 0, ',', '.') }}
                            </span>
                        </div>
                        <a href="{{ auth()->check() ? url('/dashboard') : route('login') }}"
                            class="text-xs font-semibold text-gray-900 hover:underline">
                            Pilih Layanan ->
                        </a>
                    </div>
                </div>
            @empty
                <div
                    class="col-span-3 bg-white rounded-xl border border-gray-200 p-8 text-center text-sm text-gray-500">
                    Belum ada layanan aktif yang ditampilkan.
                </div>
            @endforelse
        </div>
    </section>

    {{-- Alur Booking Singkat --}}
    <section id="alur" class="bg-white border-y border-gray-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <h2 class="text-2xl font-bold text-gray-900 mb-8">Alur Booking Servis</h2>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="p-5 rounded-xl bg-gray-50 border border-gray-200">
                    <span class="text-xs font-mono font-bold text-gray-500">01</span>
                    <h3 class="font-semibold text-gray-900 mt-2">Login / Daftar</h3>
                    <p class="text-xs text-gray-600 mt-1 leading-relaxed">Masuk menggunakan akun pelanggan untuk
                        mengakses form booking.</p>
                </div>
                <div class="p-5 rounded-xl bg-gray-50 border border-gray-200">
                    <span class="text-xs font-mono font-bold text-gray-500">02</span>
                    <h3 class="font-semibold text-gray-900 mt-2">Pilih Jadwal & Motor</h3>
                    <p class="text-xs text-gray-600 mt-1 leading-relaxed">Tentukan layanan, merek kendaraan, plat nomor,
                        tanggal, dan slot jam.</p>
                </div>
                <div class="p-5 rounded-xl bg-gray-50 border border-gray-200">
                    <span class="text-xs font-mono font-bold text-gray-500">03</span>
                    <h3 class="font-semibold text-gray-900 mt-2">Konfirmasi & Mekanik</h3>
                    <p class="text-xs text-gray-600 mt-1 leading-relaxed">Admin memverifikasi jadwal dan menugaskan
                        mekanik yang sesuai.</p>
                </div>
                <div class="p-5 rounded-xl bg-gray-50 border border-gray-200">
                    <span class="text-xs font-mono font-bold text-gray-500">04</span>
                    <h3 class="font-semibold text-gray-900 mt-2">Pantau Status</h3>
                    <p class="text-xs text-gray-600 mt-1 leading-relaxed">Cek status pengerjaan hingga selesai langsung
                        dari akun pelanggan.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Info Jam & Lokasi --}}
    <section id="info" class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div
            class="bg-white rounded-xl border border-gray-200 p-6 sm:p-8 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-1">
                <h2 class="text-lg font-bold text-gray-900">GalingGarage Workshop</h2>
                <p class="text-sm text-gray-600">Senin – Sabtu, 08:30 – 17:00 WIB • Area Baleendah & sekitarnya</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('login') }}"
                    class="px-4 py-2 text-sm font-medium rounded-md bg-gray-900 text-white hover:bg-gray-800 transition">
                    Masuk ke Sistem
                </a>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="border-t border-gray-200 bg-white">
        <div
            class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-gray-500">
            <span>© 2026 GalingGarage.</span>
        </div>
    </footer>
</body>

</html>
