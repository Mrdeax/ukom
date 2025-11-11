@extends('layouts.app')

@section('header', 'Manajemen Tier Diskon')

@section('content')
    <div class="flex justify-end mb-6">
        <a href="{{ route('discount-tiers.create') }}" class="btn-primary">+ Tambah Tier Diskon</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        @forelse($tiers as $tier)
            <div class="card">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="text-xl font-bold text-primary">{{ $tier->name }}</h3>
                        <p class="text-sm text-secondary">{{ $tier->discount_percentage }}% Diskon</p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $tier->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                        {{ $tier->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>

                <p class="text-sm text-secondary mb-4">
                    Min. Pembelian: <span class="font-bold text-primary">Rp {{ number_format($tier->min_purchase, 0, ',', '.') }}</span>
                </p>

                @if($tier->description)
                    <p class="text-sm text-secondary mb-4">{{ $tier->description }}</p>
                @endif

                <div class="flex gap-2 pt-4 border-t border-border">
                    <a href="{{ route('discount-tiers.edit', $tier) }}" class="flex-1 btn-secondary text-center text-sm">Edit</a>
                    <form action="{{ route('discount-tiers.destroy', $tier) }}" method="POST" class="flex-1" onclick="return confirm('Hapus tier ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 text-sm">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-3">
                <div class="card text-center py-12">
                    <p class="text-secondary text-lg">Belum ada tier diskon yang dibuat</p>
                    <a href="{{ route('discount-tiers.create') }}" class="btn-primary mt-4">Buat Tier Diskon Pertama</a>
                </div>
            </div>
        @endforelse
    </div>

    @if($tiers->hasPages())
        <div class="mt-6">
            {{ $tiers->links() }}
        </div>
    @endif
@endsection