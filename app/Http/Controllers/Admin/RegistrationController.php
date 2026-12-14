<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Major;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RegistrationController extends Controller
{
    public function index(Request $request)
    {
        $query = Registration::with(['major', 'admissionWave']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('registration_number', 'like', "%{$search}%")
                    ->orWhere('nisn', 'like', "%{$search}%")
                    ->orWhere('school_origin', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('major_id')) {
            $query->where('major_id', $request->major_id);
        }

        $registrations = $query->latest()->paginate(15)->withQueryString();
        $majors = Major::all();

        return view('admin.registrations.index', compact('registrations', 'majors'));
    }

    public function show(Registration $registration)
    {
        $registration->load(['major', 'admissionWave']);

        return view('admin.registrations.show', compact('registration'));
    }

    public function updateStatus(Request $request, Registration $registration)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,verified,accepted,rejected',
            'admin_notes' => 'nullable|string',
        ]);

        $registration->update([
            'status' => $validated['status'],
            'admin_notes' => $validated['admin_notes'] ?? null,
            'verified_at' => $validated['status'] !== 'pending' ? now() : null,
        ]);

        return back()->with('success', 'Status pendaftaran berhasil diperbarui.');
    }

    public function destroy(Registration $registration)
    {
        $files = array_filter([
            $registration->photo_path,
            $registration->kk_path,
            $registration->ijazah_path,
        ]);

        if ($files !== []) {
            Storage::disk('public')->delete($files);
        }

        $registration->delete();

        return redirect()->route('admin.registrations.index')->with('success', 'Data pendaftar berhasil dihapus.');
    }

    public function exportCsv()
    {
        $registrations = Registration::with(['major', 'admissionWave'])->latest()->get();
        $filename = 'data-ppdb-'.date('Y-m-d').'.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($registrations) {
            $file = fopen('php://output', 'w');
            fputcsv($file, [
                'No Pendaftaran', 'Nama Lengkap', 'NISN', 'JK', 'Asal Sekolah',
                'Nilai', 'Jurusan', 'Gelombang', 'Status', 'No HP',
            ]);

            foreach ($registrations as $r) {
                fputcsv($file, [
                    $r->registration_number,
                    $r->full_name,
                    $r->nisn,
                    $r->gender,
                    $r->school_origin,
                    $r->average_score,
                    $r->major->name ?? '-',
                    $r->admissionWave->name ?? '-',
                    $r->status,
                    $r->phone,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
