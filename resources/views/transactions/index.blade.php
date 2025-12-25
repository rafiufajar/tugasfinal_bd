@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Transaksi</h1>
        <a href="{{ route('transactions.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
            + Buat Transaksi
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-3 text-left">Tanggal</th>
                    <th class="border p-3 text-left">Kategori</th>
                    <th class="border p-3 text-left">Deskripsi</th>
                    <th class="border p-3 text-left">Tipe</th>
                    <th class="border p-3 text-right">Jumlah</th>
                    <th class="border p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transactions as $transaction)
                <tr class="hover:bg-gray-50">
                    <td class="border p-3">{{ $transaction->date->format('d/m/Y') }}</td>
                    <td class="border p-3">{{ $transaction->category->name }}</td>
                    <td class="border p-3">{{ $transaction->description }}</td>
                    <td class="border p-3">
                        <span class="px-2 py-1 rounded text-white text-sm {{ $transaction->type === 'income' ? 'bg-green-500' : 'bg-red-500' }}">
                            {{ $transaction->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                        </span>
                    </td>
                    <td class="border p-3 text-right font-bold">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</td>
                    <td class="border p-3 text-center">
                        <a href="{{ route('transactions.edit', $transaction) }}" class="text-blue-500 hover:underline mr-3">Edit</a>
                        <form action="{{ route('transactions.destroy', $transaction) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $transactions->links() }}
    </div>
</div>
@endsection
