@extends('layouts.app')

@section('header', 'Detail Transaksi & Invoice')

@section('content')
    <div class="grid grid-cols-3 gap-6">
        <!-- Invoice Section -->
        <div class="col-span-2 card">
            <div class="mb-8 text-center border-b border-border pb-6">
                <h1 class="text-3xl font-bold text-primary">FAKTUR PENJUALAN</h1>
                <p class="text-secondary mt-2">{{ $transaction->transaction_number }}</p>
            </div>

            <!-- Store & Transaction Info -->
            <div class="grid grid-cols-2 gap-8 mb-8">
                <div>
                    <p class="text-sm text-secondary font-semibold">TOKO</p>
                    <p class="font-semibold text-primary">Aplikasi Kasir</p>
                    <p class="text-sm text-secondary">Jl. Contoh No. 123</p>
                </div>
                <div class="text-right">
                    <p class="text-sm text-secondary font-semibold">TANGGAL</p>
                    <p class="font-semibold">{{ $transaction->transaction_date->format('d/m/Y') }}</p>
                    <p class="text-sm">{{ $transaction->transaction_date->format('H:i') }}</p>
                </div>
            </div>

            <!-- Customer Info -->
            <div class="mb-8">
                <p class="text-sm text-secondary font-semibold">PELANGGAN</p>
                @if($transaction->member)
                    <p class="font-semibold">{{ $transaction->member->name }}</p>
                    <p class="text-sm">{{ $transaction->member->member_number }}</p>
                @else
                    <p class="font-semibold">Non-Member</p>
                @endif
            </div>

            <!-- Items Table -->
            <table class="w-full mb-8 border-t border-b border-border">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left py-3 px-4 font-semibold text-primary">Barang</th>
                        <th class="text-center py-3 px-4 font-semibold text-primary">Qty</th>
                        <th class="text-right py-3 px-4 font-semibold text-primary">Harga</th>
                        <th class="text-right py-3 px-4 font-semibold text-primary">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transaction->details as $detail)
                        <tr class="border-b border-border">
                            <td class="py-3 px-4">
                                <p class="font-semibold text-sm">{{ $detail->product->name }}</p>
                                <p class="text-xs text-secondary">{{ $detail->product->code }}</p>
                            </td>
                            <td class="py-3 px-4 text-center">{{ $detail->quantity }} {{ $detail->product->unit }}</td>
                            <td class="py-3 px-4 text-right">Rp {{ number_format($detail->unit_price, 0, ',', '.') }}</td>
                            <td class="py-3 px-4 text-right font-semibold">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Summary -->
            <div class="space-y-3 mb-8">
                <div class="flex justify-end gap-12">
                    <span class="text-secondary">Subtotal:</span>
                    <span class="font-semibold w-40 text-right">Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</span>
                </div>
                @if($transaction->discount_amount > 0)
                    <div class="flex justify-end gap-12 text-red-600">
                        <span>Diskon ({{ $transaction->discount_percentage }}%):</span>
                        <span class="font-semibold w-40 text-right">- Rp {{ number_format($transaction->discount_amount, 0, ',', '.') }}</span>
                    </div>
                @endif
                <div class="flex justify-end gap-12 border-t border-primary pt-3">
                    <span class="font-bold text-lg">TOTAL:</span>
                    <span class="font-bold text-lg w-40 text-right">Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Footer -->
            <div class="border-t border-border pt-6 text-center text-sm text-secondary">
                <p>Terima kasih atas pembelian Anda</p>
                <p class="mt-2">Kasir: {{ $transaction->cashier->name }}</p>
            </div>

            <!-- Print Button -->
            <div class="mt-8 text-center no-print">
                <button onclick="window.print()" class="btn-primary">Cetak Invoice</button>
            </div>
        </div>

        <!-- Transaction Details -->
        <div class="card h-fit">
            <h3 class="text-lg font-bold text-primary mb-4">Informasi Transaksi</h3>
            
            <div class="space-y-4 text-sm">
                <div>
                    <p class="text-secondary font-semibold">No. Transaksi</p>
                    <p class="font-mono font-bold">{{ $transaction->transaction_number }}</p>
                </div>

                <div>
                    <p class="text-secondary font-semibold">Kasir</p>
                    <p>{{ $transaction->cashier->name }}</p>
                </div>

                <div>
                    <p class="text-secondary font-semibold">Member</p>
                    <p>{{ $transaction->member->name ?? 'Non-Member' }}</p>
                </div>

                <div>
                    <p class="text-secondary font-semibold">Metode Pembayaran</p>
                    <p>{{ ucfirst($transaction->payment_method) }}</p>
                </div>

                <div>
                    <p class="text-secondary font-semibold">Total Item</p>
                    <p>{{ $transaction->details->sum('quantity') }}</p>
                </div>

                <div>
                    <p class="text-secondary font-semibold">Tanggal</p>
                    <p>{{ $transaction->transaction_date->format('d/m/Y H:i:s') }}</p>
                </div>
            </div>

            <div class="mt-6 pt-6 border-t border-border">
                <a href="{{ route('transactions.index') }}" class="btn-light w-full text-center">Kembali</a>
            </div>
        </div>
    </div>

    <style media="print">
        .no-print { display: none !important; }
        body { margin: 0; padding: 20px; }
        .card { box-shadow: none; border: 1px solid #e5e7eb; }
    </style>
@endsection