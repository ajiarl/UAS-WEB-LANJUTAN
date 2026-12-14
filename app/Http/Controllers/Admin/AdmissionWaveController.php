<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdmissionWave;
use Illuminate\Http\Request;

class AdmissionWaveController extends Controller
{
    public function index()
    {
        $waves = AdmissionWave::withCount('registrations')->orderBy('start_date')->get();

        return view('admin.waves.index', compact('waves'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'description' => 'nullable|string',
        ]);

        AdmissionWave::create([
            ...$validated,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Gelombang pendaftaran berhasil ditambahkan.');
    }

    public function update(Request $request, AdmissionWave $wave)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'description' => 'nullable|string',
        ]);

        $wave->update([
            ...$validated,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Gelombang pendaftaran berhasil diperbarui.');
    }

    public function destroy(AdmissionWave $wave)
    {
        $wave->delete();

        return back()->with('success', 'Gelombang pendaftaran berhasil dihapus.');
    }
}
