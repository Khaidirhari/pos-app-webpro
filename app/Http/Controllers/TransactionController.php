<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Http\Request;
use Auth;

class TransactionController extends Controller
{
    /**
     * Display a listing of transactions.
     */
    public function index()
    {
        $transactions = Transaction::with(['user', 'customer'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('transactions.index', compact('transactions'));
    }

    /**
     * Display pending/draft transactions.
     */
    public function pending()
    {
        $transactions = Transaction::with(['user', 'customer'])
            ->where('status', 'draft')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('transactions.pending', compact('transactions'));
    }

    /**
     * Show the form for creating a new transaction.
     */
    public function create()
    {
        if (auth()->user()->role === 'staff') {
            abort(403, 'Staff tidak memiliki akses untuk membuat transaksi.');
        }
        $customers = Customer::where('is_active', true)->get();
        $products = Product::where('is_active', true)->get();
        return view('transactions.create', compact('customers', 'products'));
    }

    /**
     * Store a newly created transaction in database.
     */
    public function store(Request $request)
    {
        if (auth()->user()->role === 'staff') {
            abort(403, 'Staff tidak memiliki akses untuk membuat transaksi.');
        }
        $validated = $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'payment_method' => 'required|in:cash,debit,credit,transfer',
            'subtotal' => 'required|numeric|min:0',
            'tax' => 'required|numeric|min:0',
            'discount' => 'required|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'amount_paid' => 'required|numeric|min:0',
            'change' => 'required|numeric|min:0',
            'status' => 'required|in:draft,completed',
            'notes' => 'nullable|string|max:500',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['transaction_number'] = 'TRX-' . date('YmdHis') . '-' . rand(1000, 9999);

        Transaction::create($validated);

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil dibuat.');
    }

    /**
     * Display the specified transaction.
     */
    public function show(Transaction $transaction)
    {
        $transaction->load(['user', 'customer', 'transactionDetails.product']);
        return view('transactions.show', compact('transaction'));
    }

    /**
     * Show the form for editing the specified transaction.
     */
    public function edit(Transaction $transaction)
    {
        if (auth()->user()->role === 'staff') {
            abort(403, 'Staff tidak memiliki akses untuk mengedit transaksi.');
        }
        $customers = Customer::where('is_active', true)->get();
        $products = Product::where('is_active', true)->get();
        $transaction->load('transactionDetails');
        return view('transactions.edit', compact('transaction', 'customers', 'products'));
    }

    /**
     * Update the specified transaction in database.
     */
    public function update(Request $request, Transaction $transaction)
    {
        if (auth()->user()->role === 'staff') {
            abort(403, 'Staff tidak memiliki akses untuk mengubah transaksi.');
        }
        $validated = $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'payment_method' => 'required|in:cash,debit,credit,transfer',
            'subtotal' => 'required|numeric|min:0',
            'tax' => 'required|numeric|min:0',
            'discount' => 'required|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'amount_paid' => 'required|numeric|min:0',
            'change' => 'required|numeric|min:0',
            'status' => 'required|in:draft,completed',
            'notes' => 'nullable|string|max:500',
        ]);

        $transaction->update($validated);

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil diperbarui.');
    }

    /**
     * Remove the specified transaction from database.
     */
    public function destroy(Transaction $transaction)
    {
        if (auth()->user()->role === 'staff') {
            abort(403, 'Staff tidak memiliki akses untuk menghapus transaksi.');
        }
        $transaction->delete();

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }
}
