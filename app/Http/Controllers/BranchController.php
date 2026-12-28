<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Branch;

class BranchController extends Controller
{
    public function index()
    {
        $branches = Branch::all();
        return view('cabang.index', compact('branches'));
    }

    public function create()
    {
        return view('cabang.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'city' => 'required|max:255',
        ]);

        Branch::create($validated);

        return redirect()->route('cabang.index')->with('success', 'Cabang berhasil ditambahkan.');
    }

    public function show(Branch $cabang)
    {
        $cabang->load('customers');
        return view('cabang.show', compact('cabang'));
    }

    public function edit(Branch $cabang)
    {
        return view('cabang.edit', compact('cabang'));
    }

    public function update(Request $request, Branch $cabang)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'city' => 'required|max:255',
        ]);

        $cabang->update($validated);

        return redirect()->route('cabang.index')->with('success', 'Cabang berhasil diperbarui.');
    }

    public function destroy(Branch $cabang)
    {
        $cabang->delete();
        return redirect()->route('cabang.index')->with('success', 'Cabang berhasil dihapus.');
    }
}