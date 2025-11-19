<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pendapatan - ServisADZ03</title>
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
                <a href="{{ route('owner.dashboard') }}" class="flex items-center px-6 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition duration-200 border-l-4 border-transparent hover:border-blue-600">
                    <i class="fas fa-chart-line w-5"></i>
                    <span class="ml-3">Dashboard Owner</span>
                </a>
                <a href="{{ route('owner.reports.index') }}" class="flex items-center px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white font-semibold border-l-4 border-blue-700 shadow-md">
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
            <!-- Header with Filter -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 space-y-4 md:space-y-0">
                <div>
                    <h2 class="text-4xl font-bold text-gray-800 mb-2">Laporan Pendapatan</h2>
                    <p class="text-gray-600">Analisis keuangan dan performa bisnis</p>
                </div>
                
                <!-- Filter Bulan/Tahun -->
                <form method="GET" class="flex items-center space-x-3 bg-white p-4 rounded-xl shadow-md border border-gray-200">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">
                            <i class="fas fa-calendar-alt mr-1"></i> Bulan
                        </label>
                        <select name="month" class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            @for($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                                    {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                                </option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">
                            <i class="fas fa-calendar mr-1"></i> Tahun
                        </label>
                        <select name="year" class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                                <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="pt-6">
                        <button type="submit" class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white px-6 py-2 rounded-lg font-semibold shadow-md hover:shadow-lg transition duration-200 flex items-center space-x-2">
                            <i class="fas fa-filter"></i>
                            <span>Filter</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-gradient-to-br from-green-500 to-green-600 text-white p-6 rounded-xl shadow-lg hover:shadow-xl transition duration-300 card-animate">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-green-100 text-sm font-medium mb-1">Pendapatan Bulan Ini</p>
                            <p class="text-3xl font-bold mt-2">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</p>
                            <p class="text-green-100 text-xs mt-2">{{ date('F Y', mktime(0, 0, 0, $month, 1, $year)) }}</p>
                        </div>
                        <div class="bg-green-400 bg-opacity-30 p-4 rounded-lg">
                            <i class="fas fa-calendar-check text-4xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white p-6 rounded-xl shadow-lg hover:shadow-xl transition duration-300 card-animate">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-blue-100 text-sm font-medium mb-1">Total Pendapatan</p>
                            <p class="text-3xl font-bold mt-2">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
                            <p class="text-blue-100 text-xs mt-2">Semua waktu</p>
                        </div>
                        <div class="bg-blue-400 bg-opacity-30 p-4 rounded-lg">
                            <i class="fas fa-money-bill-wave text-4xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-purple-500 to-purple-600 text-white p-6 rounded-xl shadow-lg hover:shadow-xl transition duration-300 card-animate">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-purple-100 text-sm font-medium mb-1">Booking Selesai</p>
                            <p class="text-3xl font-bold mt-2">{{ $totalCompleted }}</p>
                            <p class="text-purple-100 text-xs mt-2">Bulan ini</p>
                        </div>
                        <div class="bg-purple-400 bg-opacity-30 p-4 rounded-lg">
                            <i class="fas fa-check-circle text-4xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Grafik Pendapatan Harian -->
            <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200 mb-8">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-bold text-gray-800 flex items-center">
                        <i class="fas fa-chart-bar text-blue-600 mr-2"></i>
                        Grafik Pendapatan Harian
                    </h3>
                    <span class="text-sm text-gray-500">{{ date('F Y', mktime(0, 0, 0, $month, 1, $year)) }}</span>
                </div>
                <div style="height: 350px;">
                    <canvas id="dailyRevenueChart"></canvas>
                </div>
            </div>

            <!-- 2 Kolom: Pendapatan per Jasa & Status Booking -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- Pendapatan per Jasa -->
                <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200">
                    <h3 class="text-lg font-bold text-gray-800 flex items-center mb-6">
                        <i class="fas fa-tools text-blue-600 mr-2"></i>
                        Pendapatan per Jasa
                    </h3>
                    <div class="space-y-3">
                        @forelse($revenueByService as $item)
                        <div class="flex justify-between items-center p-4 bg-gradient-to-r from-gray-50 to-white rounded-lg border border-gray-200 hover:shadow-md transition duration-200">
                            <div>
                                <p class="font-semibold text-gray-800">{{ $item->service->name }}</p>
                                <p class="text-sm text-gray-500 flex items-center mt-1">
                                    <i class="fas fa-shopping-cart mr-1"></i>
                                    {{ $item->count }} booking
                                </p>
                            </div>
                            <span class="text-green-600 font-bold text-lg">Rp {{ number_format($item->total, 0, ',', '.') }}</span>
                        </div>
                        @empty
                        <div class="text-center py-8 text-gray-400">
                            <i class="fas fa-inbox text-4xl mb-2"></i>
                            <p>Tidak ada data untuk periode ini</p>
                        </div>
                        @endforelse
                    </div>
                </div>

                <!-- Status Booking -->
                <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200">
                    <h3 class="text-lg font-bold text-gray-800 flex items-center mb-6">
                        <i class="fas fa-list-check text-blue-600 mr-2"></i>
                        Status Booking
                    </h3>
                    <div class="space-y-3">
                        @php
                            $statusLabels = [
                                'pending' => 'Pending',
                                'confirmed' => 'Dikonfirmasi',
                                'in_progress' => 'Sedang Dikerjakan',
                                'completed' => 'Selesai',
                                'cancelled' => 'Dibatalkan',
                            ];
                            $statusColors = [
                                'pending' => ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-800', 'border' => 'border-yellow-200', 'icon' => 'fa-clock'],
                                'confirmed' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-800', 'border' => 'border-blue-200', 'icon' => 'fa-check'],
                                'in_progress' => ['bg' => 'bg-purple-100', 'text' => 'text-purple-800', 'border' => 'border-purple-200', 'icon' => 'fa-spinner'],
                                'completed' => ['bg' => 'bg-green-100', 'text' => 'text-green-800', 'border' => 'border-green-200', 'icon' => 'fa-check-circle'],
                                'cancelled' => ['bg' => 'bg-red-100', 'text' => 'text-red-800', 'border' => 'border-red-200', 'icon' => 'fa-times-circle'],
                            ];
                        @endphp
                        @foreach($statusLabels as $key => $label)
                        <div class="flex justify-between items-center p-4 bg-gradient-to-r from-gray-50 to-white rounded-lg border border-gray-200">
                            <span class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-semibold border {{ $statusColors[$key]['bg'] }} {{ $statusColors[$key]['text'] }} {{ $statusColors[$key]['border'] }}">
                                <i class="fas {{ $statusColors[$key]['icon'] }} mr-2"></i>
                                {{ $label }}
                            </span>
                            <span class="text-2xl font-bold text-gray-800">{{ $bookingsByStatus[$key] ?? 0 }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Top Teknisi & Top Customer -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Top Teknisi -->
                <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-bold text-gray-800 flex items-center">
                            <i class="fas fa-star text-amber-500 mr-2"></i>
                            Top 10 Teknisi Terbaik
                        </h3>
                        <span class="px-3 py-1 bg-amber-100 text-amber-800 rounded-full text-xs font-semibold">
                            <i class="fas fa-trophy mr-1"></i> MVP
                        </span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-gray-600 uppercase">
                                        <i class="fas fa-hashtag mr-1"></i> #
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-gray-600 uppercase">
                                        <i class="fas fa-user mr-1"></i> Nama
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-gray-600 uppercase">
                                        <i class="fas fa-briefcase mr-1"></i> Jobs
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-gray-600 uppercase">
                                        <i class="fas fa-money-bill mr-1"></i> Revenue
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($topTeknisi as $index => $item)
                                <tr class="hover:bg-gray-50 transition duration-200">
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full font-bold text-white text-sm" 
                                              style="background: linear-gradient(135deg, {{ ['#3b82f6', '#10b981', '#f59e0b', '#8b5cf6', '#ef4444', '#06b6d4', '#ec4899', '#14b8a6', '#f97316', '#6366f1'][$index % 10] }} 0%, {{ ['#1e40af', '#047857', '#d97706', '#6d28d9', '#b91c1c', '#0891b2', '#be185d', '#0f766e', '#c2410c', '#4338ca'][$index % 10] }} 100%);">
                                            {{ $index + 1 }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 font-medium text-gray-800">{{ $item->teknisi->name }}</td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center px-2 py-1 bg-blue-100 text-blue-800 rounded text-sm font-semibold">
                                            {{ $item->total_jobs }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-green-600 font-bold">
                                        Rp {{ number_format($item->total_revenue, 0, ',', '.') }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-8 text-center text-gray-400">
                                        <i class="fas fa-user-slash text-3xl mb-2"></i>
                                        <p>Tidak ada data teknisi</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Top Customer -->
                <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-bold text-gray-800 flex items-center">
                            <i class="fas fa-crown text-amber-500 mr-2"></i>
                            Top 10 Customer
                        </h3>
                        <span class="px-3 py-1 bg-purple-100 text-purple-800 rounded-full text-xs font-semibold">
                            <i class="fas fa-heart mr-1"></i> VIP
                        </span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-gray-600 uppercase">
                                        <i class="fas fa-hashtag mr-1"></i> #
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-gray-600 uppercase">
                                        <i class="fas fa-user mr-1"></i> Nama
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-gray-600 uppercase">
                                        <i class="fas fa-shopping-bag mr-1"></i> Booking
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-gray-600 uppercase">
                                        <i class="fas fa-wallet mr-1"></i> Total
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($topCustomers as $index => $item)
                                <tr class="hover:bg-gray-50 transition duration-200">
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full font-bold text-white text-sm" 
                                              style="background: linear-gradient(135deg, {{ ['#8b5cf6', '#ec4899', '#f59e0b', '#10b981', '#3b82f6', '#ef4444', '#06b6d4', '#14b8a6', '#f97316', '#6366f1'][$index % 10] }} 0%, {{ ['#6d28d9', '#be185d', '#d97706', '#047857', '#1e40af', '#b91c1c', '#0891b2', '#0f766e', '#c2410c', '#4338ca'][$index % 10] }} 100%);">
                                            {{ $index + 1 }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 font-medium text-gray-800">{{ $item->user->name }}</td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center px-2 py-1 bg-purple-100 text-purple-800 rounded text-sm font-semibold">
                                            {{ $item->total_bookings }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-green-600 font-bold">
                                        Rp {{ number_format($item->total_spent, 0, ',', '.') }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-8 text-center text-gray-400">
                                        <i class="fas fa-user-slash text-3xl mb-2"></i>
                                        <p>Tidak ada data customer</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Chart Pendapatan Harian
        const ctx = document.getElementById('dailyRevenueChart').getContext('2d');
        const dailyChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($dailyRevenue->pluck('date')->map(fn($date) => date('d M', strtotime($date)))) !!},
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: {!! json_encode($dailyRevenue->pluck('revenue')) !!},
                    backgroundColor: 'rgba(59, 130, 246, 0.6)',
                    borderColor: 'rgb(59, 130, 246)',
                    borderWidth: 2,
                    borderRadius: 6,
                    hoverBackgroundColor: 'rgba(37, 99, 235, 0.8)'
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