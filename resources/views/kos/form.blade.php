@extends('layouts.app')

@section('title', 'Tambah kos - huni')

@section('content')
    <div class="mx-auto w-full max-w-2xl py-4 sm:py-8">
        <x-page-header title="Tambah kos" subtitle="Kos baru akan ditambahkan ke akun pemilik ini." />
        <form method="POST" action="{{ route('kos.store') }}" class="space-y-6 rounded-3xl bg-surface p-6 shadow-soft sm:p-8">
            @csrf
            <x-input name="name" label="Nama kos" :value="old('name')" placeholder="Contoh: Kos Anggrek" :required="true" autofocus />
            <div class="flex flex-wrap justify-end gap-3">
                <x-button variant="outline" :href="route('kos.index')">Batal</x-button>
                <x-button type="submit">Simpan kos</x-button>
            </div>
        </form>
    </div>
@endsection
