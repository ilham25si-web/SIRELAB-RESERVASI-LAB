@extends('layouts.app')

@section('judul', 'Daftar')

@section('isi')
    <div class="auth-card">
        <h3 class="fw-bold mb-1">Daftar Akun</h3>
        <p class="text-muted mb-4">Buat akun untuk mulai memesan laboratorium.</p>

        <form method="POST" action="{{ route('register.proses') }}">
            @csrf

            <x-input name="nama" label="Nama" />
            <x-input name="email" label="Email" type="email" />
            <x-input name="identitas" label="NIM" />
            <x-input name="no_hp" label="No. HP" />
            <x-input name="password" label="Kata sandi" type="password" />
            <x-input name="password_confirmation" label="Ulangi kata sandi" type="password" />

            <button type="submit" class="btn btn-primary btn-lg w-100">Daftar</button>
        </form>

        <p class="text-center text-muted mt-3 mb-0">Sudah punya akun? <a href="...tetap yang lama...">Masuk</a></p>
    </div>
@endsection