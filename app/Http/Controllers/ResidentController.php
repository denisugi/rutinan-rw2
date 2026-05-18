<?php

namespace App\Http\Controllers;

use App\Models\Resident;
use Illuminate\Http\Request;

class ResidentController extends Controller
{
    public function index()
    {
        $residents = Resident::orderBy('name')->get();
        return view('pages.residents.index', compact('residents'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        Resident::create($validated);

        return redirect()->back()->with('success', 'Warga berhasil ditambahkan!');
    }

    public function update(Request $request, Resident $resident)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $resident->update($validated);

        return redirect()->back()->with('success', 'Data warga berhasil diperbarui!');
    }

    public function destroy(Resident $resident)
    {
        $resident->delete();
        return redirect()->back()->with('success', 'Warga berhasil dihapus!');
    }
}