@extends('layouts.app')

@section('title', 'Kelola kos - huni')

@section('content')
    <x-page-header title="Kos yang dikelola" subtitle="Pilih kos aktif atau tambahkan properti lain ke akun Anda.">
        <x-slot:actions>
            @if (auth()->user()->isAdmin())
                <x-button :href="route('kos.create')">Tambah kos</x-button>
            @endif
        </x-slot:actions>
    </x-page-header>

    @if ($kosList->isEmpty())
        <x-empty-state title="Belum ada kos" description="Tambahkan kos pertama agar Anda dapat mulai mengelola kamar dan booking.">
            @if (auth()->user()->isAdmin())
                <x-button :href="route('kos.create')">Tambah kos</x-button>
            @endif
        </x-empty-state>
    @else
        <div class="grid gap-4 lg:grid-cols-2">
            @foreach ($kosList as $kos)
                <x-data-card :title="$kos->name" :subtitle="$kos->user?->name">
                    <x-slot:details>
                        @if ($activeKos?->is($kos))
                            <span class="inline-flex rounded-full bg-success-soft px-3 py-1 text-xs font-bold text-ink">Kos aktif</span>
                        @else
                            <form method="POST" action="{{ route('kos.activate', $kos) }}">
                                @csrf
                                <x-button type="submit" variant="outline">Pilih kos ini</x-button>
                            </form>
                        @endif
                    </x-slot:details>
                </x-data-card>
            @endforeach
        </div>
    @endif
@endsection
