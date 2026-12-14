@extends('layouts.app')

@section('title', 'Kelola admin - huni')

@section('content')
    <x-page-header title="Kelola akun admin" subtitle="Aktifkan atau nonaktifkan akses pemilik kos. Menonaktifkan akun akan mencabut semua token API.">
        <x-slot:actions>
            <x-button :href="route('superadmin.kos.index')" variant="outline">Daftar semua kos</x-button>
        </x-slot:actions>
    </x-page-header>

    <form method="GET" action="{{ route('superadmin.admins.index') }}" class="mb-5 flex max-w-xl gap-3">
        <x-input name="search" label="Cari admin" :value="$search" placeholder="Nama atau email" />
        <x-button type="submit" class="self-end">Cari</x-button>
    </form>

    <x-table-card :paginator="$admins" label="akun admin">
        <table class="w-full min-w-[700px] text-left text-sm">
            <thead class="bg-surface-alt text-xs uppercase tracking-wide text-muted">
                <tr>
                    <th class="px-5 py-4">Admin</th>
                    <th class="px-5 py-4">Jumlah kos</th>
                    <th class="px-5 py-4">Status</th>
                    <th class="px-5 py-4">Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-neutral">
                @forelse ($admins as $admin)
                    <tr>
                        <td class="px-5 py-4">
                            <span class="block font-bold text-ink">{{ $admin->name }}</span>
                            <span class="text-muted">{{ $admin->email }}</span>
                        </td>
                        <td class="px-5 py-4">{{ $admin->kos_count }}</td>
                        <td class="px-5 py-4">{{ $admin->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                        <td class="px-5 py-4">
                            <form method="POST" action="{{ route('superadmin.admins.status', $admin) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="is_active" value="{{ $admin->is_active ? '0' : '1' }}">
                                <x-button type="submit" :variant="$admin->is_active ? 'outline' : 'primary'">
                                    {{ $admin->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </x-button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-5 py-8 text-center text-muted">Belum ada akun admin.</td></tr>
                @endforelse
            </tbody>
        </table>
    </x-table-card>
@endsection
