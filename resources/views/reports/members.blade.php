@extends('layouts.app')

@section('header', 'Laporan Data Member')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <div class="flex-1 mr-4">
            <input type="text" placeholder="Cari member..." class="form-control w-full">
        </div>
        <a href="{{ route('reports.members.export') }}" class="btn-secondary">📥 Export Excel</a>
    </div>

    <div class="card">
        <table class="w-full text-sm">
            <thead class="border-b border-border">
                <tr>
                    <th class="text-left py-3 px-4 font-semibold text-primary">No. Member</th>
                    <th class="text-left py-3 px-4 font-semibold text-primary">Nama</th>
                    <th class="text-left py-3 px-4 font-semibold text-primary">Email</th>
                    <th class="text-left py-3 px-4 font-semibold text-primary">Telepon</th>
                    <th class="text-right py-3 px-4 font-semibold text-primary">Total Pembelian</th>
                    <th class="text-center py-3 px-4 font-semibold text-primary">Tier Diskon</th>
                    <th class="text-left py-3 px-4 font-semibold text-primary">Didaftar Oleh</th>
                </tr>
            </thead>
            <tbody>
                @forelse($members as $member)
                    @php
                        $tier = $member->applicableDiscountTier();
                    @endphp
                    <tr class="border-b border-border hover:bg-gray-50">
                        <td class="py-3 px-4 font-mono text-xs font-semibold">{{ $member->member_number }}</td>
                        <td class="py-3 px-4">{{ $member->name }}</td>
                        <td class="py-3 px-4 text-sm">{{ $member->email }}</td>
                        <td class="py-3 px-4 text-sm">{{ $member->phone ?? '-' }}</td>
                        <td class="py-3 px-4 text-right font-semibold">Rp {{ number_format($member->total_purchases, 0, ',', '.') }}</td>
                        <td class="py-3 px-4 text-center">
                            @if($tier)
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">
                                    {{ $tier->name }} ({{ $tier->discount_percentage }}%)
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">
                                    No Tier
                                </span>
                            @endif
                        </td>
                        <td class="py-3 px-4">{{ $member->createdBy->name }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-6 px-4 text-center text-secondary">Belum ada member</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $members->links() }}
    </div>
@endsection