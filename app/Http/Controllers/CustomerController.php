<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Display a listing of customers.
     */
    public function index()
    {
        $customers = Customer::paginate(10);
        return view('customers.index', compact('customers'));
    }

    /**
     * Show the form for creating a new customer.
     */
    public function create()
    {
        if (auth()->user()->role === 'staff') {
            abort(403, 'Staff tidak memiliki akses untuk membuat pelanggan.');
        }
        return view('customers.create');
    }

    /**
     * Store a newly created customer in database.
     */
    public function store(Request $request)
    {
        if (auth()->user()->role === 'staff') {
            abort(403, 'Staff tidak memiliki akses untuk membuat pelanggan.');
        }
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'province' => 'required|string|max:100',
            'postal_code' => 'required|string|max:10',
            'credit_limit' => 'required|numeric|min:0',
            'customer_type' => 'required|in:retail,wholesale',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        Customer::create($validated);

        return redirect()->route('customers.index')
            ->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    /**
     * Display the specified customer.
     */
    public function show(Customer $customer)
    {
        $customer->load('transactions');
        return view('customers.show', compact('customer'));
    }

    /**
     * Show the form for editing the specified customer.
     */
    public function edit(Customer $customer)
    {
        if (auth()->user()->role === 'staff') {
            abort(403, 'Staff tidak memiliki akses untuk mengedit pelanggan.');
        }
        return view('customers.edit', compact('customer'));
    }

    /**
     * Update the specified customer in database.
     */
    public function update(Request $request, Customer $customer)
    {
        if (auth()->user()->role === 'staff') {
            abort(403, 'Staff tidak memiliki akses untuk mengubah pelanggan.');
        }
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email,' . $customer->id,
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'province' => 'required|string|max:100',
            'postal_code' => 'required|string|max:10',
            'credit_limit' => 'required|numeric|min:0',
            'customer_type' => 'required|in:retail,wholesale',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $customer->update($validated);

        return redirect()->route('customers.index')
            ->with('success', 'Pelanggan berhasil diperbarui.');
    }

    /**
     * Remove the specified customer from database.
     */
    public function destroy(Customer $customer)
    {
        if (auth()->user()->role === 'staff') {
            abort(403, 'Staff tidak memiliki akses untuk menghapus pelanggan.');
        }
        $customer->delete();

        return redirect()->route('customers.index')
            ->with('success', 'Pelanggan berhasil dihapus.');
    }
}
