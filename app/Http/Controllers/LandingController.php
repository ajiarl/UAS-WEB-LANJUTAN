<?php

namespace App\Http\Controllers;

use App\Models\AdmissionWave;
use App\Models\Announcement;
use App\Models\Major;
use App\Models\Registration;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LandingController extends Controller
{
    public function index()
    {
        $settings = Setting::allAsMap();
        $waves = AdmissionWave::where('is_active', true)->orderBy('start_date')->get();
        $majors = Major::where('is_active', true)->withCount('registrations')->get();
        $announcements = Announcement::where('is_published', true)
            ->orderByDesc('published_at')
            ->take(4)
            ->get();

        $totalRegistrations = Registration::count();
        $totalQuota = Major::where('is_active', true)->sum('quota');

        return view('landing.index', compact(
            'settings',
            'waves',
            'majors',
            'announcements',
            'totalRegistrations',
            'totalQuota'
        ));
    }

    public function registerForm()
    {
        $settings = Setting::allAsMap();
        $waves = AdmissionWave::where('is_active', true)->orderBy('start_date')->get();
        $majors = Major::where('is_active', true)->get();

        return view('landing.register', compact('settings', 'waves', 'majors'));
    }

    public function storeRegistration(Request $request)
    {
        $validated = $request->validate([
            'admission_wave_id' => 'required|exists:admission_waves,id',
            'major_id' => 'required|exists:majors,id',
            'full_name' => 'required|string|max:255',
            'nisn' => 'required|string|max:20|unique:registrations,nisn',
            'nik' => 'required|string|max:20',
            'gender' => 'required|in:L,P',
            'birth_place' => 'required|string|max:100',
            'birth_date' => 'required|date',
            'religion' => 'required|string|max:30',
            'address' => 'required|string',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'school_origin' => 'required|string|max:255',
            'average_score' => 'required|numeric|min:0|max:100',
            'father_name' => 'required|string|max:255',
            'mother_name' => 'required|string|max:255',
            'parent_phone' => 'required|string|max:20',
            'photo' => 'nullable|image|max:2048',
            'kk' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'ijazah' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $photoPath = $request->hasFile('photo') ? $request->file('photo')->store('ppdb/photos', 'public') : null;
        $kkPath = $request->hasFile('kk') ? $request->file('kk')->store('ppdb/kk', 'public') : null;
        $ijazahPath = $request->hasFile('ijazah') ? $request->file('ijazah')->store('ppdb/ijazah', 'public') : null;

        $registration = DB::transaction(function () use ($validated, $photoPath, $kkPath, $ijazahPath) {
            $year = date('Y');
            $nextSeq = (Registration::lockForUpdate()->max('id') ?? 0) + 1;

            do {
                $regNumber = sprintf('PPDB-%s-%04d', $year, $nextSeq);
                $nextSeq++;
            } while (Registration::where('registration_number', $regNumber)->exists());

            return Registration::create([
                'registration_number' => $regNumber,
                'admission_wave_id' => $validated['admission_wave_id'],
                'major_id' => $validated['major_id'],
                'full_name' => $validated['full_name'],
                'nisn' => $validated['nisn'],
                'nik' => $validated['nik'],
                'gender' => $validated['gender'],
                'birth_place' => $validated['birth_place'],
                'birth_date' => $validated['birth_date'],
                'religion' => $validated['religion'],
                'address' => $validated['address'],
                'phone' => $validated['phone'],
                'email' => $validated['email'] ?? null,
                'school_origin' => $validated['school_origin'],
                'average_score' => $validated['average_score'],
                'father_name' => $validated['father_name'],
                'mother_name' => $validated['mother_name'],
                'parent_phone' => $validated['parent_phone'],
                'photo_path' => $photoPath,
                'kk_path' => $kkPath,
                'ijazah_path' => $ijazahPath,
                'status' => 'pending',
            ]);
        });

        return redirect()->route('ppdb.receipt', $registration->registration_number)
            ->with('success', 'Pendaftaran berhasil dikirim! Simpan nomor pendaftaran Anda.');
    }

    public function receipt(string $registrationNumber)
    {
        $settings = Setting::allAsMap();
        $registration = Registration::with(['major', 'admissionWave'])
            ->where('registration_number', $registrationNumber)
            ->firstOrFail();

        return view('landing.receipt', compact('settings', 'registration'));
    }

    public function checkStatus(Request $request)
    {
        $settings = Setting::allAsMap();
        $query = trim((string) $request->input('q'));
        $registration = null;

        if ($query !== '') {
            $registration = Registration::with(['major', 'admissionWave'])
                ->where('registration_number', $query)
                ->orWhere('nisn', $query)
                ->first();
        }

        return view('landing.status', compact('settings', 'registration', 'query'));
    }
}
