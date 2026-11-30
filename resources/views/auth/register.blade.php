@extends('layouts.app')

@section('judul', 'Daftar')

@section('isi')
    <div class="auth-card">
        <h1>Daftar Akun</h1>
        <p class="auth-sub">Buat akun untuk mulai memesan laboratorium.</p>

        <form method="POST" action="{{ route('register.proses') }}">
            @csrf

            <x-input name="nama" label="Nama" />
            <x-input name="email" label="Email" type="email" />
            <x-input name="identitas" label="NIM" />
            <x-input name="no_hp" label="No. HP" />
            <x-input name="password" label="Kata sandi" type="password" />
            <x-input name="password_confirmation" label="Ulangi kata sandi" type="password" />

            <button type="submit" class="btn-block">Daftar</button>
        </form>

        <p class="auth-alt">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
    </div>
@endsection