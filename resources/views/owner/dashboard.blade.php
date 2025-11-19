<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Owner - ServisADZ03</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .card-animate {
            animation: fadeInUp 0.6s ease-out forwards;
        }
        .card-animate:nth-child(1) { animation-delay: 0.1s; }
        .card-animate:nth-child(2) { animation-delay: 0.2s; }
        .card-animate:nth-child(3) { animation-delay: 0.3s; }
        .card-animate:nth-child(4) { animation-delay: 0.4s; }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
    <!-- Navbar -->
    <nav class="bg-white shadow-md border-b-4 border-blue-600">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <div class="flex items-center space-x-3">
                        <div class="bg-blue-600 p-2 rounded-lg">
                            <i class="fas fa-wrench text-white text-xl"></i>
                        </div>
                        <h1 class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-blue-800 bg-clip-text text-transparent">ServisADZ03</h1>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-2 bg-gray-50 px-4 py-2 rounded-lg">
                        <i class="fas fa-user-circle text-gray-600"></i>
                        <span class="text-gray-700 font-medium">{{ auth()->user()->name }}</span>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition duration-200 flex items-center space-x-2 shadow-md hover:shadow-lg">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-white shadow-lg min-h-screen border-r border-gray-200">
            <nav class="mt-6">
                <div class="px-6 py-3 text-xs font-bold text-gray-400 uppercase tracking-wider">
                    Owner Menu
                </div>
                <a href="{{ route('owner.dashboard') }}" class="flex items-center px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white font-semibold border-l-4 border-blue-700 shadow-md">
                    <i class="fas fa-chart-line w-5"></i>
                    <span class="ml-3">Dashboard Owner</span>
                </a>
                <a href="{{ route('owner.reports.index') }}" class="flex items-center px-6 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition duration-200 border-l-4 border-transparent hover:border-blue-600">
                    <i class="fas fa-file-invoice-dollar w-5"></i>
                    <span class="ml-3">Laporan Pendapatan</span>
                </a>
                <a href="{{ route('owner.users.index') }}" class="flex items-center px-6 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition duration-200 border-l-4 border-transparent hover:border-blue-600">
                    <i class="fas fa-users w-5"></i>
                    <span class="ml-3">Kelola User</span>
                </a>
                
                <div class="px-6 py-3 text-xs font-bold text-gray-400 uppercase tracking-wider mt-6">
                    Admin Area
                </div>
                <a href="{{ route('owner.bookings.index') }}" class="flex items-center px-6 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition duration-200 border-l-4 border-transparent hover:border-blue-600">
                    <i class="fas fa-calendar-check w-5"></i>
                    <span class="ml-3">Kelola Booking</span>
                </a>
                <a href="{{ route('owner.services.index') }}" class="flex items-center px-6 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition duration-200 border-l-4 border-transparent hover:border-blue-600">
                    <i class="fas fa-tools w-5"></i>
                    <span class="ml-3">Kelola Jasa</span>
                </a>
                <a href="{{ route('owner.teknisi.index') }}" class="flex items-center px-6 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition duration-200 border-l-4 border-transparent hover:border-blue-600">
                    <i class="fas fa-user-cog w-5"></i>
                    <span class="ml-3">Kelola Teknisi</span>
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-8">
            <!-- Header -->
            <div class="mb-8">
                <h2 class="text-4xl font-bold text-gray-800 mb-2">Dashboard Owner</h2>
                <p class="text-gray-600">Ringkasan bisnis dan performa ServisADZ03</p>
            </div>

            <!-- Stats Cards Row 1 -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white p-6 rounded-xl shadow-lg hover:shadow-xl transition duration-300 card-animate">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-blue-100 text-sm font-medium mb-1">Total Booking</p>
                            <p class="text-4xl font-bold mt-2">{{ $totalBookings }}</p>
                            <p class="text-blue-100 text-xs mt-2">Semua waktu</p>
                        </div>
                        <div class="bg-blue-400 bg-opacity-30 p-4 rounded-lg">
                            <i class="fas fa-clipboard-list text-4xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-green-500 to-green-600 text-white p-6 rounded-xl shadow-lg hover:shadow-xl transition duration-300 card-animate">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-green-100 text-sm font-medium mb-1">Total Pendapatan</p>
                            <p class="text-2xl font-bold mt-2">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
                            <p class="text-green-100 text-xs mt-2">Semua waktu</p>
                        </div>
                        <div class="bg-green-400 bg-opacity-30 p-4 rounded-lg">
                            <i class="fas fa-hand-holding-usd text-4xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-purple-500 to-purple-600 text-white p-6 rounded-xl shadow-lg hover:shadow-xl transition duration-300 card-animate">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-purple-100 text-sm font-medium mb-1">Total Customer</p>
                            <p class="text-4xl font-bold mt-2">{{ $totalCustomers }}</p>
                            <p class="text-purple-100 text-xs mt-2">Pengguna aktif</p>
                        </div>
                        <div class="bg-purple-400 bg-opacity-30 p-4 rounded-lg">
                            <i class="fas fa-users text-4xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-orange-500 to-orange-600 text-white p-6 rounded-xl shadow-lg hover:shadow-xl transition duration-300 card-animate">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-orange-100 text-sm font-medium mb-1">Total Teknisi</p>
                            <p class="text-4xl font-bold mt-2">{{ $totalTeknisi }}</p>
                            <p class="text-orange-100 text-xs mt-2">Tenaga ahli</p>
                        </div>
                        <div class="bg-orange-400 bg-opacity-30 p-4 rounded-lg">
                            <i class="fas fa-user-cog text-4xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Cards Row 2 -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200 hover:shadow-lg transition duration-300">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-gray-800 flex items-center">
                            <i class="fas fa-calendar-alt text-green-600 mr-2"></i>
                            Pendapatan Bulan Ini
                        </h3>
                        <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">
                            {{ now()->format('F Y') }}
                        </span>
                    </div>
                    <p class="text-4xl font-bold text-green-600">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</p>
                    <div class="mt-4 flex items-center text-sm text-gray-600">
                        <i class="fas fa-chart-line mr-2 text-green-500"></i>
                        <span>Target tercapai untuk bulan ini</span>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200 hover:shadow-lg transition duration-300">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-gray-800 flex items-center">
                            <i class="fas fa-clock text-yellow-600 mr-2"></i>
                            Booking Pending
                        </h3>
                        <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-semibold">
                            Perlu Perhatian
                        </span>
                    </div>
                    <p class="text-4xl font-bold text-yellow-600">{{ $pendingBookings }}</p>
                    <div class="mt-4 flex items-center text-sm text-gray-600">
                        <i class="fas fa-exclamation-circle mr-2 text-yellow-500"></i>
                        <span>Menunggu konfirmasi</span>
                    </div>
                </div>
            </div>

            <!-- Chart Pendapatan -->
            <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200 mb-8">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-bold text-gray-800 flex items-center">
                        <i class="fas fa-chart-area text-blue-600 mr-2"></i>
                        Grafik Pendapatan
                    </h3>
                    <span class="text-sm text-gray-500">6 Bulan Terakhir</span>
                </div>
                <div style="height: 350px;">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>

            <!-- Top Services & Recent Bookings -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Top Services -->
                <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-bold text-gray-800 flex items-center">
                            <i class="fas fa-trophy text-amber-500 mr-2"></i>
                            Top 5 Jasa Terlaris
                        </h3>
                        <span class="px-3 py-1 bg-amber-100 text-amber-800 rounded-full text-xs font-semibold">
                            Best Seller
                        </span>
                    </div>
                    <div class="space-y-3">
                        @forelse($topServices as $index => $service)
                        <div class="flex items-center justify-between p-4 bg-gradient-to-r from-gray-50 to-white rounded-lg border border-gray-200 hover:shadow-md transition duration-200">
                            <div class="flex items-center space-x-4">
                                <div class="flex-shrink-0 w-10 h-10 flex items-center justify-center rounded-full font-bold text-white" 
                                     style="background: linear-gradient(135deg, {{ ['#3b82f6', '#10b981', '#f59e0b', '#8b5cf6', '#ef4444'][$index] }} 0%, {{ ['#1e40af', '#047857', '#d97706', '#6d28d9', '#b91c1c'][$index] }} 100%);">
                                    {{ $index + 1 }}
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800">{{ $service->name }}</p>
                                    <p class="text-sm text-gray-500 flex items-center">
                                        <i class="fas fa-shopping-cart mr-1"></i>
                                        {{ $service->bookings_count }} booking
                                    </p>
                                </div>
                            </div>
                            <span class="text-green-600 font-bold text-lg">Rp {{ number_format($service->price, 0, ',', '.') }}</span>
                        </div>
                        @empty
                        <div class="text-center py-8 text-gray-400">
                            <i class="fas fa-inbox text-4xl mb-2"></i>
                            <p>Belum ada data jasa</p>
                        </div>
                        @endforelse
                    </div>
                </div>

                <!-- Recent Bookings -->
                <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-bold text-gray-800 flex items-center">
                            <i class="fas fa-history text-blue-600 mr-2"></i>
                            Booking Terbaru
                        </h3>
                        <a href="{{ route('owner.bookings.index') }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium flex items-center">
                            Lihat Semua
                            <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                    <div class="space-y-3">
                        @forelse($recentBookings as $booking)
                        <div class="flex items-center justify-between p-4 bg-gradient-to-r from-gray-50 to-white rounded-lg border border-gray-200 hover:shadow-md transition duration-200">
                            <div class="flex items-center space-x-3">
                                <div class="flex-shrink-0 h-10 w-10 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center text-white font-bold">
                                    {{ strtoupper(substr($booking->user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800">{{ $booking->user->name }}</p>
                                    <p class="text-sm text-gray-500 flex items-center">
                                        <i class="fas fa-tools mr-1"></i>
                                        {{ $booking->service->name }}
                                    </p>
                                </div>
                            </div>
                            <div class="text-right">
                                @php
                                    $statusConfig = [
                                        'pending' => ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-800', 'border' => 'border-yellow-200', 'icon' => 'fa-clock'],
                                        'confirmed' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-800', 'border' => 'border-blue-200', 'icon' => 'fa-check'],
                                        'in_progress' => ['bg' => 'bg-purple-100', 'text' => 'text-purple-800', 'border' => 'border-purple-200', 'icon' => 'fa-spinner'],
                                        'completed' => ['bg' => 'bg-green-100', 'text' => 'text-green-800', 'border' => 'border-green-200', 'icon' => 'fa-check-circle'],
                                        'cancelled' => ['bg' => 'bg-red-100', 'text' => 'text-red-800', 'border' => 'border-red-200', 'icon' => 'fa-times-circle'],
                                    ];
                                    $config = $statusConfig[$booking->status] ?? ['bg' => 'bg-gray-100', 'text' => 'text-gray-800', 'border' => 'border-gray-200', 'icon' => 'fa-question'];
                                @endphp
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border {{ $config['bg'] }} {{ $config['text'] }} {{ $config['border'] }}">
                                    <i class="fas {{ $config['icon'] }} mr-1"></i>
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-8 text-gray-400">
                            <i class="fas fa-calendar-times text-4xl mb-2"></i>
                            <p>Belum ada booking terbaru</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Chart Pendapatan
        const ctx = document.getElementById('revenueChart').getContext('2d');
        const revenueChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode(array_column($monthlyData, 'month')) !!},
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: {!! json_encode(array_column($monthlyData, 'revenue')) !!},
                    borderColor: 'rgb(59, 130, 246)',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.4,
                    fill: true,
                    borderWidth: 3,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    pointBackgroundColor: 'rgb(59, 130, 246)',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            font: {
                                size: 12,
                                weight: 'bold'
                            },
                            padding: 15,
                            usePointStyle: true
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 12,
                        titleFont: {
                            size: 14,
                            weight: 'bold'
                        },
                        bodyFont: {
                            size: 13
                        },
                        borderColor: 'rgb(59, 130, 246)',
                        borderWidth: 1
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            },
                            font: {
                                size: 11
                            }
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: {
                                size: 11
                            }
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>