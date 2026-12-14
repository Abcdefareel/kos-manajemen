@extends('layouts.app')

@section('title', $tenant->exists ? 'Ubah Penyewa - huni' : 'Tambah Penyewa - huni')

@section('content')
    <x-modal :title="$tenant->exists ? 'Perbarui profil penyewa' : 'Tambahkan penyewa'" subtitle="Informasi identitas hanya dapat diakses oleh pengguna yang sudah masuk." :cancel-url="route('tenants.index')">
        <form method="POST" enctype="multipart/form-data" action="{{ $tenant->exists ? route('tenants.update', $tenant) : route('tenants.store') }}" class="space-y-3.5">
            @csrf
            @if ($tenant->exists) @method('PUT') @endif
            <x-input name="name" label="Nama lengkap" :value="$tenant->name" placeholder="Nama sesuai identitas" maxlength="255" :required="true" />
            <div class="grid gap-3.5 sm:grid-cols-2">
                <x-input name="phone" label="Nomor HP" :value="$tenant->phone" placeholder="08xxxxxxxxxx" maxlength="50" :required="true" />
                <x-input name="id_number" label="Nomor identitas" :value="$tenant->id_number" placeholder="Nomor KTP" maxlength="100" :required="true" />
            </div>
            <div class="grid gap-3.5 sm:grid-cols-2">
                <x-input name="entry_date" label="Tanggal masuk (opsional)" type="date" :value="$tenant->entry_date?->format('Y-m-d')" />
                <x-input name="exit_date" label="Tanggal keluar (opsional)" type="date" :value="$tenant->exit_date?->format('Y-m-d')" />
            </div>
            <x-upload-zone name="id_photo" label="Foto KTP" hint="Format gambar, maksimal 5 MB. Disimpan privat." />
            @if ($tenant->id_photo_path)
                <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl bg-surface-alt px-3.5 py-2.5">
                    <span class="text-xs font-semibold text-ink">Foto KTP tersimpan</span>
                    <div class="flex items-center gap-2">
                        <x-button variant="outline" class="!px-3 !py-1.5 !text-xs" :href="route('tenants.id-photo.preview', $tenant)" target="_blank" rel="noopener">Lihat</x-button>
                        <x-button variant="secondary" class="!px-3 !py-1.5 !text-xs" :href="route('tenants.id-photo', $tenant)">Unduh</x-button>
                    </div>
                </div>
            @endif
            <div class="flex items-center justify-end gap-2.5 border-t border-neutral/60 pt-3.5">
                <x-button variant="outline" :href="route('tenants.index')">Batal</x-button>
                <x-button type="submit">Simpan penyewa</x-button>
            </div>
        </form>
    </x-modal>
@endsection
