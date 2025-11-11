@extends('layouts.auth')

@section('title', 'Register')

@section('content')
    <form action="{{ route('register') }}" method="POST" class="space-y-4">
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
            <label for="password" class="block text-sm font-medium text-primary mb-2">Password</label>
            <input type="password" id="password" name="password" class="form-control" required>
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-primary mb-2">Konfirmasi Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
        </div>

        <button type="submit" class="btn-primary w-full">Daftar</button>

        <p class="text-center text-sm text-secondary">
            Sudah punya akun? <a href="{{ route('login') }}" class="text-primary font-semibold hover:underline">Login di sini</a>
        </p>
    </form>
@endsection