<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Poli;
use App\Models\Doctor;

class PoliController extends Controller
{
    public function index()
    {
        $polis = Poli::all();

        return view('poli.index', compact('polis'));
    }

    public function create()
    {
        return view('poli.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'poli_code' => 'required|unique:polies,poli_code',
            'name' => 'required',
            'description' => 'nullable',
            'is_active' => 'boolean',
        ]);

        Poli::create($validated);

        return redirect()->route('poli.index')->with('success', 'Poli berhasil ditambahkan.');
    }

    public function show($id)
    {
        $poli = Poli::with('doctors')->findOrFail($id);

        return view('poli.show', compact('poli'));
    }

    public function edit($id)
    {
        $poli = Poli::findOrFail($id);

        return view('poli.edit', compact('poli'));
    }

    public function update(Request $request, $id)
    {
        $poli = Poli::findOrFail($id);

        $validated = $request->validate([
            'poli_code' => 'required|unique:polies,poli_code,' . $poli->id,
            'name' => 'required',
            'description' => 'nullable',
            'is_active' => 'boolean',
        ]);

        $poli->update($validated);

        return redirect()->route('poli.index')->with('success', 'Poli berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $poli = Poli::findOrFail($id);
        $poli->delete();

        return redirect()->route('poli.index')->with('success', 'Poli berhasil dihapus.');
    }
}