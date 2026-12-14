@extends('layouts.app')

@section('title', $room->exists ? 'Ubah Kamar - huni' : 'Tambah Kamar - huni')

@section('content')
    <x-modal :title="$room->exists ? 'Perbarui kamar' : 'Tambahkan kamar'" subtitle="Lengkapi detail kamar. Status ketersediaan dikelola melalui booking." :cancel-url="route('rooms.index')">
        <form method="POST" action="{{ $room->exists ? route('rooms.update', $room) : route('rooms.store') }}" class="space-y-3.5">
            @csrf
            @if ($room->exists) @method('PUT') @endif
            <div class="grid gap-3.5 sm:grid-cols-2">
                <x-input name="room_number" label="Nomor kamar" :value="$room->room_number" placeholder="Contoh: A01" maxlength="50" :required="true" />
                <x-input name="type" label="Tipe kamar" :value="$room->type" placeholder="Contoh: Standard" maxlength="100" :required="true" />
            </div>
            <x-input name="price_per_month" label="Harga per bulan (rupiah)" type="number" :value="$room->price_per_month" placeholder="750000" min="0" step="1" :required="true" />
            <div>
                <label for="facilities" class="mb-1.5 block text-xs font-bold uppercase tracking-[0.12em] text-muted">Fasilitas</label>
                <textarea id="facilities" name="facilities" rows="2" placeholder="Tuliskan fasilitas kamar" class="w-full rounded-xl bg-surface-alt px-4 py-2.5 text-sm text-ink placeholder:text-muted/70 transition focus:ring-4 focus:ring-pink/50">{{ old('facilities', $room->facilities) }}</textarea>
                @error('facilities')<p class="mt-1.5 text-xs font-semibold text-danger" role="alert">{{ $message }}</p>@enderror
            </div>
            @if ($room->exists)
                <p class="flex items-center gap-2 text-xs font-medium text-muted">Status saat ini: <x-badge :status="$room->status" :label="ucfirst($room->status)" /></p>
            @endif
            <div class="flex items-center justify-end gap-2.5 border-t border-neutral/60 pt-3.5">
                <x-button variant="outline" :href="route('rooms.index')">Batal</x-button>
                <x-button type="submit">Simpan kamar</x-button>
            </div>
        </form>
    </x-modal>
@endsection
