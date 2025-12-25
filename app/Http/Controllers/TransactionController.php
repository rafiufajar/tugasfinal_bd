<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Category;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with('category')->latest()->paginate(10);
        $stats = [
            'total' => Transaction::count(),
            'income' => Transaction::where('type', 'income')->sum('amount'),
            'expense' => Transaction::where('type', 'expense')->sum('amount'),
        ];
        $stats['balance'] = $stats['income'] - $stats['expense'];
        
        return view('transactions.index', compact('transactions', 'stats'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('transactions.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'type' => 'required|in:income,expense',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string|max:255',
            'amount' => 'required|numeric|min:0',
        ]);

        $validated['user_id'] = auth()->id();
        Transaction::create($validated);
        
        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dibuat');
    }

    public function edit(Transaction $transaction)
    {
        $categories = Category::all();
        return view('transactions.edit', compact('transaction', 'categories'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'type' => 'required|in:income,expense',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string|max:255',
            'amount' => 'required|numeric|min:0',
        ]);

        $transaction->update($validated);
        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil diupdate');
    }

    public function destroy(Transaction $transaction)
    {
        $transaction->delete();
        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dihapus');
    }

    public function dashboard()
    {
        $stats = [
            'total' => Transaction::count(),
            'income' => Transaction::where('type', 'income')->sum('amount'),
            'expense' => Transaction::where('type', 'expense')->sum('amount'),
        ];
        $stats['balance'] = $stats['income'] - $stats['expense'];
        
        $recentTransactions = Transaction::with('category')->latest()->limit(10)->get();
        
        return view('dashboard', compact('stats', 'recentTransactions'));
    }
}
