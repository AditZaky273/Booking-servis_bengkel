<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TeknisiController extends Controller
{
    public function index()
    {
        $teknisis = User::where('role', 'teknisi')
                       ->withCount('bookings')
                       ->paginate(20);
        
        return view('admin.teknisi.index', compact('teknisis'));
    }

    public function create()
    {
        return view('admin.teknisi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'phone' => 'nullable|string',
            'specialization' => 'nullable|string'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'role' => 'teknisi',
            'specialization' => $request->specialization,
            'is_active' => $request->has('is_active') ? 1 : 0
        ]);

        return redirect()->route('admin.teknisi.index')
            ->with('success', 'Teknisi berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $teknisi = User::where('role', 'teknisi')->findOrFail($id);
        return view('admin.teknisi.edit', compact('teknisi'));
    }

    public function update(Request $request, $id)
    {
        $teknisi = User::where('role', 'teknisi')->findOrFail($id);

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $teknisi->id,
            'phone' => 'nullable|string',
            'specialization' => 'nullable|string'
        ];

        if ($request->filled('password')) {
            $rules['password'] = 'min:8|confirmed';
        }

        $request->validate($rules);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'specialization' => $request->specialization,
            'is_active' => $request->has('is_active') ? 1 : 0
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $teknisi->update($data);

        return redirect()->route('admin.teknisi.index')
            ->with('success', 'Teknisi berhasil diupdate!');
    }

    public function destroy($id)
    {
        $teknisi = User::where('role', 'teknisi')->findOrFail($id);
        $teknisi->delete();

        return redirect()->route('admin.teknisi.index')
            ->with('success', 'Teknisi berhasil dihapus!');
    }
}