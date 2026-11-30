@extends('layouts.app')

@section('judul', 'Login')

@section('isi')
    <div class="auth-card">
        <h1>Masuk</h1>
        <p class="auth-sub">Masuk untuk memesan laboratorium kampus.</p>

        <form method="POST" action="{{ route('login.proses') }}">
            @csrf

            <x-input name="email" label="Email" type="email" />
            <x-input name="password" label="Password" type="password" />

            <button type="submit" class="btn-block">Masuk</button>
        </form>

        <p class="auth-alt">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
    </div>
@endsection