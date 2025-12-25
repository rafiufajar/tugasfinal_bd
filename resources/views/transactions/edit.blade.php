@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-md">
    <h1 class="text-3xl font-bold mb-6">Edit Transaksi</h1>

    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul>
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('transactions.update', $transaction) }}" method="POST" class="bg-white p-6 rounded-lg shadow">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="date" class="block text-gray-700 font-bold mb-2">Tanggal</label>
            <input type="date" name="date" id="date" value="{{ old('date', $transaction->date->format('Y-m-d')) }}" class="w-full border border-gray-300 rounded px-3 py-2" required>
        </div>

        <div class="mb-4">
            <label for="type" class="block text-gray-700 font-bold mb-2">Tipe</label>
            <select name="type" id="type" class="w-full border border-gray-300 rounded px-3 py-2" required onchange="updateCategories()">
                <option value="income" {{ old('type', $transaction->type) === 'income' ? 'selected' : '' }}>Pemasukan</option>
                <option value="expense" {{ old('type', $transaction->type) === 'expense' ? 'selected' : '' }}>Pengeluaran</option>
            </select>
        </div>

        <div class="mb-4">
            <label for="category_id" class="block text-gray-700 font-bold mb-2">Kategori</label>
            <select name="category_id" id="category_id" class="w-full border border-gray-300 rounded px-3 py-2" required>
                @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ old('category_id', $transaction->category_id) == $category->id ? 'selected' : '' }} data-type="{{ $category->type }}">
                    {{ $category->name }} ({{ $category->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }})
                </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label for="description" class="block text-gray-700 font-bold mb-2">Deskripsi</label>
            <input type="text" name="description" id="description" value="{{ old('description', $transaction->description) }}" class="w-full border border-gray-300 rounded px-3 py-2">
        </div>

        <div class="mb-6">
            <label for="amount" class="block text-gray-700 font-bold mb-2">Jumlah</label>
            <input type="number" name="amount" id="amount" value="{{ old('amount', $transaction->amount) }}" class="w-full border border-gray-300 rounded px-3 py-2" min="0" step="0.01" required>
        </div>

        <div class="flex gap-2">
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Simpan</button>
            <a href="{{ route('transactions.index') }}" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">Batal</a>
        </div>
    </form>

    <script>
        function updateCategories() {
            const type = document.getElementById('type').value;
            const options = document.querySelectorAll('#category_id option');
            options.forEach(opt => {
                if (opt.dataset.type === type || !opt.dataset.type) {
                    opt.style.display = '';
                } else {
                    opt.style.display = 'none';
                }
            });
        }
        updateCategories();
    </script>
</div>
@endsection
