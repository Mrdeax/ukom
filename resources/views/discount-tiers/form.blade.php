@extends('layouts.app')

@section('header', $tier->exists ? 'Edit Tier Diskon' : 'Tambah Tier Diskon Baru')

@section('content')
    <div class="max-w-2xl">
        <div class="card">
            <form action="{{ $tier->exists ? route('discount-tiers.update', $tier) : route('discount-tiers.store') }}" method="POST" class="space-y-6">
                @csrf
                @if($tier->exists)
                    @method('PUT')
                @endif

                <div>
                    <label for="name" class="block text-sm font-medium text-primary mb-2">Nama Tier</label>
                    <input type="text" id="name" name="name" class="form-control" required value="{{ $tier->name ?? old('name') }}">
                    <p class="text-xs text-secondary mt-1">Contoh: Silver, Gold, Platinum</p>
                </div>

                <div>
                    <label for="min_purchase" class="block text-sm font-medium text-primary mb-2">Minimum Pembelian (Rp)</label>
                    <input type="number" id="min_purchase" name="min_purchase" class="form-control" step="0.01" required value="{{ $tier->min_purchase ?? old('min_purchase') }}">
                    <p class="text-xs text-secondary mt-1">Member akan mendapat tier ini jika total pembelian mencapai nominal ini</p>
                </div>

                <div>
                    <label for="discount_percentage" class="block text-sm font-medium text-primary mb-2">Persentase Diskon (%)</label>
                    <input type="number" id="discount_percentage" name="discount_percentage" class="form-control" step="0.01" min="0" max="100" required value="{{ $tier->discount_percentage ?? old('discount_percentage') }}">
                    <p class="text-xs text-secondary mt-1">Diskon akan diberikan otomatis untuk member di tier ini</p>
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-primary mb-2">Deskripsi (Opsional)</label>
                    <textarea id="description" name="description" rows="3" class="form-control">{{ $tier->description ?? old('description') }}</textarea>
                </div>

                <!-- Preview -->
                <div class="bg-blue-50 border border-blue-200 rounded p-4">
                    <p class="text-sm font-semibold text-primary mb-2">Preview:</p>
                    <p class="text-sm">Member dengan total pembelian <span class="font-bold" id="preview-min">Rp 0</span> atau lebih akan mendapat diskon <span class="font-bold" id="preview-discount">0</span>%</p>
                </div>

                <div class="flex gap-4">
                    <button type="submit" class="btn-primary flex-1">Simpan Tier Diskon</button>
                    <a href="{{ route('discount-tiers.index') }}" class="btn-light flex-1 text-center">Batal</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('min_purchase').addEventListener('change', updatePreview);
        document.getElementById('discount_percentage').addEventListener('change', updatePreview);

        function updatePreview() {
            const min = parseInt(document.getElementById('min_purchase').value) || 0;
            const discount = document.getElementById('discount_percentage').value || 0;
            
            document.getElementById('preview-min').textContent = 'Rp ' + min.toLocaleString('id-ID');
            document.getElementById('preview-discount').textContent = discount;
        }

        updatePreview();
    </script>
@endsection