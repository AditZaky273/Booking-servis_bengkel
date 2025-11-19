<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use App\Models\Technician;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $pendingBookings = Booking::where('status', 'pending')->count();
        $confirmedBookings = Booking::where('status', 'confirmed')->count();
        $completedBookings = Booking::where('status', 'completed')->count();
        $totalServices = Service::count();
        $totalTechnicians = Technician::count();

        $recentBookings = Booking::with(['user', 'service'])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'pendingBookings',
            'confirmedBookings',
            'completedBookings',
            'totalServices',
            'totalTechnicians',
            'recentBookings'
        ));
    }

    public function bookings()
    {
        $bookings = Booking::with(['user', 'service', 'technician'])
            ->latest()
            ->paginate(15);

        return view('admin.bookings', compact('bookings'));
    }

    public function updateBookingStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,completed,cancelled',
            'technician_id' => 'nullable|exists:technicians,id',
        ]);

        $booking = Booking::findOrFail($id);
        $booking->status = $request->status;
        
        if ($request->technician_id) {
            $booking->technician_id = $request->technician_id;
        }
        
        $booking->save();

        return back()->with('success', 'Status booking berhasil diupdate!');
    }
}