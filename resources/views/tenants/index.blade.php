@extends('layouts.app')

@section('title', 'Penyewa - huni')

@section('content')
    <x-page-header title="Data penyewa" subtitle="Simpan informasi penghuni dan lihat dokumen identitas dengan aman.">
        <x-slot:actions>
            <x-button :href="route('tenants.create')">
                <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
                Tambah penyewa
            </x-button>
        </x-slot:actions>
    </x-page-header>

    <div class="mb-6 grid gap-4 sm:grid-cols-2">
        <x-stat-card label="Penyewa terdaftar" :value="$tenantCount" detail="Semua profil penyewa" icon='<svg viewBox="0 0 24 24" class="size-6" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="9" cy="8" r="4"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.5 21a6.5 6.5 0 0 1 13 0M16 4.5a4 4 0 0 1 0 7.5m2 3a5.5 5.5 0 0 1 3.5 5"/></svg>' />
        <x-stat-card label="Hasil ditampilkan" :value="$tenants->total()" detail="Sesuai pencarian saat ini" variant="primary" icon='<svg viewBox="0 0 24 24" class="size-6" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="10.8" cy="10.8" r="6.8"/><path stroke-linecap="round" d="m16 16 4.5 4.5"/></svg>' />
    </div>

    <x-filter-bar class="mb-6">
        <form method="GET" action="{{ route('tenants.index') }}" class="flex flex-col gap-3 sm:flex-row">
            <x-input name="search" label="Cari nama penyewa" :value="$search" placeholder="Ketik nama penyewa" class="flex-1" />
            <div class="flex items-end gap-2">
                <x-button type="submit">Cari</x-button>
                @if ($search !== '')<x-button variant="outline" :href="route('tenants.index')">Reset</x-button>@endif
            </div>
        </form>
    </x-filter-bar>

    @if ($tenants->count())
        <div class="grid gap-4 lg:grid-cols-2">
            @foreach ($tenants as $tenant)
                @php
                    $initials = collect(preg_split('/\s+/', trim($tenant->name)))
                        ->filter()
                        ->take(2)
                        ->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))
                        ->implode('');
                @endphp
                <x-data-card :title="$tenant->name" :subtitle="$tenant->phone" :initials="$initials">
                    <x-slot:details>
                        <dl class="grid grid-cols-1 gap-3 rounded-xl border border-neutral/50 bg-page/75 px-4 py-3 text-sm sm:grid-cols-2">
                            <div>
                                <dt class="text-[11px] font-bold uppercase tracking-[0.12em] text-muted">Nomor identitas</dt>
                                <dd class="mt-1 break-all font-semibold tabular-nums text-ink">{{ $tenant->id_number }}</dd>
                            </div>
                            <div>
                                <dt class="text-[11px] font-bold uppercase tracking-[0.12em] text-muted">Masuk / keluar</dt>
                                <dd class="mt-1 font-medium tabular-nums text-ink">{{ $tenant->entry_date?->locale('id')->translatedFormat('l, d F Y') ?? '—' }} <span class="text-muted">/</span> {{ $tenant->exit_date?->locale('id')->translatedFormat('l, d F Y') ?? '—' }}</dd>
                            </div>
                        </dl>
                        @if ($tenant->id_photo_path)
                            <div class="mt-3 flex flex-wrap items-center gap-2">
                                <x-button variant="outline" class="!py-1.5 !px-3 !text-xs" :href="route('tenants.id-photo.preview', $tenant)" target="_blank" rel="noopener">
                                    <svg viewBox="0 0 24 24" class="size-3.5" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                    Lihat KTP
                                </x-button>
                                <x-button variant="secondary" class="!py-1.5 !px-3 !text-xs" :href="route('tenants.id-photo', $tenant)">Unduh KTP</x-button>
                            </div>
                        @else
                            <div class="mt-3 inline-flex items-center gap-1.5 rounded-lg bg-surface-alt/80 px-2.5 py-1 text-xs font-medium text-muted">
                                <span class="size-1.5 rounded-full bg-muted/60"></span>
                                Foto KTP belum ditambahkan
                            </div>
                        @endif
                    </x-slot:details>
                    <x-slot:actions>
                        <x-button variant="outline" class="!py-2 !px-3.5 !text-xs" :href="route('tenants.edit', $tenant)">Ubah data</x-button>
                        <form method="POST" action="{{ route('tenants.destroy', $tenant) }}" data-confirm-delete="penyewa {{ $tenant->name }}">
                            @csrf @method('DELETE')
                            <x-button type="submit" variant="icon" ariaLabel="Hapus data penyewa {{ $tenant->name }}">
                                <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6m4-6v6M6 7l1 14h10l1-14M9 7V4h6v3"/></svg>
                            </x-button>
                        </form>
                    </x-slot:actions>
                </x-data-card>
            @endforeach
        </div>
        <div class="mt-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-sm text-muted">Menampilkan {{ $tenants->firstItem() }}–{{ $tenants->lastItem() }} dari {{ $tenants->total() }} penyewa</p>
            <nav aria-label="Pagination" class="flex items-center gap-2">
                @if ($tenants->previousPageUrl())<a href="{{ $tenants->previousPageUrl() }}" class="rounded-lg bg-neutral px-3.5 py-2 text-sm font-bold text-ink">Sebelum</a>@else<span class="rounded-lg bg-neutral/60 px-3.5 py-2 text-sm font-bold text-muted/60">Sebelum</span>@endif
                <span class="px-2 text-xs font-bold text-muted">{{ $tenants->currentPage() }} / {{ $tenants->lastPage() }}</span>
                @if ($tenants->nextPageUrl())<a href="{{ $tenants->nextPageUrl() }}" class="rounded-lg bg-primary px-3.5 py-2 text-sm font-bold text-white shadow-primary">Lanjut</a>@else<span class="rounded-lg bg-primary/40 px-3.5 py-2 text-sm font-bold text-white/80">Lanjut</span>@endif
            </nav>
        </div>
    @else
        <x-empty-state title="Belum ada data penyewa" description="Tambahkan profil penyewa atau ubah kata pencarian.">
            <x-button :href="route('tenants.create')">Tambah penyewa</x-button>
        </x-empty-state>
    @endif
@endsection
