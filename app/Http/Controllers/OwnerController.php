<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\User;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OwnerController extends Controller
{
    public function dashboard()
    {
        // Statistik Umum
        $totalBookings = Booking::count();
        $totalRevenue = Booking::where('status', 'completed')->sum('total_price');
        $totalCustomers = User::where('role', 'customer')->count();
        $totalTeknisi = User::where('role', 'teknisi')->count();

        // Pendapatan Bulan Ini
        $monthlyRevenue = Booking::whereMonth('booking_date', now()->month)
            ->whereYear('booking_date', now()->year)
            ->where('status', 'completed')
            ->sum('total_price');

        // Booking Pending
        $pendingBookings = Booking::where('status', 'pending')->count();

        // Top Services (5 jasa terlaris)
        $topServices = Service::withCount(['bookings' => function($query) {
            $query->where('status', 'completed');
        }])
        ->orderBy('bookings_count', 'desc')
        ->take(5)
        ->get();

        // Recent Bookings
        $recentBookings = Booking::with(['user', 'service', 'teknisi'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Pendapatan per Bulan (6 bulan terakhir)
        $monthlyData = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $revenue = Booking::whereMonth('booking_date', $date->month)
                ->whereYear('booking_date', $date->year)
                ->where('status', 'completed')
                ->sum('total_price');
            
            $monthlyData[] = [
                'month' => $date->format('M Y'),
                'revenue' => $revenue
            ];
        }

        return view('owner.dashboard', compact(
            'totalBookings',
            'totalRevenue',
            'totalCustomers',
            'totalTeknisi',
            'monthlyRevenue',
            'pendingBookings',
            'topServices',
            'recentBookings',
            'monthlyData'
        ));
    }

    public function users()
    {
        $users = User::paginate(20);
        return view('owner.users', compact('users'));
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'Tidak dapat menghapus akun sendiri');
        }

        $user->delete();

        return redirect()->route('owner.users')->with('success', 'User berhasil dihapus');
    }

    public function reports()
    {
        return redirect()->route('owner.reports.index');
    }
}