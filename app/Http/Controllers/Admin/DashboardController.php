<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdmissionWave;
use App\Models\Major;
use App\Models\Registration;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total' => Registration::count(),
            'pending' => Registration::where('status', 'pending')->count(),
            'verified' => Registration::where('status', 'verified')->count(),
            'accepted' => Registration::where('status', 'accepted')->count(),
            'rejected' => Registration::where('status', 'rejected')->count(),
            'majors' => Major::count(),
            'waves' => AdmissionWave::where('is_active', true)->count(),
        ];

        $majors = Major::withCount('registrations')->get();
        $recentRegistrations = Registration::with(['major', 'admissionWave'])
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', compact('stats', 'majors', 'recentRegistrations'));
    }
}
