<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // TAMBAHKAN INI

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'todayBookings' => Booking::whereDate('booking_date', today())->count(),
            'pendingBookings' => Booking::where('status', 'pending')->count(),
            'activeTeknisi' => User::where('role', 'teknisi')->count(),
        ];

        // Data tambahan untuk Owner
        if (Auth::user()->role === 'owner') { // Ubah auth()->user() jadi Auth::user()
            $data['monthlyRevenue'] = Booking::whereMonth('booking_date', now()->month)
                ->whereYear('booking_date', now()->year)
                ->where('status', 'completed')
                ->sum('total_price');
        }

        return view('admin.dashboard', $data);
    }
}