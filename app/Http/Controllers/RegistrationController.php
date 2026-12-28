<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Registration;
use App\Models\Doctor;
use App\Models\Patient;

class RegistrationController extends Controller
{
    public function index(Request $request)
    {
        $query = Registration::with(['patient', 'doctor']);

        // Search berdasarkan nama pasien
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('patient', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        // Filter dokter
        if ($request->filled('doctor_id')) {
            $query->where('doctor_id', $request->doctor_id);
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter tanggal pendaftaran
        if ($request->filled('tanggal')) {
            $query->whereDate('registration_date', $request->tanggal);
        }

        // Sorting whitelist
        $allowedSorts = ['registration_date', 'status', 'created_at'];
        $sort = in_array($request->sort, $allowedSorts)
            ? $request->sort
            : 'registration_date';

        $direction = $request->direction === 'asc' ? 'asc' : 'desc';

        $registrations = $query
            ->orderBy($sort, $direction)
            ->paginate(10)
            ->withQueryString();

        $doctors = Doctor::orderBy('name')->get();

        return view('registrations.index', compact('registrations', 'doctors'));
    }
}