<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - ServisADZ03</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
            <!-- Breadcrumb -->
            <div class="mb-6">
                <a href="{{ route('owner.users.index') }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium transition duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali ke Daftar User
                </a>
            </div>

            <!-- Header -->
            <div class="mb-8">
                <div class="flex items-center space-x-3 mb-2">
                    <i class="fas fa-user-edit text-3xl text-blue-600"></i>
                    <h2 class="text-4xl font-bold text-gray-800">Edit User</h2>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="text-gray-600">Mengedit data untuk:</span>
                    <span class="font-semibold text-blue-600">{{ $user->name }}</span>
                    <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-medium">
                        {{ ucfirst($user->role) }}
                    </span>
                </div>
            </div>

            <!-- Form Card -->
            <div class="bg-white p-8 rounded-2xl shadow-xl max-w-4xl border border-gray-200">
                <form action="{{ route('owner.users.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Nama -->
                        <div class="form-group">
                            <label class="block text-gray-700 font-semibold mb-2 flex items-center">
                                <i class="fas fa-user text-blue-600 mr-2"></i>
                                Nama Lengkap <span class="text-red-500 ml-1">*</span>
                            </label>
                            <input type="text" 
                                   name="name" 
                                   value="{{ old('name', $user->name) }}"
                                   placeholder="Masukkan nama lengkap"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 @error('name') border-red-500 @enderror" 
                                   required>
                            @error('name')
                                <p class="text-red-500 text-sm mt-2 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="form-group">
                            <label class="block text-gray-700 font-semibold mb-2 flex items-center">
                                <i class="fas fa-envelope text-blue-600 mr-2"></i>
                                Email <span class="text-red-500 ml-1">*</span>
                            </label>
                            <input type="email" 
                                   name="email" 
                                   value="{{ old('email', $user->email) }}"
                                   placeholder="user@example.com"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 @error('email') border-red-500 @enderror" 
                                   required>
                            @error('email')
                                <p class="text-red-500 text-sm mt-2 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div class="form-group">
                            <label class="block text-gray-700 font-semibold mb-2 flex items-center">
                                <i class="fas fa-lock text-blue-600 mr-2"></i>
                                Password Baru
                                <span class="ml-2 text-xs text-gray-500 font-normal">(Opsional)</span>
                            </label>
                            <div class="relative">
                                <input type="password" 
                                       name="password" 
                                       id="password"
                                       placeholder="Kosongkan jika tidak ingin mengubah"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-3 pr-10 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 @error('password') border-red-500 @enderror">
                                <button type="button" onclick="togglePassword()" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700">
                                    <i class="fas fa-eye" id="toggleIcon"></i>
                                </button>
                            </div>
                            @error('password')
                                <p class="text-red-500 text-sm mt-2 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                            <p class="text-gray-500 text-xs mt-2 flex items-center">
                                <i class="fas fa-info-circle mr-1"></i>
                                Kosongkan jika tidak ingin mengubah password
                            </p>
                        </div>

                        <!-- Telepon -->
                        <div class="form-group">
                            <label class="block text-gray-700 font-semibold mb-2 flex items-center">
                                <i class="fas fa-phone text-blue-600 mr-2"></i>
                                Nomor Telepon <span class="text-red-500 ml-1">*</span>
                            </label>
                            <input type="text" 
                                   name="phone" 
                                   value="{{ old('phone', $user->phone) }}"
                                   placeholder="08xxxxxxxxxx"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 @error('phone') border-red-500 @enderror" 
                                   required>
                            @error('phone')
                                <p class="text-red-500 text-sm mt-2 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Role -->
                        <div class="form-group">
                            <label class="block text-gray-700 font-semibold mb-2 flex items-center">
                                <i class="fas fa-user-tag text-blue-600 mr-2"></i>
                                Role <span class="text-red-500 ml-1">*</span>
                            </label>
                            <select name="role" 
                                    id="roleSelect"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 @error('role') border-red-500 @enderror" 
                                    required>
                                <option value="customer" {{ old('role', $user->role) == 'customer' ? 'selected' : '' }}>Customer</option>
                                <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                                <option value="teknisi" {{ old('role', $user->role) == 'teknisi' ? 'selected' : '' }}>Teknisi</option>
                                <option value="owner" {{ old('role', $user->role) == 'owner' ? 'selected' : '' }}>Owner</option>
                            </select>
                            @error('role')
                                <p class="text-red-500 text-sm mt-2 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Spesialisasi (hanya muncul jika role = teknisi) -->
                        <div id="specializationField" class="form-group md:col-span-2" style="display: {{ old('role', $user->role) == 'teknisi' ? 'block' : 'none' }};">
                            <div class="bg-blue-50 p-6 rounded-lg border border-blue-200">
                                <label class="block text-gray-700 font-semibold mb-2 flex items-center">
                                    <i class="fas fa-certificate text-blue-600 mr-2"></i>
                                    Spesialisasi Teknisi
                                </label>
                                <input type="text" 
                                       name="specialization" 
                                       value="{{ old('specialization', $user->specialization) }}"
                                       placeholder="Contoh: Mesin Motor, Body Repair, Kelistrikan"
                                       class="w-full border border-blue-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 bg-white">
                                <p class="text-gray-600 text-sm mt-2 flex items-center">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Masukkan keahlian khusus teknisi (opsional)
                                </p>
                            </div>
                        </div>

                        <!-- Status Aktif -->
                        <div class="md:col-span-2">
                            <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
                                <label class="flex items-center cursor-pointer group">
                                    <div class="relative">
                                        <input type="checkbox" 
                                               name="is_active" 
                                               value="1"
                                               id="statusToggle"
                                               {{ old('is_active', $user->is_active) ? 'checked' : '' }}
                                               class="sr-only">
                                        <div class="toggle-bg w-14 h-7 bg-gray-300 rounded-full shadow-inner transition-colors duration-200"></div>
                                        <div class="toggle-dot absolute left-1 top-1 bg-white w-5 h-5 rounded-full shadow transition-transform duration-200"></div>
                                    </div>
                                    <div class="ml-4">
                                        <span class="text-gray-700 font-semibold flex items-center">
                                            <i class="fas fa-power-off text-blue-600 mr-2"></i>
                                            Status User
                                        </span>
                                        <p class="text-sm text-gray-500 mt-1">
                                            <span id="statusText">{{ $user->is_active ? 'User saat ini aktif' : 'User saat ini nonaktif' }}</span>
                                        </p>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-4 mt-8 pt-6 border-t border-gray-200">
                        <button type="submit" 
                                class="flex-1 sm:flex-none bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold px-8 py-3 rounded-lg transition duration-200 shadow-md hover:shadow-lg flex items-center justify-center space-x-2">
                            <i class="fas fa-save"></i>
                            <span>Update User</span>
                        </button>
                        <a href="{{ route('owner.users.index') }}" 
                           class="flex-1 sm:flex-none bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold px-8 py-3 rounded-lg transition duration-200 flex items-center justify-center space-x-2">
                            <i class="fas fa-times"></i>
                            <span>Batal</span>
                        </a>
                    </div>
                </form>
            </div>

            <!-- Info Box -->
            <div class="mt-6 max-w-4xl">
                <div class="bg-amber-50 border-l-4 border-amber-500 p-4 rounded-lg">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-triangle text-amber-500 text-xl"></i>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-semibold text-amber-800">Perhatian</h3>
                            <p class="text-sm text-amber-700 mt-1">
                                Perubahan data user akan langsung berlaku. Pastikan semua informasi sudah benar sebelum menyimpan.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <style>
        #statusToggle:checked ~ .toggle-bg {
            background-color: #3b82f6;
        }
        #statusToggle:checked ~ .toggle-dot {
            transform: translateX(1.75rem);
        }
    </style>

    <script>
        // Show/hide specialization field based on role
        const roleSelect = document.getElementById('roleSelect');
        const specializationField = document.getElementById('specializationField');

        roleSelect.addEventListener('change', function() {
            if (this.value === 'teknisi') {
                specializationField.style.display = 'block';
                setTimeout(() => {
                    specializationField.style.opacity = '1';
                }, 10);
            } else {
                specializationField.style.opacity = '0';
                setTimeout(() => {
                    specializationField.style.display = 'none';
                }, 200);
            }
        });

        // Toggle password visibility
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        // Status toggle text update
        const statusToggle = document.getElementById('statusToggle');
        const statusText = document.getElementById('statusText');

        statusToggle.addEventListener('change', function() {
            if (this.checked) {
                statusText.textContent = 'User akan diaktifkan';
            } else {
                statusText.textContent = 'User akan dinonaktifkan';
            }
        });

        // Add smooth transitions
        specializationField.style.transition = 'opacity 0.3s ease-in-out';
    </script>
</body>
</html>