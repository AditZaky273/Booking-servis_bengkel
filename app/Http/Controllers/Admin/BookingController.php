<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['user', 'service', 'teknisi']);

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $bookings = $query->orderBy('booking_date', 'desc')
                          ->orderBy('booking_time', 'desc')
                          ->paginate(20);

        return view('admin.bookings.index', compact('bookings'));
    }

    public function show($id)
    {
        $booking = Booking::with(['user', 'service', 'teknisi'])->findOrFail($id);
        $teknisis = User::where('role', 'teknisi')->get();

        return view('admin.bookings.show', compact('booking', 'teknisis'));
    }

    public function edit($id)
    {
        $booking = Booking::with(['user', 'service'])->findOrFail($id);
        $services = Service::where('is_active', 1)->get();
        $teknisis = User::where('role', 'teknisi')->get();

        return view('admin.bookings.edit', compact('booking', 'services', 'teknisis'));
    }

    public function update(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        $request->validate([
            'service_id' => 'required|exists:services,id',
            'teknisi_id' => 'nullable|exists:users,id',
            'booking_date' => 'required|date',
            'booking_time' => 'required',
            'vehicle_type' => 'required|string',
            'vehicle_brand' => 'required|string',
            'vehicle_plate' => 'required|string',
            'status' => 'required|in:pending,confirmed,in_progress,completed,cancelled',
            'notes' => 'nullable|string',
        ]);

        $service = Service::findOrFail($request->service_id);

        $booking->update([
            'service_id' => $request->service_id,
            'teknisi_id' => $request->teknisi_id,
            'booking_date' => $request->booking_date,
            'booking_time' => $request->booking_time,
            'vehicle_type' => $request->vehicle_type,
            'vehicle_brand' => $request->vehicle_brand,
            'vehicle_plate' => $request->vehicle_plate,
            'status' => $request->status,
            'notes' => $request->notes,
            'total_price' => $service->price,
        ]);

        return redirect()->route('admin.bookings.index')
            ->with('success', 'Booking berhasil diupdate!');
    }

    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);

        // Hapus file bukti pembayaran jika ada
        if ($booking->payment_proof) {
            Storage::disk('public')->delete($booking->payment_proof);
        }

        $booking->delete();

        return redirect()->route('admin.bookings.index')
            ->with('success', 'Booking berhasil dihapus!');
    }

    public function assignTeknisi(Request $request, $id)
    {
        $request->validate([
            'teknisi_id' => 'required|exists:users,id'
        ]);

        $booking = Booking::findOrFail($id);

        $booking->update([
            'teknisi_id' => $request->teknisi_id,
            'status' => 'confirmed'
        ]);

        return redirect()->back()->with('success', 'Teknisi berhasil ditugaskan!');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,in_progress,completed,cancelled'
        ]);

        $booking = Booking::findOrFail($id);
        
        $booking->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Status booking berhasil diupdate!');
    }
}