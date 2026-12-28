<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\Poli;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        $query = Doctor::with('poli');

        // Search berdasarkan nama atau kode dokter
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('doctor_code', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan Poli
        if ($request->filled('poli_id')) {
            $query->where('poli_id', $request->poli_id);
        }

        // Filter berdasarkan status aktif
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        // Whitelist sorting
        $allowedSorts = ['name', 'doctor_code', 'created_at'];
        $sort = in_array($request->sort, $allowedSorts)
            ? $request->sort
            : 'name';

        $direction = $request->direction === 'desc' ? 'desc' : 'asc';

        $doctors = $query
            ->orderBy($sort, $direction)
            ->paginate(10)
            ->withQueryString();

        $polis = Poli::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('dokter.index', compact('doctors', 'polis'));
    }

    public function create()
    {
        $polis = Poli::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('dokter.create', compact('polis'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'doctor_code' => 'required|unique:doctors,doctor_code',
            'name' => 'required',
            'specialization' => 'nullable',
            'phone' => 'nullable',
            'is_active' => 'boolean',
            'poli_id' => 'required|exists:polies,id',
        ]);

        Doctor::create($validated);

        return redirect()->route('dokter.index')->with('success', 'Dokter berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $doctor = Doctor::findOrFail($id);
        $polis = Poli::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('dokter.edit', compact('doctor', 'polis'));
    }

    public function update(Request $request, $id)
    {
        $doctor = Doctor::findOrFail($id);

        $validated = $request->validate([
            'doctor_code' => 'required|unique:doctors,doctor_code,' . $doctor->id,
            'name' => 'required',
            'specialization' => 'nullable',
            'phone' => 'nullable',
            'is_active' => 'boolean',
            'poli_id' => 'required|exists:polies,id',
        ]);

        $doctor->update($validated);

        return redirect()->route('dokter.index')->with('success', 'Dokter berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $doctor = Doctor::findOrFail($id);
        $doctor->delete();

        return redirect()->route('dokter.index')->with('success', 'Dokter berhasil dihapus.');
    }
}