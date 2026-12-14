@extends('layouts.app')

@section('title', 'Kamar - huni')

@section('content')
    <x-page-header title="Kamar kos" subtitle="Kelola informasi dan ketersediaan kamar di satu tempat. Status kamar berubah melalui proses booking.">
        <x-slot:actions>
            <x-button :href="route('rooms.create')">
                <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
                Tambah kamar
            </x-button>
        </x-slot:actions>
    </x-page-header>

    <div class="mb-6 grid gap-4 sm:grid-cols-2">
        <x-stat-card label="Semua kamar" :value="$roomCount" detail="Jumlah kamar terdaftar" icon='<svg viewBox="0 0 24 24" class="size-6" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 20V8l9-5 9 5v12M3 14h18M6 20v-3m12 3v-3"/></svg>' />
        <x-stat-card label="Kamar tersedia" :value="$availableRoomCount" detail="Siap menerima booking" variant="primary" icon='<svg viewBox="0 0 24 24" class="size-6" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/></svg>' />
    </div>

    <x-table-card :paginator="$rooms" label="kamar">
        <table class="w-full min-w-[760px] text-left">
            <thead class="bg-surface-alt text-xs font-bold uppercase tracking-[0.14em] text-muted">
                <tr><th class="px-5 py-4">Nomor</th><th class="px-5 py-4">Tipe</th><th class="px-5 py-4">Harga/bulan</th><th class="px-5 py-4">Fasilitas</th><th class="px-5 py-4">Status</th><th class="px-5 py-4 text-right">Aksi</th></tr>
            </thead>
            <tbody class="divide-y divide-neutral/60 text-sm">
            @forelse ($rooms as $room)
                <tr class="transition hover:bg-page/70">
                    <td class="px-5 py-4 font-bold text-ink">{{ $room->room_number }}</td>
                    <td class="px-5 py-4 text-muted">{{ $room->type }}</td>
                    <td class="px-5 py-4 font-extrabold text-indigo">Rp{{ number_format($room->price_per_month, 0, ',', '.') }}</td>
                    <td class="max-w-xs px-5 py-4 text-muted">{{ $room->facilities ?: '—' }}</td>
                    <td class="px-5 py-4">
                        @php
                            $activeBooking = $room->status === \App\Models\Room::STATUS_BOOKED ? $room->bookings->first() : null;
                        @endphp
                        @if ($activeBooking && $activeBooking->tenant)
                            <button
                                type="button"
                                data-booking-detail="{{ json_encode([
                                    'room' => $room->room_number . ' — ' . $room->type,
                                    'tenant_name' => $activeBooking->tenant->name,
                                    'tenant_phone' => $activeBooking->tenant->phone,
                                    'tenant_id_number' => $activeBooking->tenant->id_number,
                                    'start_date' => $activeBooking->start_date->locale('id')->translatedFormat('l, d F Y'),
                                    'duration' => $activeBooking->duration_months . ' bulan',
                                    'down_payment' => 'Rp' . number_format($activeBooking->down_payment, 0, ',', '.'),
                                    'edit_url' => route('bookings.edit', $activeBooking),
                                ]) }}"
                                title="Klik untuk melihat detail pemesan"
                                class="cursor-pointer rounded-lg transition hover:ring-2 hover:ring-primary/35"
                            >
                                <x-badge :status="$room->status" :label="ucfirst($room->status)" />
                            </button>
                        @else
                            <x-badge :status="$room->status" :label="ucfirst($room->status)" />
                        @endif
                    </td>
                    <td class="px-5 py-4">
                        <div class="flex justify-end gap-2">
                            <x-button variant="icon" :href="route('rooms.edit', $room)" ariaLabel="Ubah kamar {{ $room->room_number }}">
                                <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m14 5 5 5M4 20l4.5-1 10-10a2.1 2.1 0 0 0-3-3l-10 10L4 20Z"/></svg>
                            </x-button>
                            <form method="POST" action="{{ route('rooms.destroy', $room) }}" data-confirm-delete="kamar {{ $room->room_number }}">
                                @csrf @method('DELETE')
                                <x-button type="submit" variant="icon" ariaLabel="Hapus kamar {{ $room->room_number }}">
                                    <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6m4-6v6M6 7l1 14h10l1-14M9 7V4h6v3"/></svg>
                                </x-button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="p-5"><x-empty-state title="Belum ada kamar" description="Tambahkan data kamar agar dapat mulai menerima booking." /></td></tr>
            @endforelse
            </tbody>
        </table>
    </x-table-card>

    <div data-modal data-booking-detail-modal class="fixed inset-0 z-50 hidden flex items-center justify-center bg-ink/40 p-4 backdrop-blur-xs" role="dialog" aria-modal="true" aria-labelledby="booking-detail-title">
        <div class="w-full max-w-md rounded-2xl border border-neutral/70 bg-surface p-6 shadow-soft">
            <div class="flex items-start justify-between gap-4 border-b border-neutral/60 pb-4">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-muted">Detail pemesan</p>
                    <h2 id="booking-detail-title" data-bd="room" class="mt-1 text-lg font-extrabold text-ink">Kamar</h2>
                </div>
                <button type="button" data-modal-close aria-label="Tutup detail pemesan" class="icon-button">
                    <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M6 6l12 12M18 6 6 18"/></svg>
                </button>
            </div>
            <dl class="mt-4 grid grid-cols-2 gap-3 rounded-xl border border-neutral/50 bg-page/75 p-4 text-sm">
                <div class="col-span-2">
                    <dt class="text-[11px] font-bold uppercase tracking-[0.12em] text-muted">Nama penyewa</dt>
                    <dd data-bd="tenant_name" class="mt-0.5 text-base font-bold text-ink">—</dd>
                </div>
                <div>
                    <dt class="text-[11px] font-bold uppercase tracking-[0.12em] text-muted">No. HP</dt>
                    <dd data-bd="tenant_phone" class="mt-0.5 font-semibold text-ink">—</dd>
                </div>
                <div>
                    <dt class="text-[11px] font-bold uppercase tracking-[0.12em] text-muted">NIK</dt>
                    <dd data-bd="tenant_id_number" class="mt-0.5 break-all font-semibold tabular-nums text-ink">—</dd>
                </div>
                <div>
                    <dt class="text-[11px] font-bold uppercase tracking-[0.12em] text-muted">Tanggal mulai</dt>
                    <dd data-bd="start_date" class="mt-0.5 font-semibold tabular-nums text-ink">—</dd>
                </div>
                <div>
                    <dt class="text-[11px] font-bold uppercase tracking-[0.12em] text-muted">Durasi</dt>
                    <dd data-bd="duration" class="mt-0.5 font-semibold text-ink">—</dd>
                </div>
                <div class="col-span-2 border-t border-neutral/60 pt-3">
                    <dt class="text-[11px] font-bold uppercase tracking-[0.12em] text-muted">Uang muka (DP)</dt>
                    <dd data-bd="down_payment" class="mt-0.5 text-lg font-extrabold text-primary-dark">—</dd>
                </div>
            </dl>
            <div class="mt-5 flex items-center justify-end gap-2">
                <x-button type="button" variant="secondary" data-modal-close>Tutup</x-button>
                <a data-bd-link href="#" class="inline-flex items-center justify-center rounded-xl bg-primary px-4 py-2.5 text-sm font-bold text-white shadow-primary transition hover:bg-primary-dark">Ubah booking</a>
            </div>
        </div>
    </div>
@endsection
