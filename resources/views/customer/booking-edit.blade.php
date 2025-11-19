<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Booking - ServisADZ03</title>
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
    <div class="bg-gradient-to-r from-blue-500 to-purple-600 text-white py-12">
        <div class="max-w-4xl mx-auto px-4">
            <a href="{{ route('customer.booking.show', $booking->id) }}" class="inline-flex items-center text-white hover:text-gray-200 mb-4 transition">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali ke Detail
            </a>
            <h2 class="text-3xl font-extrabold">Edit Booking</h2>
            <p class="text-blue-100 mt-2">Ubah jadwal atau informasi booking Anda</p>
        </div>
    </div>

    <!-- Form Content -->
    <div class="max-w-4xl mx-auto px-4 py-12">
        <div class="bg-white rounded-2xl shadow-lg p-8">
            @if($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-lg mb-6">
                    <div class="flex items-start">
                        <svg class="w-5 h-5 text-red-500 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                        <div class="flex-1">
                            <p class="text-red-700 font-medium mb-1">Terjadi kesalahan:</p>
                            <ul class="text-red-600 text-sm space-y-1">
                                @foreach($errors->all() as $error)
                                    <li>• {{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Service Info (Read Only) -->
            <div class="bg-gradient-to-r from-blue-50 to-purple-50 rounded-xl p-6 mb-8 border border-blue-100">
                <h3 class="font-bold text-gray-900 mb-3">Layanan yang Dibooking</h3>
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Layanan</p>
                        <p class="text-lg font-bold text-gray-900">{{ $booking->service->name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Harga</p>
                        <p class="text-lg font-bold text-blue-600">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>

            <form action="{{ route('customer.booking.update', $booking->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Tanggal Booking -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Tanggal Booking *</label>
                    <input type="date" 
                           name="booking_date" 
                           value="{{ old('booking_date', $booking->booking_date) }}"
                           min="{{ date('Y-m-d') }}"
                           class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('booking_date') border-red-500 @enderror" 
                           required>
                    @error('booking_date')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Waktu Booking -->
<div>
    <label class="block text-gray-700 font-semibold mb-2">Waktu Booking *</label>
    @php
        // Ambil waktu dari database dan format ulang
        $currentTime = old('booking_time', $booking->booking_time);
        // Pastikan format HH:MM (hilangkan detik jika ada)
        if (strlen($currentTime) > 5) {
            $currentTime = substr($currentTime, 0, 5);
        }
    @endphp
    <select name="booking_time" 
            class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('booking_time') border-red-500 @enderror" 
            required>
        <option value="">Pilih Waktu</option>
        <option value="08:00" {{ $currentTime == '08:00' ? 'selected' : '' }}>08:00 WIB</option>
        <option value="09:00" {{ $currentTime == '09:00' ? 'selected' : '' }}>09:00 WIB</option>
        <option value="10:00" {{ $currentTime == '10:00' ? 'selected' : '' }}>10:00 WIB</option>
        <option value="11:00" {{ $currentTime == '11:00' ? 'selected' : '' }}>11:00 WIB</option>
        <option value="13:00" {{ $currentTime == '13:00' ? 'selected' : '' }}>13:00 WIB</option>
        <option value="14:00" {{ $currentTime == '14:00' ? 'selected' : '' }}>14:00 WIB</option>
        <option value="15:00" {{ $currentTime == '15:00' ? 'selected' : '' }}>15:00 WIB</option>
        <option value="16:00" {{ $currentTime == '16:00' ? 'selected' : '' }}>16:00 WIB</option>
    </select>
    
    <!-- Debug: Tampilkan nilai waktu (hapus setelah fix) -->
    <p class="text-xs text-gray-500 mt-1">Current time value: "{{ $currentTime }}"</p>
    
    @error('booking_time')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>
                <!-- Jenis Kendaraan -->
<div>
    <label class="block text-gray-700 font-semibold mb-2">Jenis Kendaraan *</label>
    <select name="vehicle_type" 
            class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('vehicle_type') border-red-500 @enderror" 
            required>
        <option value="">Pilih Jenis Kendaraan</option>
        <option value="Motor" {{ old('vehicle_type', $booking->vehicle_type) == 'Motor' ? 'selected' : '' }}>Motor</option>
        <option value="Mobil" {{ old('vehicle_type', $booking->vehicle_type) == 'Mobil' ? 'selected' : '' }}>Mobil</option>
        <option value="Truck" {{ old('vehicle_type', $booking->vehicle_type) == 'Truck' ? 'selected' : '' }}>Truck</option>
    </select>
    @error('vehicle_type')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

<!-- Merk Kendaraan -->
<div>
    <label class="block text-gray-700 font-semibold mb-2">Merk Kendaraan *</label>
    <input type="text" 
           name="vehicle_brand" 
           value="{{ old('vehicle_brand', $booking->vehicle_brand) }}"
           placeholder="Contoh: Honda, Toyota, Isuzu"
           class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('vehicle_brand') border-red-500 @enderror" 
           required>
    @error('vehicle_brand')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

<!-- Plat Nomor -->
<div>
    <label class="block text-gray-700 font-semibold mb-2">Nomor Plat Kendaraan *</label>
    <input type="text" 
           name="vehicle_plate" 
           value="{{ old('vehicle_plate', $booking->vehicle_plate) }}"
           placeholder="Contoh: B 1234 XYZ"
           class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('vehicle_plate') border-red-500 @enderror" 
           required>
    @error('vehicle_plate')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

<!-- Metode Pembayaran -->
<div>
    <label class="block text-gray-700 font-semibold mb-2">Metode Pembayaran *</label>
    <select name="payment_method" 
            id="payment_method"
            class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('payment_method') border-red-500 @enderror" 
            required>
        <option value="">Pilih Metode Pembayaran</option>
        <option value="cash" {{ old('payment_method', $booking->payment_method) == 'cash' ? 'selected' : '' }}>Cash</option>
        <option value="transfer" {{ old('payment_method', $booking->payment_method) == 'transfer' ? 'selected' : '' }}>Transfer Bank</option>
        <option value="e-wallet" {{ old('payment_method', $booking->payment_method) == 'e-wallet' ? 'selected' : '' }}>E-Wallet</option>
    </select>
    @error('payment_method')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
    
    <!-- Info Transfer Bank -->
    <div id="bank_info" class="mt-3 p-4 bg-blue-50 border border-blue-200 rounded-lg hidden">
        <p class="font-semibold text-blue-900 mb-2">Informasi Transfer Bank:</p>
        <div class="space-y-1 text-sm text-blue-800">
            <p><strong>Bank BCA:</strong> 1234567890 a.n. ServisADZ03</p>
            <p><strong>Bank Mandiri:</strong> 0987654321 a.n. ServisADZ03</p>
            <p><strong>Bank BNI:</strong> 5647382910 a.n. ServisADZ03</p>
        </div>
    </div>
    
    <!-- Info E-Wallet -->
    <div id="ewallet_info" class="mt-3 p-4 bg-purple-50 border border-purple-200 rounded-lg hidden">
        <p class="font-semibold text-purple-900 mb-2">Informasi E-Wallet:</p>
        <div class="space-y-1 text-sm text-purple-800">
            <p><strong>OVO:</strong> 0838-4383-6165</p>
            <p><strong>GoPay:</strong> 0838-4383-6165</p>
            <p><strong>DANA:</strong> 0838-4383-6165</p>
        </div>
    </div>
</div>

<!-- Script untuk show/hide info pembayaran -->
<script>
document.getElementById('payment_method').addEventListener('change', function() {
    const bankInfo = document.getElementById('bank_info');
    const ewalletInfo = document.getElementById('ewallet_info');
    
    // Hide semua dulu
    bankInfo.classList.add('hidden');
    ewalletInfo.classList.add('hidden');
    
    // Show sesuai pilihan
    if (this.value === 'transfer') {
        bankInfo.classList.remove('hidden');
    } else if (this.value === 'e-wallet') {
        ewalletInfo.classList.remove('hidden');
    }
});

// Trigger saat page load jika ada old value
window.addEventListener('DOMContentLoaded', function() {
    const paymentMethod = document.getElementById('payment_method');
    if (paymentMethod.value) {
        paymentMethod.dispatchEvent(new Event('change'));
    }
});
</script>
<!-- Bukti Pembayaran (Optional for edit) -->
<div>
    <label class="block text-gray-700 font-semibold mb-2">Upload Bukti Pembayaran Baru (Opsional)</label>
    
    @if($booking->payment_proof)
    <div class="mb-3 p-4 bg-blue-50 border border-blue-200 rounded-lg">
        <p class="text-sm text-gray-700 mb-2 font-semibold">Bukti pembayaran saat ini:</p>
        <div class="flex items-center space-x-3">
            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <a href="{{ asset('storage/' . $booking->payment_proof) }}" 
               target="_blank" 
               class="text-blue-600 hover:text-blue-700 font-semibold hover:underline">
                Lihat Bukti Pembayaran
            </a>
        </div>
    </div>
    @else
    <div class="mb-3 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
        <p class="text-sm text-yellow-800">Belum ada bukti pembayaran</p>
    </div>
    @endif
    
    <input type="file" 
           name="payment_proof" 
           accept="image/*,application/pdf"
           class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('payment_proof') border-red-500 @enderror">
    <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengubah bukti pembayaran. Format: JPG, PNG, atau PDF (Max 2MB)</p>
    @error('payment_proof')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

                <!-- Catatan -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Catatan (Opsional)</label>
                    <textarea name="notes" 
                              rows="4"
                              placeholder="Tambahkan catatan atau keluhan motor Anda..."
                              class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">{{ old('notes', $booking->notes) }}</textarea>
                </div>

                <!-- Submit Buttons -->
                <div class="flex space-x-4 pt-6">
                    <button type="submit" 
                            class="flex-1 bg-gradient-to-r from-blue-500 to-purple-600 text-white py-3 rounded-xl font-bold text-lg shadow-lg hover:shadow-xl transition transform hover:scale-105">
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('customer.booking.show', $booking->id) }}" 
                       class="px-8 py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-xl font-bold transition">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>