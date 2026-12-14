<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['rooms', 'tenants', 'bookings'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table): void {
                $table->foreignId('kos_id')->nullable()->constrained('kos')->restrictOnDelete();
            });
        }

        $hasLegacyData = DB::table('rooms')->exists()
            || DB::table('tenants')->exists()
            || DB::table('bookings')->exists();

        if ($hasLegacyData) {
            $admin = DB::table('users')->where('role', 'admin')->orderBy('id')->first();

            if (! $admin) {
                throw new RuntimeException('Data kos lama tidak dapat dipindahkan: buat akun admin terlebih dahulu, lalu jalankan migrasi ulang.');
            }

            $kos = DB::table('kos')->where('user_id', $admin->id)->orderBy('id')->first();

            if (! $kos) {
                $kosId = DB::table('kos')->insertGetId([
                    'user_id' => $admin->id,
                    'name' => 'Kos Utama',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                $kosId = $kos->id;
            }

            foreach (['rooms', 'tenants', 'bookings'] as $tableName) {
                DB::table($tableName)->whereNull('kos_id')->update(['kos_id' => $kosId]);
            }
        }

        Schema::table('rooms', function (Blueprint $table): void {
            $table->unsignedBigInteger('kos_id')->nullable(false)->change();
            $table->dropUnique('rooms_room_number_unique');
            $table->unique(['kos_id', 'room_number']);
        });

        Schema::table('tenants', function (Blueprint $table): void {
            $table->unsignedBigInteger('kos_id')->nullable(false)->change();
            $table->dropUnique('tenants_id_number_unique');
            $table->unique(['kos_id', 'id_number']);
        });

        Schema::table('bookings', function (Blueprint $table): void {
            $table->unsignedBigInteger('kos_id')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        $roomsHaveDuplicateNumbers = DB::table('rooms')
            ->select('room_number')
            ->groupBy('room_number')
            ->havingRaw('COUNT(*) > 1')
            ->exists();
        $tenantsHaveDuplicateIdNumbers = DB::table('tenants')
            ->select('id_number')
            ->groupBy('id_number')
            ->havingRaw('COUNT(*) > 1')
            ->exists();

        Schema::table('rooms', function (Blueprint $table): void {
            $table->dropUnique('rooms_kos_id_room_number_unique');
            $table->dropConstrainedForeignId('kos_id');
        });
        if (! $roomsHaveDuplicateNumbers) {
            Schema::table('rooms', function (Blueprint $table): void {
                $table->unique('room_number');
            });
        }

        Schema::table('tenants', function (Blueprint $table): void {
            $table->dropUnique('tenants_kos_id_id_number_unique');
            $table->dropConstrainedForeignId('kos_id');
        });
        if (! $tenantsHaveDuplicateIdNumbers) {
            Schema::table('tenants', function (Blueprint $table): void {
                $table->unique('id_number');
            });
        }

        Schema::table('bookings', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('kos_id');
        });
    }
};
