@extends('layouts.app')

@section('title', 'Dashboard - huni')

@section('content')
    <x-page-header title="Dashboard" subtitle="Ringkasan ketersediaan kamar, penyewa, dan booking terbaru.">
        <x-slot:actions>
            <x-button variant="yellow" :href="route('bookings.create')">
                <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
                Buat booking
            </x-button>
        </x-slot:actions>
    </x-page-header>

    <div class="mb-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Kamar kosong" :value="$emptyRoomCount" detail="Siap dibooking" icon='<svg viewBox="0 0 24 24" class="size-6" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 20V8l9-5 9 5v12M3 14h18M6 20v-3m12 3v-3"/></svg>' />
        <x-stat-card label="Kamar dipesan" :value="$bookedRoomCount" detail="Menunggu check-in" variant="primary" icon='<svg viewBox="0 0 24 24" class="size-6" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="16" rx="3"/><path stroke-linecap="round" d="M16 3v4M8 3v4M3 10h18"/></svg>' />
        <x-stat-card label="Kamar terisi" :value="$occupiedRoomCount" detail="Sedang dihuni" icon='<svg viewBox="0 0 24 24" class="size-6" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/></svg>' />
        <x-stat-card label="Perbaikan" :value="$repairRoomCount" detail="Sedang dirawat" icon='<svg viewBox="0 0 24 24" class="size-6" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M14.7 6.3a4 4 0 0 0-5.4 5.4L4 17l3 3 5.3-5.3a4 4 0 0 0 5.4-5.4l-2.5 2.5-2.5-2.5 2-3Z"/></svg>' />
    </div>

    <div class="mb-6 grid gap-4 sm:grid-cols-2">
        <x-stat-card label="Total penyewa" :value="$tenantCount" detail="Profil penyewa terdaftar" icon='<svg viewBox="0 0 24 24" class="size-6" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="9" cy="8" r="4"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.5 21a6.5 6.5 0 0 1 13 0M16 4.5a4 4 0 0 1 0 7.5m2 3a5.5 5.5 0 0 1 3.5 5"/></svg>' />
        <x-stat-card label="Booking aktif" :value="$activeBookingCount" detail="Status dipesan saat ini" icon='<svg viewBox="0 0 24 24" class="size-6" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m8 15 2.5 2.5L16 12"/><rect x="3" y="5" width="18" height="16" rx="3"/></svg>' />
    </div>

    <section class="overflow-hidden rounded-2xl bg-surface shadow-soft">
        <div class="flex items-center justify-between gap-4 border-b border-neutral/60 px-5 py-4 sm:px-6">
            <div>
                <h2 class="text-base font-extrabold text-ink">Booking terbaru</h2>
                <p class="text-xs text-muted">5 pemesanan terakhir pada kos ini.</p>
            </div>
            <x-button variant="outline" :href="route('bookings.index')">Lihat semua</x-button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[680px] text-left">
                <thead class="bg-surface-alt text-xs font-bold uppercase tracking-[0.14em] text-muted">
                    <tr>
                        <th class="px-5 py-3.5">Tanggal mulai</th>
                        <th class="px-5 py-3.5">Kamar</th>
                        <th class="px-5 py-3.5">Penyewa</th>
                        <th class="px-5 py-3.5">Uang muka</th>
                        <th class="px-5 py-3.5">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral/60 text-sm">
                    @forelse ($recentBookings as $booking)
                        <tr class="transition hover:bg-page/70">
                            <td class="whitespace-nowrap px-5 py-4 font-semibold text-ink">{{ $booking->start_date->locale('id')->translatedFormat('l, d F Y') }}</td>
                            <td class="px-5 py-4 font-bold text-ink">{{ $booking->room->room_number }}</td>
                            <td class="px-5 py-4 text-ink">{{ $booking->tenant->name }}</td>
                            <td class="whitespace-nowrap px-5 py-4 font-extrabold text-indigo">Rp{{ number_format($booking->down_payment, 0, ',', '.') }}</td>
                            <td class="px-5 py-4"><x-badge :status="$booking->status" :label="ucfirst($booking->status)" /></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-5">
                                <x-empty-state title="Belum ada booking" description="Booking terbaru akan muncul di sini setelah dibuat.">
                                    <x-button variant="yellow" :href="route('bookings.create')">Buat booking</x-button>
                                </x-empty-state>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
