<?php

namespace App\Http\Controllers;

use App\Models\Technician;
use Illuminate\Http\Request;

class TechnicianController extends Controller
{
    public function index()
    {
        $technicians = Technician::paginate(10);
        return view('admin.technicians.index', compact('technicians'));
    }

    public function create()
    {
        return view('admin.technicians.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'specialization' => 'required|string|max:255',
            'status' => 'required|in:available,busy',
        ]);

        Technician::create($request->all());

        return redirect()->route('admin.technicians.index')->with('success', 'Teknisi berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $technician = Technician::findOrFail($id);
        return view('admin.technicians.edit', compact('technician'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'specialization' => 'required|string|max:255',
            'status' => 'required|in:available,busy',
        ]);

        $technician = Technician::findOrFail($id);
        $technician->update($request->all());

        return redirect()->route('admin.technicians.index')->with('success', 'Data teknisi berhasil diupdate!');
    }

    public function destroy($id)
    {
        $technician = Technician::findOrFail($id);
        $technician->delete();

        return redirect()->route('admin.technicians.index')->with('success', 'Teknisi berhasil dihapus!');
    }
}