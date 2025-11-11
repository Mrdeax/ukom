@extends('layouts.app')

@section('header', 'Laporan Transaksi Penjualan')

@section('content')
    <div class="card mb-6">
        <h3 class="text-lg font-bold text-primary mb-4">Filter Laporan</h3>
        <form method="GET" class="grid grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-primary mb-2">Tanggal Mulai</label>
                <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
            </div>
            <div>
                <label class="block text-sm font-medium text-primary mb-2">Tanggal Akhir</label>
                <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
            </div>
            <div>
                <label class="block text-sm font-medium text-primary mb-2">Kasir</label>
                <select name="cashier_id" class="form-control">
                    <option value="">Semua Kasir</option>
                    @foreach($cashiers as $cashier)
                        <option value="{{ $cashier->id }}" {{ request('cashier_id') == $cashier->id ? 'selected' : '' }}>
                            {{ $cashier->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="btn-primary flex-1">Filter</button>
                <a href="{{ route('reports.transactions') }}" class="btn-light flex-1">Reset</a>
            </div>
        </form>
    </div>

    <div class="flex justify-between items-center mb-6">
        <div class="text-lg font-bold text-primary">
            Total Pendapatan: <span class="text-green-600">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</span>
        </div>
        <a href="{{ route('reports.transactions.export') }}" class="btn-secondary">📥 Export Excel</a>
    </div>

    <div class="card">
        <table class="w-full text-sm">
            <thead class="border-b border-border">
                <tr>
                    <th class="text-left py-3 px-4 font-semibold text-primary">No. Transaksi</th>
                    <th class="text-left py-3 px-4 font-semibold text-primary">Tanggal</th>
                    <th class="text-left py-3 px-4 font-semibold text-primary">Kasir</th>
                    <th class="text-left py-3 px-4 font-semibold text-primary">Member</th>
                    <th class="text-right py-3 px-4 font-semibold text-primary">Subtotal</th>
                    <th class="text-right py-3 px-4 font-semibold text-primary">Diskon</th>
                    <th class="text-right py-3 px-4 font-semibold text-primary">Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $transaction)
                    <tr class="border-b border-border hover:bg-gray-50">
                        <td class="py-3 px-4 font-mono text-xs font-semibold">{{ $transaction->transaction_number }}</td>
                        <td class="py-3 px-4 text-sm">{{ $transaction->transaction_date->format('d/m/Y H:i') }}</td>
                        <td class="py-3 px-4">{{ $transaction->cashier->name }}</td>
                        <td class="py-3 px-4">{{ $transaction->member->name ?? 'Non-Member' }}</td>
                        <td class="py-3 px-4 text-right">Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</td>
                        <td class="py-3 px-4 text-right text-red-600">Rp {{ number_format($transaction->discount_amount, 0, ',', '.') }}</td>
                        <td class="py-3 px-4 text-right font-semibold">Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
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