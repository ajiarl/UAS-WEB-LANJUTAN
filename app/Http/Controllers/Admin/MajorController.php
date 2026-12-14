<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Major;
use Illuminate\Http\Request;

class MajorController extends Controller
{
    public function index()
    {
        $majors = Major::withCount('registrations')->latest()->get();

        return view('admin.majors.index', compact('majors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:majors,code',
            'name' => 'required|string|max:255',
            'quota' => 'required|integer|min:1',
            'description' => 'nullable|string',
        ]);

        Major::create([
            ...$validated,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Jurusan berhasil ditambahkan.');
    }

    public function update(Request $request, Major $major)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:majors,code,'.$major->id,
            'name' => 'required|string|max:255',
            'quota' => 'required|integer|min:1',
            'description' => 'nullable|string',
        ]);

        $major->update([
            ...$validated,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Jurusan berhasil diperbarui.');
    }

    public function destroy(Major $major)
    {
        $major->delete();

        return back()->with('success', 'Jurusan berhasil dihapus.');
    }
}
