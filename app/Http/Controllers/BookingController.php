<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage; // TAMBAHKAN INI

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'booking_date' => 'required|date|after_or_equal:today',
            'booking_time' => 'required',
            'vehicle_type' => 'required|string',
            'vehicle_brand' => 'required|string',
            'vehicle_plate' => 'required|string',
            'notes' => 'nullable|string',
            'payment_method' => 'required|string',
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $service = Service::findOrFail($request->service_id);

        // Upload payment proof
        $paymentProofPath = null;
        if ($request->hasFile('payment_proof')) {
            $paymentProofPath = $request->file('payment_proof')->store('payment_proofs', 'public');
        }

        Booking::create([
            'user_id' => Auth::id(),
            'service_id' => $request->service_id,
            'booking_date' => $request->booking_date,
            'booking_time' => $request->booking_time,
            'vehicle_type' => $request->vehicle_type,
            'vehicle_brand' => $request->vehicle_brand,
            'vehicle_plate' => $request->vehicle_plate,
            'notes' => $request->notes,
            'payment_method' => $request->payment_method,
            'payment_proof' => $paymentProofPath,
            'status' => 'pending',
            'total_price' => $service->price,
        ]);

        return redirect()->route('customer.my-bookings')->with('success', 'Booking berhasil dibuat! Menunggu konfirmasi admin.');
    }

    public function show($id)
    {
        $booking = Booking::with(['service', 'technician', 'user'])->findOrFail($id);
        
        // Authorization check
        if (Auth::user()->role === 'customer' && $booking->user_id !== Auth::id()) {
            abort(403);
        }

        return view('bookings.detail', compact('booking'));
    }

    public function edit($id)
    {
        $booking = Booking::with('service')->findOrFail($id);
        
        // Authorization: hanya pemilik booking yang bisa edit
        if ($booking->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        // Hanya booking dengan status pending yang bisa diedit
        if ($booking->status !== 'pending') {
            return redirect()->route('customer.my-bookings')
                ->with('error', 'Hanya booking dengan status Pending yang dapat diedit.');
        }

        $services = Service::all();
        return view('customer.booking-edit', compact('booking', 'services'));
    }

    public function update(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);
        
        // Authorization
        if ($booking->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        // Hanya booking pending yang bisa diupdate
        if ($booking->status !== 'pending') {
            return redirect()->route('customer.my-bookings')
                ->with('error', 'Hanya booking dengan status Pending yang dapat diubah.');
        }

        $request->validate([
            'service_id' => 'required|exists:services,id',
            'booking_date' => 'required|date|after_or_equal:today',
            'booking_time' => 'required',
            'vehicle_type' => 'required|string',
            'vehicle_brand' => 'required|string',
            'vehicle_plate' => 'required|string',
            'notes' => 'nullable|string',
            'payment_method' => 'required|string',
            'payment_proof' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $service = Service::findOrFail($request->service_id);

        // Update payment proof jika ada file baru
        if ($request->hasFile('payment_proof')) {
            // Hapus file lama
            if ($booking->payment_proof) {
                Storage::disk('public')->delete($booking->payment_proof);
            }
            $paymentProofPath = $request->file('payment_proof')->store('payment_proofs', 'public');
            $booking->payment_proof = $paymentProofPath;
        }

        // Update booking
        $booking->update([
            'service_id' => $request->service_id,
            'booking_date' => $request->booking_date,
            'booking_time' => $request->booking_time,
            'vehicle_type' => $request->vehicle_type,
            'vehicle_brand' => $request->vehicle_brand,
            'vehicle_plate' => $request->vehicle_plate,
            'notes' => $request->notes,
            'payment_method' => $request->payment_method,
            'total_price' => $service->price,
        ]);

        return redirect()->route('customer.my-bookings')->with('success', 'Booking berhasil diupdate!');
    }

    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);
        
        // Authorization
        if ($booking->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        // Hanya booking pending yang bisa dihapus
        if ($booking->status !== 'pending') {
            return redirect()->route('customer.my-bookings')
                ->with('error', 'Hanya booking dengan status Pending yang dapat dihapus.');
        }

        // Hapus file bukti pembayaran
        if ($booking->payment_proof) {
            Storage::disk('public')->delete($booking->payment_proof);
        }

        $booking->delete();

        return redirect()->route('customer.my-bookings')->with('success', 'Booking berhasil dihapus!');
    }
}