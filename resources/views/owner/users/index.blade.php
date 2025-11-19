<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola User - ServisADZ03</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        html, body {
            height: 100%;
            margin: 0;
        }
        .full-height-container {
            min-height: calc(100vh - 64px);
        }
        .sidebar-full {
            min-height: calc(100vh - 64px);
            background: white;
        }
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .alert-animate {
            animation: slideIn 0.3s ease-out;
        }
        .table-hover:hover {
            background-color: #f9fafb;
            transition: background-color 0.2s;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100">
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

    <div class="flex full-height-container">
        <!-- Sidebar -->
        <aside class="w-64 shadow-lg sidebar-full border-r border-gray-200">
            <nav class="mt-6">
                <div class="px-6 py-3 text-xs font-bold text-gray-400 uppercase tracking-wider">
                    Owner Menu
                </div>
                <a href="{{ route('owner.dashboard') }}" class="flex items-center px-6 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition duration-200 border-l-4 border-transparent hover:border-blue-600">
                    <i class="fas fa-chart-line w-5"></i>
                    <span class="ml-3">Dashboard Owner</span>
                </a>
                <a href="{{ route('owner.reports.index') }}" class="flex items-center px-6 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition duration-200 border-l-4 border-transparent hover:border-blue-600">
                    <i class="fas fa-file-invoice-dollar w-5"></i>
                    <span class="ml-3">Laporan Pendapatan</span>
                </a>
                <a href="{{ route('owner.users.index') }}" class="flex items-center px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white font-semibold border-l-4 border-blue-700 shadow-md">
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
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h2 class="text-4xl font-bold text-gray-800 mb-2">Kelola User</h2>
                    <p class="text-gray-600">Manajemen pengguna sistem ServisADZ03</p>
                </div>
                <a href="{{ route('owner.users.create') }}" class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white px-6 py-3 rounded-lg font-semibold shadow-lg hover:shadow-xl transition duration-200 flex items-center space-x-2">
                    <i class="fas fa-user-plus"></i>
                    <span>Tambah User</span>
                </a>
            </div>

            <!-- Alert Messages -->
            @if(session('success'))
                <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-6 shadow-md alert-animate">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-green-500 text-xl mr-3"></i>
                        <div>
                            <p class="font-semibold">Berhasil!</p>
                            <p class="text-sm">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6 shadow-md alert-animate">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle text-red-500 text-xl mr-3"></i>
                        <div>
                            <p class="font-semibold">Error!</p>
                            <p class="text-sm">{{ session('error') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-blue-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Total User</p>
                            <p class="text-2xl font-bold text-gray-800 mt-1">{{ $users->total() }}</p>
                        </div>
                        <div class="bg-blue-100 p-3 rounded-lg">
                            <i class="fas fa-users text-blue-600 text-2xl"></i>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-green-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">User Aktif</p>
                            <p class="text-2xl font-bold text-gray-800 mt-1">{{ $users->where('is_active', 1)->count() }}</p>
                        </div>
                        <div class="bg-green-100 p-3 rounded-lg">
                            <i class="fas fa-user-check text-green-600 text-2xl"></i>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-purple-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Teknisi</p>
                            <p class="text-2xl font-bold text-gray-800 mt-1">{{ $users->where('role', 'teknisi')->count() }}</p>
                        </div>
                        <div class="bg-purple-100 p-3 rounded-lg">
                            <i class="fas fa-user-cog text-purple-600 text-2xl"></i>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-orange-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Customer</p>
                            <p class="text-2xl font-bold text-gray-800 mt-1">{{ $users->where('role', 'customer')->count() }}</p>
                        </div>
                        <div class="bg-orange-100 p-3 rounded-lg">
                            <i class="fas fa-user text-orange-600 text-2xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter & Search -->
            <div class="bg-white p-6 rounded-xl shadow-md mb-6 border border-gray-200">
                <form method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4">
                    <div class="md:col-span-5">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-search mr-1"></i> Pencarian
                        </label>
                        <input type="text" 
                               name="search" 
                               value="{{ request('search') }}"
                               placeholder="Cari nama, email, atau telepon..." 
                               class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                    </div>
                    
                    <div class="md:col-span-3">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-filter mr-1"></i> Filter Role
                        </label>
                        <select name="role" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                            <option value="">Semua Role</option>
                            <option value="customer" {{ request('role') == 'customer' ? 'selected' : '' }}>Customer</option>
                            <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="teknisi" {{ request('role') == 'teknisi' ? 'selected' : '' }}>Teknisi</option>
                            <option value="owner" {{ request('role') == 'owner' ? 'selected' : '' }}>Owner</option>
                        </select>
                    </div>
                    
                    <div class="md:col-span-4 flex items-end space-x-2">
                        <button type="submit" class="flex-1 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white px-6 py-2.5 rounded-lg font-semibold shadow-md hover:shadow-lg transition duration-200 flex items-center justify-center space-x-2">
                            <i class="fas fa-search"></i>
                            <span>Cari</span>
                        </button>
                        
                        @if(request('search') || request('role'))
                            <a href="{{ route('owner.users.index') }}" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-2.5 rounded-lg font-semibold transition duration-200 flex items-center justify-center space-x-2">
                                <i class="fas fa-redo"></i>
                                <span>Reset</span>
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Users Table -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-200">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">
                                    <i class="fas fa-hashtag mr-1"></i> ID
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">
                                    <i class="fas fa-user mr-1"></i> Nama
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">
                                    <i class="fas fa-envelope mr-1"></i> Email
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">
                                    <i class="fas fa-phone mr-1"></i> Telepon
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">
                                    <i class="fas fa-user-tag mr-1"></i> Role
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">
                                    <i class="fas fa-certificate mr-1"></i> Spesialisasi
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">
                                    <i class="fas fa-toggle-on mr-1"></i> Status
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">
                                    <i class="fas fa-cog mr-1"></i> Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($users as $user)
                            <tr class="table-hover">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm font-bold text-gray-900">{{ $user->id }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <div class="h-10 w-10 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center text-white font-bold">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-semibold text-gray-900">{{ $user->name }}</div>
                                            @if($user->id == auth()->id())
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">
                                                    <i class="fas fa-star mr-1"></i> Anda
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $user->email }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $user->phone }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $roleColors = [
                                            'customer' => 'bg-blue-100 text-blue-800 border-blue-200',
                                            'admin' => 'bg-green-100 text-green-800 border-green-200',
                                            'teknisi' => 'bg-purple-100 text-purple-800 border-purple-200',
                                            'owner' => 'bg-red-100 text-red-800 border-red-200',
                                        ];
                                        $roleIcons = [
                                            'customer' => 'fa-user',
                                            'admin' => 'fa-user-shield',
                                            'teknisi' => 'fa-user-cog',
                                            'owner' => 'fa-crown',
                                        ];
                                        $roleLabels = [
                                            'customer' => 'Customer',
                                            'admin' => 'Admin',
                                            'teknisi' => 'Teknisi',
                                            'owner' => 'Owner',
                                        ];
                                    @endphp
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border {{ $roleColors[$user->role] ?? 'bg-gray-100' }}">
                                        <i class="fas {{ $roleIcons[$user->role] ?? 'fa-user' }} mr-1"></i>
                                        {{ $roleLabels[$user->role] ?? ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    @if($user->specialization)
                                        <span class="text-sm text-gray-900 inline-flex items-center">
                                            <i class="fas fa-certificate text-purple-500 mr-1"></i>
                                            {{ $user->specialization }}
                                        </span>
                                    @else
                                        <span class="text-gray-400 text-sm">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($user->is_active)
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800 border border-green-200">
                                            <i class="fas fa-check-circle mr-1"></i> Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800 border border-red-200">
                                            <i class="fas fa-times-circle mr-1"></i> Nonaktif
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <div class="flex items-center space-x-3">
                                        <a href="{{ route('owner.users.edit', $user->id) }}" 
                                           class="text-blue-600 hover:text-blue-800 font-medium inline-flex items-center transition duration-200">
                                            <i class="fas fa-edit mr-1"></i> Edit
                                        </a>
                                        
                                        @if($user->id != auth()->id())
                                            <form action="{{ route('owner.users.toggle-status', $user->id) }}" 
                                                  method="POST" 
                                                  class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" 
                                                        class="text-amber-600 hover:text-amber-800 font-medium inline-flex items-center transition duration-200">
                                                    <i class="fas fa-toggle-{{ $user->is_active ? 'off' : 'on' }} mr-1"></i>
                                                    {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                                </button>
                                            </form>
                                            
                                            <form action="{{ route('owner.users.destroy', $user->id) }}" 
                                                  method="POST" 
                                                  class="inline"
                                                  onsubmit="return confirm('⚠️ Yakin ingin menghapus user {{ $user->name }}? Tindakan ini tidak dapat dibatalkan!')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="text-red-600 hover:text-red-800 font-medium inline-flex items-center transition duration-200">
                                                    <i class="fas fa-trash mr-1"></i> Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <i class="fas fa-users-slash text-6xl text-gray-300 mb-4"></i>
                                        <p class="text-gray-500 text-lg font-medium">Tidak ada user ditemukan</p>
                                        <p class="text-gray-400 text-sm mt-1">Coba ubah filter atau tambah user baru</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            <div class="mt-6">
                {{ $users->links() }}
            </div>
        </main>
    </div>

    <script>
        // Auto hide alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert-animate');
            alerts.forEach(alert => {
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-10px)';
                alert.style.transition = 'all 0.3s ease-out';
                setTimeout(() => alert.remove(), 300);
            });
        }, 5000);
    </script>
</body>
</html>