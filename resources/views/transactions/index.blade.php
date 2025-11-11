@extends('layouts.app')

@section('header', 'Daftar Transaksi')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <div class="flex-1 mr-4">
            <input type="text" placeholder="Cari nomor transaksi..." class="form-control w-full">
        </div>
        <a href="{{ route('transactions.create') }}" class="btn-primary">+ Transaksi Baru</a>
    </div>

    <div class="card">
        <table class="w-full text-sm">
            <thead class="border-b border-border">
                <tr>
                    <th class="text-left py-3 px-4 font-semibold text-primary">No. Transaksi</th>
                    <th class="text-left py-3 px-4 font-semibold text-primary">Tanggal</th>
                    <th class="text-left py-3 px-4 font-semibold text-primary">Kasir</th>
                    <th class="text-left py-3 px-4 font-semibold text-primary">Member</th>
                    <th class="text-center py-3 px-4 font-semibold text-primary">Item</th>
                    <th class="text-right py-3 px-4 font-semibold text-primary">Total</th>
                    <th class="text-center py-3 px-4 font-semibold text-primary">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $transaction)
                    <tr class="border-b border-border hover:bg-gray-50">
                        <td class="py-3 px-4 font-mono text-xs font-semibold">{{ $transaction->transaction_number }}</td>
                        <td class="py-3 px-4 text-sm">{{ $transaction->transaction_date->format('d/m/Y H:i') }}</td>
                        <td class="py-3 px-4">{{ $transaction->cashier->name }}</td>
                        <td class="py-3 px-4">{{ $transaction->member->name ?? 'Non-Member' }}</td>
                        <td class="py-3 px-4 text-center">{{ $transaction->details->count() }}</td>
                        <td class="py-3 px-4 text-right font-semibold">Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                        <td class="py-3 px-4 text-center">
                            <a href="{{ route('transactions.show', $transaction) }}" class="text-blue-600 hover:underline text-xs font-semibold">Lihat</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-6 px-4 text-center text-secondary">Belum ada transaksi</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $transactions->links() }}
    </div>
@endsection