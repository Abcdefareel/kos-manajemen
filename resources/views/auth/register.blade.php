@extends('layouts.app')

@section('title', 'Daftar pemilik kos - huni')

@section('content')
    <section class="rounded-3xl bg-surface p-7 shadow-soft sm:p-9">
        <h1 class="text-center text-2xl font-extrabold tracking-tight text-primary-dark">Daftar pemilik kos</h1>
        <p class="mt-2 text-center text-sm text-muted">Buat akun dan tambahkan kos pertama Anda.</p>
        <form method="POST" action="{{ route('register.store') }}" class="mt-7 space-y-5">
            @csrf
            <x-input name="name" label="Nama pemilik" :value="old('name')" autocomplete="name" placeholder="Nama lengkap" :required="true" autofocus />
            <x-input name="email" label="Email" type="email" :value="old('email')" autocomplete="email" placeholder="nama@email.com" :required="true" />
            <x-input name="kos_name" label="Nama kos pertama" :value="old('kos_name')" placeholder="Contoh: Kos Melati" :required="true" />
            <x-input name="password" label="Password" type="password" autocomplete="new-password" placeholder="Minimal 8 karakter" :required="true" />
            <x-input name="password_confirmation" label="Konfirmasi password" type="password" autocomplete="new-password" placeholder="Ulangi password" :required="true" />
            <x-button type="submit" class="w-full">Daftar</x-button>
        </form>
        <p class="mt-6 text-center text-sm text-muted">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-bold text-indigo hover:underline">Masuk</a>
        </p>
    </section>
@endsection
