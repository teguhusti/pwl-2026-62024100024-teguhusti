<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Branch;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::with('branch')->get();
        return view('nasabah.index', compact('customers'));
    }

    public function create()
    {
        $branches = Branch::orderBy('name')->get();
        return view('nasabah.create', compact('branches'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'account_number' => 'required|unique:customers,account_number|max:20',
            'balance' => 'required|numeric|min:0',
            'branch_id' => 'required|exists:branches,id',
        ]);

        Customer::create($validated);

        return redirect()->route('nasabah.index')->with('success', 'Nasabah berhasil ditambahkan.');
    }

    public function edit(Customer $nasabah)
    {
        $branches = Branch::orderBy('name')->get();
        return view('nasabah.edit', compact('nasabah', 'branches'));
    }

    public function update(Request $request, Customer $nasabah)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'account_number' => [
                'required', 'max:20',
                Rule::unique('customers', 'account_number')->ignore($nasabah->id),
            ],
            'balance' => 'required|numeric|min:0',
            'branch_id' => 'required|exists:branches,id',
        ]);

        $nasabah->update($validated);

        return redirect()->route('nasabah.index')->with('success', 'Nasabah berhasil diperbarui.');
    }

    public function destroy(Customer $nasabah)
    {
        $nasabah->delete();
        return redirect()->route('nasabah.index')->with('success', 'Nasabah berhasil dihapus.');
    }
}