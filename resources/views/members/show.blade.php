@extends('layouts.app')

@section('header', 'Detail Member')

@section('content')
    <div class="grid grid-cols-3 gap-6">
        <!-- Member Info -->
        <div class="col-span-2">
            <div class="card mb-6">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-primary">{{ $member->name }}</h2>
                        <p class="text-secondary text-sm">{{ $member->member_number }}</p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-sm font-semibold {{ $member->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ $member->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>

                <div class="grid grid-cols-2 gap-6 mb-6 pb-6 border-b border-border">
                    <div>
                        <p class="text-secondary text-sm font-semibold">Email</p>
                        <p class="font-semibold">{{ $member->email }}</p>
                    </div>
                    <div>
                        <p class="text-secondary text-sm font-semibold">Telepon</p>
                        <p class="font-semibold">{{ $member->phone ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-secondary text-sm font-semibold">Alamat</p>
                        <p class="font-semibold">{{ $member->address ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-secondary text-sm font-semibold">Didaftar Oleh</p>
                        <p class="font-semibold">{{ $member->createdBy->name }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-4">
                    <div class="bg-green-50 p-4 rounded">
                        <p class="text-secondary text-sm font-semibold">Total Pembelian</p>
                        <p class="text-xl font-bold text-green-700">Rp {{ number_format($member->total_purchases, 0, ',', '.') }}</p>
                    </div>
                    @php
                        $tier = $member->applicableDiscountTier();
                    @endphp
                    <div class="bg-yellow-50 p-4 rounded">
                        <p class="text-secondary text-sm font-semibold">Tier Diskon</p>
                        <p class="text-xl font-bold text-yellow-700">
                            @if($tier)
                                {{ $tier->name }}
                            @else
                                Tidak Ada
                            @endif
                        </p>
                    </div>
                    <div class="bg-blue-50 p-4 rounded">
                        <p class="text-secondary text-sm font-semibold">Diskon</p>
                        <p class="text-xl font-bold text-blue-700">{{ $member->getDiscountPercentage() }}%</p>
                    </div>
                </div>
            </div>

            <!-- Transaction History -->
            <div class="card">
                <h3 class="text-lg font-bold text-primary mb-4">Riwayat Transaksi</h3>
                
                @if($transactions->count() > 0)
                    <table class="w-full text-sm">
                        <thead class="border-b border-border">
                            <tr>
                                <th class="text-left py-3 px-4 font-semibold text-primary">No. Transaksi</th>
                                <th class="text-left py-3 px-4 font-semibold text-primary">Tanggal</th>
                                <th class="text-center py-3 px-4 font-semibold text-primary">Item</th>
                                <th class="text-right py-3 px-4 font-semibold text-primary">Total</th>
                                <th class="text-center py-3 px-4 font-semibold text-primary">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transactions as $transaction)
                                <tr class="border-b border-border hover:bg-gray-50">
                                    <td class="py-3 px-4 font-mono text-xs">{{ $transaction->transaction_number }}</td>
                                    <td class="py-3 px-4">{{ $transaction->transaction_date->format('d/m/Y H:i') }}</td>
                                    <td class="py-3 px-4 text-center">{{ $transaction->details->count() }}</td>
                                    <td class="py-3 px-4 text-right font-semibold">Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                                    <td class="py-3 px-4 text-center">
                                        <a href="{{ route('transactions.show', $transaction) }}" class="text-blue-600 hover:underline text-xs">Lihat</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $transactions->links() }}
                    </div>
                @else
                    <p class="text-center text-secondary py-6">Belum ada transaksi</p>
                @endif
            </div>
        </div>

        <!-- Summary Card -->
        <div class="card h-fit">
            <h3 class="text-lg font-bold text-primary mb-4">Ringkasan</h3>
            
            <div class="space-y-4 text-sm">
                <div class="bg-gray-50 p-4 rounded">
                    <p class="text-secondary font-semibold mb-2">Total Transaksi</p>
                    <p class="text-2xl font-bold text-primary">{{ $transactions->total('total') }}</p>
                </div>

                <div class="bg-gray-50 p-4 rounded">
                    <p class="text-secondary font-semibold mb-2">Jumlah Transaksi</p>
                    <p class="text-2xl font-bold text-primary">{{ $member->transactions->count() }}</p>
                </div>

                <div class="bg-gray-50 p-4 rounded">
                    <p class="text-secondary font-semibold mb-2">Rata-rata Transaksi</p>
                    @php
                        $avg = $member->transactions->count() > 0 
                            ? $member->transactions->sum('total') / $member->transactions->count() 
                            : 0;
                    @endphp
                    <p class="text-2xl font-bold text-primary">Rp {{ number_format($avg, 0, ',', '.') }}</p>
                </div>

                <div class="bg-gray-50 p-4 rounded">
                    <p class="text-secondary font-semibold mb-2">Tanggal Daftar</p>
                    <p class="font-semibold">{{ $member->created_at->format('d/m/Y') }}</p>
                </div>
            </div>

            <div class="mt-6 pt-6 border-t border-border">
                <a href="{{ route('members.index') }}" class="btn-light w-full text-center">Kembali</a>
            </div>
        </div>
    </div>
@endsection