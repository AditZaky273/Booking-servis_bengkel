<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Service;

class CustomerController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();
        
        // Get all bookings for the user
        $bookings = Booking::where('user_id', $user->id)
                           ->with(['service', 'teknisi'])
                           ->orderBy('created_at', 'desc')
                           ->get();
        
        // Calculate statistics
        $totalBookings = $bookings->count();
        $pendingBookings = $bookings->where('status', 'pending')->count();
        $inProgressBookings = $bookings->whereIn('status', ['confirmed', 'in_progress'])->count();
        $completedBookings = $bookings->where('status', 'completed')->count();
        
        // Get recent bookings (last 5)
        $recentBookings = $bookings->take(5);
        
        return view('customer.dashboard', compact(
            'totalBookings',
            'pendingBookings',
            'inProgressBookings',
            'completedBookings',
            'recentBookings'
        ));
    }

    public function services()
    {
        $services = Service::where('is_active', true)->get();
        return view('customer.services', compact('services'));
    }

    public function showBookingForm(Service $service)
    {
        return view('customer.booking-form', compact('service'));
    }

    public function myBookings()
    {
        $bookings = Booking::where('user_id', auth()->id())
                          ->with(['service', 'teknisi'])
                          ->orderBy('created_at', 'desc')
                          ->paginate(10);
        
        return view('customer.my-bookings', compact('bookings'));
    }
}