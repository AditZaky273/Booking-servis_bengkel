<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Booking - ServisADZ03</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navbar -->
    <nav class="bg-white shadow-lg sticky top-0 z-50">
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
                    <a href="{{ route('customer.services') }}" class="text-gray-700 hover:text-blue-600 px-4 py-2 rounded-lg font-medium transition">Layanan</a>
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

    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-500 to-purple-600 text-white py-16">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-4xl font-extrabold mb-2">Riwayat Booking</h2>
            <p class="text-xl text-blue-100">Lihat semua booking service motor Anda</p>
        </div>
    </div>

    <!-- Content -->
    <div class="max-w-7xl mx-auto px-4 py-12">
        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-lg mb-8 shadow-sm">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <p class="text-green-700 font-medium">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-lg mb-8 shadow-sm">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-red-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                    <p class="text-red-700 font-medium">{{ session('error') }}</p>
                </div>
            </div>
        @endif

<!-- Filter Tabs -->
<div class="bg-white rounded-xl shadow-sm mb-6 p-2 flex space-x-2 overflow-x-auto">
    @php
        $totalBookings = $bookings->count();
        $pendingCount = $bookings->where('status', 'pending')->count();
        $confirmedCount = $bookings->where('status', 'confirmed')->count();
        $inProgressCount = $bookings->where('status', 'in_progress')->count();
        $completedCount = $bookings->where('status', 'completed')->count();
    @endphp
    
    <button onclick="filterBookings('all')" 
            class="filter-btn px-6 py-2 rounded-lg font-semibold text-sm bg-blue-500 text-white" 
            data-filter="all">
        Semua <span class="ml-1 px-2 py-0.5 bg-white/20 rounded-full text-xs">{{ $totalBookings }}</span>
    </button>
    <button onclick="filterBookings('pending')" 
            class="filter-btn px-6 py-2 rounded-lg font-semibold text-sm text-gray-600 hover:bg-gray-100" 
            data-filter="pending">
        Pending <span class="ml-1 px-2 py-0.5 bg-gray-200 rounded-full text-xs">{{ $pendingCount }}</span>
    </button>
    <button onclick="filterBookings('confirmed')" 
            class="filter-btn px-6 py-2 rounded-lg font-semibold text-sm text-gray-600 hover:bg-gray-100" 
            data-filter="confirmed">
        Dikonfirmasi <span class="ml-1 px-2 py-0.5 bg-gray-200 rounded-full text-xs">{{ $confirmedCount }}</span>
    </button>
    <button onclick="filterBookings('in_progress')" 
            class="filter-btn px-6 py-2 rounded-lg font-semibold text-sm text-gray-600 hover:bg-gray-100" 
            data-filter="in_progress">
        Diproses <span class="ml-1 px-2 py-0.5 bg-gray-200 rounded-full text-xs">{{ $inProgressCount }}</span>
    </button>
    <button onclick="filterBookings('completed')" 
            class="filter-btn px-6 py-2 rounded-lg font-semibold text-sm text-gray-600 hover:bg-gray-100" 
            data-filter="completed">
        Selesai <span class="ml-1 px-2 py-0.5 bg-gray-200 rounded-full text-xs">{{ $completedCount }}</span>
    </button>
</div>

        <!-- Bookings List -->
        <div class="space-y-6">
            @forelse($bookings as $booking)
<div class="booking-card bg-white rounded-2xl shadow-lg hover:shadow-xl transition overflow-hidden border border-gray-100" data-status="{{ $booking->status }}">
                <div class="p-6">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex-1">
                            <div class="flex items-center space-x-3 mb-2">
                                <h3 class="text-2xl font-bold text-gray-900">{{ $booking->service->name }}</h3>
                                @php
                                    $statusColors = [
                                        'pending' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                        'confirmed' => 'bg-blue-100 text-blue-800 border-blue-200',
                                        'in_progress' => 'bg-purple-100 text-purple-800 border-purple-200',
                                        'completed' => 'bg-green-100 text-green-800 border-green-200',
                                        'cancelled' => 'bg-red-100 text-red-800 border-red-200',
                                    ];
                                    $statusLabels = [
                                        'pending' => 'Pending',
                                        'confirmed' => 'Dikonfirmasi',
                                        'in_progress' => 'Sedang Diproses',
                                        'completed' => 'Selesai',
                                        'cancelled' => 'Dibatalkan',
                                    ];
                                @endphp
                                <span class="px-4 py-1 rounded-full text-sm font-bold border {{ $statusColors[$booking->status] ?? 'bg-gray-100 text-gray-800' }}">
                                    {{ $statusLabels[$booking->status] ?? ucfirst($booking->status) }}
                                </span>
                            </div>
                            
                            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4 mt-4">
                                <!-- Tanggal -->
                                <div class="flex items-center text-gray-600">
                                    <svg class="w-5 h-5 mr-2 text-blue-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <span class="font-medium text-sm">{{ \Carbon\Carbon::parse($booking->booking_date)->format('d F Y') }}</span>
                                </div>
                                
                                <!-- Waktu -->
                                <div class="flex items-center text-gray-600">
                                    <svg class="w-5 h-5 mr-2 text-purple-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span class="font-medium text-sm">{{ $booking->booking_time }}</span>
                                </div>
                                
                                <!-- Plat Nomor -->
                                <div class="flex items-center text-gray-600">
                                    <svg class="w-5 h-5 mr-2 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                                    </svg>
                                    <span class="font-medium text-sm">{{ $booking->vehicle_plate }}</span>
                                </div>

                                <!-- Jenis Motor -->
                                <div class="flex items-center text-gray-600">
                                    <svg class="w-5 h-5 mr-2 text-indigo-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                    </svg>
                                    <span class="font-medium text-sm">{{ $booking->vehicle_type }}</span>
                                </div>

                                <!-- Merk Motor -->
                                <div class="flex items-center text-gray-600">
                                    <svg class="w-5 h-5 mr-2 text-teal-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                    </svg>
                                    <span class="font-medium text-sm">{{ $booking->vehicle_brand }}</span>
                                </div>

                                <!-- Metode Pembayaran -->
                                <div class="flex items-center text-gray-600">
                                    <svg class="w-5 h-5 mr-2 text-pink-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                    </svg>
                                    <span class="font-medium text-sm">{{ ucfirst($booking->payment_method) }}</span>
                                </div>
                                
                                <!-- Teknisi -->
                                @if($booking->teknisi)
                                <div class="flex items-center text-gray-600 lg:col-span-3">
                                    <svg class="w-5 h-5 mr-2 text-orange-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    <span class="font-medium text-sm">Teknisi: {{ $booking->teknisi->name }}</span>
                                </div>
                                @endif
                            </div>

                            @if($booking->notes)
                            <div class="mt-4 p-4 bg-gray-50 rounded-lg border border-gray-200">
                                <p class="text-sm text-gray-600"><span class="font-semibold">Catatan:</span> {{ $booking->notes }}</p>
                            </div>
                            @endif
                        </div>

                        <div class="text-right ml-6">
                            <p class="text-sm text-gray-500 mb-1">Total Harga</p>
                            <p class="text-3xl font-bold text-blue-600">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center space-x-3 pt-4 border-t border-gray-200">
                        <a href="{{ route('customer.booking.show', $booking->id) }}" 
                           class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-center py-2 rounded-lg font-semibold transition">
                            Lihat Detail
                        </a>
                        
                        @if($booking->status === 'pending')
                        <a href="{{ route('customer.booking.edit', $booking->id) }}" 
                           class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-white text-center py-2 rounded-lg font-semibold transition">
                            Edit
                        </a>
                        
                        <form action="{{ route('customer.booking.destroy', $booking->id) }}" 
                              method="POST" 
                              class="flex-1"
                              onsubmit="return confirm('Yakin ingin membatalkan booking ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="w-full bg-red-500 hover:bg-red-600 text-white py-2 rounded-lg font-semibold transition">
                                Batalkan
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <p class="text-2xl font-bold text-gray-500 mb-2">Belum Ada Booking</p>
                <p class="text-gray-400 mb-6">Anda belum memiliki riwayat booking service</p>
                <a href="{{ route('customer.services') }}" 
                   class="inline-block bg-gradient-to-r from-blue-500 to-purple-600 text-white px-8 py-3 rounded-xl font-bold shadow-lg hover:shadow-xl transition transform hover:scale-105">
                    Booking Sekarang
                </a>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($bookings->hasPages())
        <div class="mt-8">
            {{ $bookings->links() }}
        </div>
        @endif
    </div>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 mt-16">
        <div class="max-w-7xl mx-auto px-4 py-6">
            <div class="text-center text-gray-500 text-sm">
                &copy; 2025 ServisADZ03. All rights reserved.
            </div>
        </div>
    </footer>
<!-- Script Filter Booking -->
<script>
function filterBookings(status) {
    // Ambil semua booking cards
    const bookingCards = document.querySelectorAll('.booking-card');
    const filterButtons = document.querySelectorAll('.filter-btn');
    
    // Reset semua tombol ke style default
    filterButtons.forEach(btn => {
        btn.classList.remove('bg-blue-500', 'text-white');
        btn.classList.add('text-gray-600', 'hover:bg-gray-100');
    });
    
    // Aktifkan tombol yang dipilih
    const activeButton = document.querySelector(`[data-filter="${status}"]`);
    if (activeButton) {
        activeButton.classList.add('bg-blue-500', 'text-white');
        activeButton.classList.remove('text-gray-600', 'hover:bg-gray-100');
    }
    
    // Filter booking cards
    let visibleCount = 0;
    bookingCards.forEach(card => {
        const cardStatus = card.getAttribute('data-status');
        
        if (status === 'all' || cardStatus === status) {
            card.style.display = 'block';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });
    
    // Tampilkan pesan jika tidak ada hasil
    const bookingsList = document.querySelector('.space-y-6');
    let emptyMessage = document.getElementById('empty-filter-message');
    
    if (visibleCount === 0 && !emptyMessage) {
        emptyMessage = document.createElement('div');
        emptyMessage.id = 'empty-filter-message';
        emptyMessage.className = 'bg-white rounded-2xl shadow-lg p-12 text-center';
        emptyMessage.innerHTML = `
            <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
            <p class="text-2xl font-bold text-gray-500 mb-2">Tidak Ada Booking</p>
            <p class="text-gray-400 mb-6">Tidak ada booking dengan status ini</p>
        `;
        bookingsList.appendChild(emptyMessage);
    } else if (visibleCount > 0 && emptyMessage) {
        emptyMessage.remove();
    }
}

// Jalankan saat halaman dimuat untuk memastikan filter 'Semua' aktif
document.addEventListener('DOMContentLoaded', function() {
    filterBookings('all');
});
</script>

</body>
</html>