<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Booking - ServisADZ03</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navbar -->
    <nav class="bg-white shadow-lg sticky top-0 z-50 no-print">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center mr-3">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <h1 class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">ServisADZ03</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('customer.dashboard') }}" class="text-gray-700 hover:text-blue-600 px-4 py-2 rounded-lg font-medium transition">Dashboard</a>
                    <span class="text-gray-700 font-medium">{{ auth()->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded-lg font-semibold shadow transition transform hover:scale-105">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <div class="max-w-4xl mx-auto px-4 py-12">
        <div class="mb-6 no-print">
            <a href="{{ route('customer.my-bookings') }}" class="inline-flex items-center text-blue-600 hover:text-blue-700 font-semibold">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali ke Riwayat
            </a>
        </div>

        <!-- Booking Detail Card -->
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-500 to-purple-600 text-white p-8">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-blue-100 mb-1">Booking ID</p>
                        <h2 class="text-3xl font-extrabold">#{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</h2>
                    </div>
                    @php
                        $statusColors = [
                            'pending' => 'bg-yellow-400 text-yellow-900',
                            'confirmed' => 'bg-blue-400 text-blue-900',
                            'in_progress' => 'bg-purple-400 text-purple-900',
                            'completed' => 'bg-green-400 text-green-900',
                            'cancelled' => 'bg-red-400 text-red-900',
                        ];
                        $statusLabels = [
                            'pending' => 'Pending',
                            'confirmed' => 'Dikonfirmasi',
                            'in_progress' => 'Sedang Diproses',
                            'completed' => 'Selesai',
                            'cancelled' => 'Dibatalkan',
                        ];
                    @endphp
                    <span class="px-6 py-3 rounded-xl text-lg font-bold {{ $statusColors[$booking->status] ?? 'bg-gray-400 text-gray-900' }}">
                        {{ $statusLabels[$booking->status] ?? ucfirst($booking->status) }}
                    </span>
                </div>
            </div>

            <!-- Content -->
            <div class="p-8">
                <!-- Service Info -->
                <div class="mb-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                        <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                        Informasi Layanan
                    </h3>
                    <div class="bg-gradient-to-r from-blue-50 to-purple-50 rounded-xl p-6 border border-blue-100">
                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-600 mb-1">Layanan</p>
                                <p class="text-lg font-bold text-gray-900">{{ $booking->service->name }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 mb-1">Harga</p>
                                <p class="text-lg font-bold text-blue-600">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Schedule Info -->
                <div class="mb-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                        <svg class="w-6 h-6 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Jadwal Service
                    </h3>
                    <div class="grid md:grid-cols-2 gap-4">
                        <div class="bg-white border border-gray-200 rounded-xl p-4">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mr-4">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Tanggal</p>
                                    <p class="text-lg font-bold text-gray-900">{{ \Carbon\Carbon::parse($booking->booking_date)->format('d F Y') }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white border border-gray-200 rounded-xl p-4">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mr-4">
                                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Waktu</p>
                                    <p class="text-lg font-bold text-gray-900">{{ $booking->booking_time }} WIB</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Vehicle Info -->
                <div class="mb-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                        <svg class="w-6 h-6 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Informasi Kendaraan
                    </h3>
                    <div class="grid md:grid-cols-2 gap-4">
                        <div class="bg-white border border-gray-200 rounded-xl p-4">
                            <p class="text-sm text-gray-600 mb-2">Jenis Motor</p>
                            <p class="text-xl font-bold text-gray-900">{{ $booking->vehicle_type }}</p>
                        </div>
                        <div class="bg-white border border-gray-200 rounded-xl p-4">
                            <p class="text-sm text-gray-600 mb-2">Merk Motor</p>
                            <p class="text-xl font-bold text-gray-900">{{ $booking->vehicle_brand }}</p>
                        </div>
                        <div class="bg-white border border-gray-200 rounded-xl p-4">
                            <p class="text-sm text-gray-600 mb-2">Plat Nomor</p>
                            <p class="text-xl font-bold text-gray-900">{{ $booking->vehicle_plate }}</p>
                        </div>
                        <div class="bg-white border border-gray-200 rounded-xl p-4">
                            <p class="text-sm text-gray-600 mb-2">Metode Pembayaran</p>
                            <p class="text-xl font-bold text-gray-900">{{ ucfirst($booking->payment_method) }}</p>
                        </div>
                        @if($booking->teknisi)
                        <div class="bg-white border border-gray-200 rounded-xl p-4 md:col-span-2">
                            <p class="text-sm text-gray-600 mb-2">Teknisi</p>
                            <p class="text-xl font-bold text-gray-900">{{ $booking->teknisi->name }}</p>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Bukti Pembayaran -->
                @if($booking->payment_proof)
                <div class="mb-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                        <svg class="w-6 h-6 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Bukti Pembayaran
                    </h3>
                    <div class="bg-white border border-gray-200 rounded-xl p-4">
                        <a href="{{ asset('storage/' . $booking->payment_proof) }}" target="_blank" class="inline-flex items-center text-blue-600 hover:text-blue-700 font-semibold">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            Lihat Bukti Pembayaran
                        </a>
                    </div>
                </div>
                @endif

                <!-- Notes -->
                @if($booking->notes)
                <div class="mb-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                        <svg class="w-6 h-6 mr-2 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                        </svg>
                        Catatan
                    </h3>
                    <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                        <p class="text-gray-700 leading-relaxed">{{ $booking->notes }}</p>
                    </div>
                </div>
                @endif

                <!-- Actions -->
                <div class="flex space-x-4 pt-6 border-t border-gray-200 no-print">
                    <button onclick="window.print()" class="flex-1 bg-gray-600 hover:bg-gray-700 text-white py-3 rounded-xl font-bold transition flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a1 1 0 00-1-1H6a1 1 0 00-1 1v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                        </svg>
                        Cetak Bukti
                    </button>
                    
                    @if($booking->status === 'pending')
                    <a href="{{ route('customer.booking.edit', $booking->id) }}" 
                       class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-white text-center py-3 rounded-xl font-bold transition flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Edit Booking
                    </a>
                    
                    <form action="{{ route('customer.booking.destroy', $booking->id) }}" 
                          method="POST" 
                          class="flex-1"
                          onsubmit="return confirm('Yakin ingin membatalkan booking ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="w-full bg-red-500 hover:bg-red-600 text-white py-3 rounded-xl font-bold transition flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            Batalkan Booking
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 mt-16 no-print">
        <div class="max-w-7xl mx-auto px-4 py-6">
            <div class="text-center text-gray-500 text-sm">
                &copy; 2025 ServisADZ03. All rights reserved.
            </div>
        </div>
    </footer>
</body>
</html>