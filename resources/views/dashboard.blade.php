@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">Dashboard</h1>
    
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-blue-100 p-6 rounded-lg shadow">
            <p class="text-gray-600 text-sm">Total Transaksi</p>
            <p class="text-2xl font-bold text-blue-600">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-green-100 p-6 rounded-lg shadow">
            <p class="text-gray-600 text-sm">Pemasukan</p>
            <p class="text-2xl font-bold text-green-600">Rp {{ number_format($stats['income'], 0, ',', '.') }}</p>
        </div>
        <div class="bg-red-100 p-6 rounded-lg shadow">
            <p class="text-gray-600 text-sm">Pengeluaran</p>
            <p class="text-2xl font-bold text-red-600">Rp {{ number_format($stats['expense'], 0, ',', '.') }}</p>
        </div>
        <div class="bg-yellow-100 p-6 rounded-lg shadow">
            <p class="text-gray-600 text-sm">Saldo</p>
            <p class="text-2xl font-bold {{ $stats['balance'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                Rp {{ number_format($stats['balance'], 0, ',', '.') }}
            </p>
        </div>
    </div>

    <!-- Recent Transactions -->
    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-xl font-bold mb-4">Transaksi Terbaru</h2>
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-2 text-left">Tanggal</th>
                    <th class="border p-2 text-left">Kategori</th>
                    <th class="border p-2 text-left">Deskripsi</th>
                    <th class="border p-2 text-left">Tipe</th>
                    <th class="border p-2 text-right">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentTransactions as $transaction)
                <tr class="hover:bg-gray-50">
                    <td class="border p-2">{{ $transaction->date->format('d/m/Y') }}</td>
                    <td class="border p-2">{{ $transaction->category->name }}</td>
                    <td class="border p-2">{{ $transaction->description }}</td>
                    <td class="border p-2">
                        <span class="px-2 py-1 rounded text-white text-sm {{ $transaction->type === 'income' ? 'bg-green-500' : 'bg-red-500' }}">
                            {{ $transaction->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                        </span>
                    </td>
                    <td class="border p-2 text-right font-bold">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
