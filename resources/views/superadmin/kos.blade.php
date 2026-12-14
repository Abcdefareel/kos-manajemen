@extends('layouts.app')

@section('title', 'Daftar semua kos - huni')

@section('content')
    <x-page-header title="Semua kos" subtitle="Daftar properti kos beserta pemiliknya.">
        <x-slot:actions>
            <x-button :href="route('superadmin.admins.index')" variant="outline">Kelola akun admin</x-button>
        </x-slot:actions>
    </x-page-header>

    <x-table-card :paginator="$kosList" label="kos">
        <table class="w-full min-w-[600px] text-left text-sm">
            <thead class="bg-surface-alt text-xs uppercase tracking-wide text-muted">
                <tr>
                    <th class="px-5 py-4">Nama kos</th>
                    <th class="px-5 py-4">Pemilik</th>
                    <th class="px-5 py-4">Email</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-neutral">
                @forelse ($kosList as $kos)
                    <tr>
                        <td class="px-5 py-4 font-bold text-ink">{{ $kos->name }}</td>
                        <td class="px-5 py-4">{{ $kos->user->name }}</td>
                        <td class="px-5 py-4">{{ $kos->user->email }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="px-5 py-8 text-center text-muted">Belum ada kos.</td></tr>
                @endforelse
            </tbody>
        </table>
    </x-table-card>
@endsection
