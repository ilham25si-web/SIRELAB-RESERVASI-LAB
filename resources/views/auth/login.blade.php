@extends('layouts.app')

@section('judul', 'Login')

@section('isi')
    <div class="auth-card">
        <h3 class="fw-bold mb-1">Masuk</h3>
        <p class="text-muted mb-4">Masuk untuk memesan laboratorium kampus.</p>

        <form method="POST" action="{{ route('login.proses') }}">
            @csrf

            <x-input name="email" label="Email" type="email" autofocus />
            <x-input name="password" label="Password" type="password" />

            <button type="submit" class="btn btn-primary btn-lg w-100">Masuk</button>
        </form>

        <p class="text-center text-muted mt-3 mb-0">Belum punya akun? <a href="...tetap yang lama...">Daftar</a></p>
    </div>
@endsection