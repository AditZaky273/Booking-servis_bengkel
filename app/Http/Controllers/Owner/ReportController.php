<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);

        // Pendapatan Total
        $totalRevenue = Booking::where('status', 'completed')->sum('total_price');

        // Pendapatan per bulan
        $monthlyRevenue = Booking::whereMonth('booking_date', $month)
            ->whereYear('booking_date', $year)
            ->where('status', 'completed')
            ->sum('total_price');

        // Total Booking Completed
        $totalCompleted = Booking::whereMonth('booking_date', $month)
            ->whereYear('booking_date', $year)
            ->where('status', 'completed')
            ->count();

        // Pendapatan per jasa
        $revenueByService = Booking::select('service_id', DB::raw('SUM(total_price) as total'), DB::raw('COUNT(*) as count'))
            ->with('service')
            ->whereMonth('booking_date', $month)
            ->whereYear('booking_date', $year)
            ->where('status', 'completed')
            ->groupBy('service_id')
            ->orderBy('total', 'desc')
            ->get();

        // Jumlah booking per status
        $bookingsByStatus = Booking::select('status', DB::raw('COUNT(*) as count'))
            ->whereMonth('booking_date', $month)
            ->whereYear('booking_date', $year)
            ->groupBy('status')
            ->get()
            ->pluck('count', 'status');

        // Teknisi terbaik (berdasarkan jumlah booking completed)
        $topTeknisi = Booking::select('teknisi_id', DB::raw('COUNT(*) as total_jobs'), DB::raw('SUM(total_price) as total_revenue'))
            ->with('teknisi')
            ->whereMonth('booking_date', $month)
            ->whereYear('booking_date', $year)
            ->where('status', 'completed')
            ->whereNotNull('teknisi_id')
            ->groupBy('teknisi_id')
            ->orderBy('total_jobs', 'desc')
            ->limit(10)
            ->get();

        // Pendapatan harian dalam bulan ini
        $dailyRevenue = Booking::select(
                DB::raw('DATE(booking_date) as date'),
                DB::raw('SUM(total_price) as revenue'),
                DB::raw('COUNT(*) as bookings')
            )
            ->whereMonth('booking_date', $month)
            ->whereYear('booking_date', $year)
            ->where('status', 'completed')
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        // Customer paling aktif
        $topCustomers = Booking::select('user_id', DB::raw('COUNT(*) as total_bookings'), DB::raw('SUM(total_price) as total_spent'))
            ->with('user')
            ->whereMonth('booking_date', $month)
            ->whereYear('booking_date', $year)
            ->where('status', 'completed')
            ->groupBy('user_id')
            ->orderBy('total_bookings', 'desc')
            ->limit(10)
            ->get();

        return view('owner.reports.index', compact(
            'totalRevenue',
            'monthlyRevenue',
            'totalCompleted',
            'revenueByService',
            'bookingsByStatus',
            'topTeknisi',
            'dailyRevenue',
            'topCustomers',
            'month',
            'year'
        ));
    }
}