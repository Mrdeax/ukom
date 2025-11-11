@extends('layouts.app')

@section('header', 'Daftar Member Baru')

@section('content')
    <div class="max-w-2xl">
        <div class="card">
            <form action="{{ route('members.store') }}" method="POST" class="space-y-6">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-primary mb-2">Nama Lengkap</label>
                    <input type="text" id="name" name="name" class="form-control" required value="{{ old('name') }}">
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-primary mb-2">Email</label>
                    <input type="email" id="email" name="email" class="form-control" required value="{{ old('email') }}">
                </div>

                <div>
                    <label for="phone" class="block text-sm font-medium text-primary mb-2">Nomor Telepon (Opsional)</label>
                    <input type="tel" id="phone" name="phone" class="form-control" value="{{ old('phone') }}">
                </div>

                <div>
                    <label for="address" class="block text-sm font-medium text-primary mb-2">Alamat (Opsional)</label>
                    <textarea id="address" name="address" rows="4" class="form-control">{{ old('address') }}</textarea>
                </div>

                <div class="flex gap-4">
                    <button type="submit" class="btn-primary flex-1">Simpan Member</button>
                    <a href="{{ route('members.index') }}" class="btn-light flex-1 text-center">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection