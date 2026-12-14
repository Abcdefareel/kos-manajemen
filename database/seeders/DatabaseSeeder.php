<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $users = [];

        foreach ([
            'superadmin' => [
                'name' => 'Superadmin',
                'email' => env('SUPERADMIN_EMAIL'),
                'password' => env('SUPERADMIN_PASSWORD'),
            ],
            'admin' => [
                'name' => env('ADMIN_NAME') ?: 'Admin Kos',
                'email' => env('ADMIN_EMAIL') ?: (app()->environment('local', 'testing') ? 'admin@gmail.com' : null),
                'password' => env('ADMIN_PASSWORD') ?: (app()->environment('local', 'testing') ? 'admin123' : null),
            ],
        ] as $role => $account) {
            if (! $account['email'] || ! $account['password']) {
                throw new RuntimeException("Set email dan password untuk akun {$role} di environment.");
            }

            $users[$role] = User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make($account['password']),
                ],
            );
            $users[$role]->forceFill(['role' => $role])->save();
        }

        $adminKos = $users['admin']->kos()->orderBy('id')->first()
            ?? $users['admin']->kos()->create(['name' => 'Kos Utama']);

        foreach (range(1, 20) as $number) {
            Room::firstOrCreate(
                ['kos_id' => $adminKos->id, 'room_number' => sprintf('%02d', $number)],
                [
                    'type' => $number <= 10 ? 'Standard' : 'Deluxe',
                    'price_per_month' => $number <= 10 ? 750000 : 1000000,
                    'facilities' => $number <= 10 ? 'Kasur, lemari, kamar mandi luar' : 'Kasur, lemari, kamar mandi dalam',
                    'status' => Room::STATUS_EMPTY,
                ],
            );
        }
    }
}
