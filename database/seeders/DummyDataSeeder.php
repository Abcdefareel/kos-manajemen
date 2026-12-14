<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Kos;
use App\Models\Room;
use App\Models\Tenant;
use Illuminate\Database\Seeder;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        $allKos = Kos::query()->get();
        if ($allKos->isEmpty()) {
            $this->command?->warn('Belum ada data kos. Jalankan DatabaseSeeder terlebih dahulu.');

            return;
        }

        $tenantsTemplate = [
            ['name' => 'Budi Santoso', 'phone' => '081234567801', 'entry_date' => '2026-10-01'],
            ['name' => 'Siti Aminah', 'phone' => '081234567802', 'entry_date' => '2026-10-15'],
            ['name' => 'Andi Pratama', 'phone' => '081234567803', 'entry_date' => '2026-11-01'],
            ['name' => 'Dewi Lestari', 'phone' => '081234567804', 'entry_date' => '2026-11-10'],
            ['name' => 'Rizky Hidayat', 'phone' => '081234567805', 'entry_date' => '2026-12-01'],
            ['name' => 'Nadia Putri', 'phone' => '081234567806', 'entry_date' => '2026-12-05'],
            ['name' => 'Fajar Nugroho', 'phone' => '081234567807', 'entry_date' => '2026-12-10'],
            ['name' => 'Maya Kartika', 'phone' => '081234567808', 'entry_date' => null],
        ];

        $bookingsTemplate = [
            ['room' => '04', 'tenant' => 0, 'start_date' => '2026-12-15', 'duration_months' => 3, 'down_payment' => 250000, 'status' => Booking::STATUS_BOOKED],
            ['room' => '05', 'tenant' => 1, 'start_date' => '2026-12-18', 'duration_months' => 6, 'down_payment' => 300000, 'status' => Booking::STATUS_BOOKED],
            ['room' => '13', 'tenant' => 2, 'start_date' => '2026-12-20', 'duration_months' => 12, 'down_payment' => 500000, 'status' => Booking::STATUS_BOOKED],
            ['room' => '14', 'tenant' => 3, 'start_date' => '2026-12-22', 'duration_months' => 1, 'down_payment' => 400000, 'status' => Booking::STATUS_BOOKED],
            ['room' => '06', 'tenant' => 4, 'start_date' => '2026-11-12', 'duration_months' => 3, 'down_payment' => 200000, 'status' => Booking::STATUS_CANCELLED],
            ['room' => '07', 'tenant' => 5, 'start_date' => '2026-11-25', 'duration_months' => 2, 'down_payment' => 250000, 'status' => Booking::STATUS_CANCELLED],
            ['room' => '15', 'tenant' => 6, 'start_date' => '2026-12-02', 'duration_months' => 4, 'down_payment' => 350000, 'status' => Booking::STATUS_CANCELLED],
        ];

        foreach ($allKos as $kos) {
            $tenants = [];
            foreach ($tenantsTemplate as $index => $item) {
                $idNumber = sprintf('3201%02d010199%04d', $kos->id, $index + 1);
                $tenants[] = Tenant::firstOrCreate(
                    ['id_number' => $idNumber],
                    $item + ['kos_id' => $kos->id, 'exit_date' => null],
                );
            }

            $rooms = Room::query()->where('kos_id', $kos->id)->orderBy('room_number')->get();
            if ($rooms->count() < 12) {
                continue;
            }

            $roomByNumber = $rooms->keyBy('room_number');

            foreach (['01', '02', '03', '11', '12'] as $num) {
                $roomByNumber->get($num)?->update(['status' => Room::STATUS_OCCUPIED]);
            }
            foreach (['04', '05', '13', '14'] as $num) {
                $roomByNumber->get($num)?->update(['status' => Room::STATUS_BOOKED]);
            }
            foreach (['10', '20'] as $num) {
                $roomByNumber->get($num)?->update(['status' => Room::STATUS_REPAIR]);
            }

            foreach ($bookingsTemplate as $item) {
                $room = $roomByNumber->get($item['room']);
                if (! $room) {
                    continue;
                }

                Booking::firstOrCreate(
                    [
                        'kos_id' => $kos->id,
                        'room_id' => $room->id,
                        'tenant_id' => $tenants[$item['tenant']]->id,
                        'start_date' => $item['start_date'],
                    ],
                    [
                        'duration_months' => $item['duration_months'],
                        'down_payment' => $item['down_payment'],
                        'status' => $item['status'],
                    ],
                );
            }
        }
    }
}
