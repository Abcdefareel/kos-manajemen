<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Room;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RestApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_log_in_receive_a_token_and_revoke_it(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $admin->kos()->create(['name' => 'Kos API']);

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => $admin->email,
            'password' => 'password',
            'device_name' => 'postman',
        ])->assertOk()
            ->assertJsonPath('data.token_type', 'Bearer')
            ->assertJsonPath('data.user.id', $admin->id);

        $token = $response->json('data.token');

        $this->withToken($token)->getJson('/api/v1/rooms')->assertOk();
        $this->withToken($token)->postJson('/api/v1/auth/logout')
            ->assertOk()
            ->assertJsonPath('message', 'Token berhasil dicabut.');

        auth()->forgetGuards();
        $this->withToken($token)->getJson('/api/v1/rooms')->assertUnauthorized();
    }

    public function test_api_requires_admin_authentication_and_rejects_non_admin_users(): void
    {
        $this->getJson('/api/v1/rooms')->assertUnauthorized();

        $tenantUser = User::factory()->create(['role' => 'tenant']);
        $this->postJson('/api/v1/auth/login', [
            'email' => $tenantUser->email,
            'password' => 'password',
        ])->assertForbidden();
        $this->postJson('/api/v1/auth/login', [
            'email' => $tenantUser->email,
            'password' => 'wrong-password',
        ])->assertUnauthorized();

        $this->withToken($tenantUser->createToken('test')->plainTextToken)
            ->getJson('/api/v1/rooms')
            ->assertForbidden();
    }

    public function test_room_api_validates_input_and_does_not_allow_direct_status_changes(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $admin->kos()->create(['name' => 'Kos Kamar']);
        $token = $admin->createToken('test')->plainTextToken;

        $this->withToken($token)->postJson('/api/v1/rooms', [
            'room_number' => 'A-01',
            'type' => 'Standard',
            'price_per_month' => 750000,
            'status' => Room::STATUS_OCCUPIED,
        ])->assertCreated()
            ->assertJsonPath('data.status', Room::STATUS_EMPTY);

        $room = Room::firstOrFail();
        $this->withToken($token)->putJson('/api/v1/rooms/'.$room->id, [
            'room_number' => 'A-01',
            'type' => 'Deluxe',
            'price_per_month' => 900000,
            'status' => Room::STATUS_REPAIR,
        ])->assertOk()
            ->assertJsonPath('data.type', 'Deluxe')
            ->assertJsonPath('data.status', Room::STATUS_EMPTY);

        $this->withToken($token)->postJson('/api/v1/rooms', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['room_number', 'type', 'price_per_month']);
    }

    public function test_tenant_api_supports_search_and_crud(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $admin->kos()->create(['name' => 'Kos Penyewa']);
        $token = $admin->createToken('test')->plainTextToken;

        $response = $this->withToken($token)->postJson('/api/v1/tenants', [
            'name' => 'Siti Aminah',
            'phone' => '0811111111',
            'id_number' => 'ID-API-002',
            'entry_date' => '2026-12-01',
        ])->assertCreated()
            ->assertJsonPath('data.name', 'Siti Aminah')
            ->assertJsonPath('data.id_photo_url', null);
        $tenantId = $response->json('data.id');

        $this->withToken($token)->getJson('/api/v1/tenants?search=Siti')
            ->assertOk()
            ->assertJsonPath('data.0.id', $tenantId);

        $this->withToken($token)->putJson('/api/v1/tenants/'.$tenantId, [
            'name' => 'Siti Aminah Putri',
            'phone' => '0822222222',
            'id_number' => 'ID-API-002',
            'entry_date' => '2026-12-01',
            'exit_date' => '2026-11-30',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('exit_date');

        $this->withToken($token)->deleteJson('/api/v1/tenants/'.$tenantId)->assertNoContent();
        $this->assertDatabaseMissing('tenants', ['id' => $tenantId]);
    }

    public function test_booking_api_updates_room_status_and_cancels_the_booking(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $kos = $admin->kos()->create(['name' => 'Kos Booking']);
        $token = $admin->createToken('test')->plainTextToken;
        $room = Room::create([
            'kos_id' => $kos->id,
            'room_number' => 'B-01',
            'type' => 'Standard',
            'price_per_month' => 650000,
            'status' => Room::STATUS_EMPTY,
        ]);
        $tenant = Tenant::create([
            'kos_id' => $kos->id,
            'name' => 'Ayu Putri',
            'phone' => '08123456789',
            'id_number' => 'ID-API-001',
        ]);
        $payload = [
            'room_id' => $room->id,
            'tenant_id' => $tenant->id,
            'start_date' => '2026-12-01',
            'duration_months' => 3,
            'down_payment' => 150000,
        ];

        $response = $this->withToken($token)->postJson('/api/v1/bookings', $payload)
            ->assertCreated()
            ->assertJsonPath('data.status', Booking::STATUS_BOOKED)
            ->assertJsonPath('data.tenant.id', $tenant->id);
        $bookingId = $response->json('data.id');

        $this->assertSame(Room::STATUS_BOOKED, $room->fresh()->status);
        $this->withToken($token)->deleteJson('/api/v1/rooms/'.$room->id)->assertStatus(409);
        $this->withToken($token)->deleteJson('/api/v1/tenants/'.$tenant->id)->assertStatus(409);
        $this->withToken($token)->postJson('/api/v1/bookings', $payload)
            ->assertUnprocessable()
            ->assertJsonValidationErrors('room_id');

        $this->withToken($token)->patchJson('/api/v1/bookings/'.$bookingId.'/cancel')
            ->assertOk()
            ->assertJsonPath('data.status', Booking::STATUS_CANCELLED);
        $this->assertSame(Room::STATUS_EMPTY, $room->fresh()->status);
    }

    public function test_api_data_is_restricted_to_the_selected_owned_kos(): void
    {
        $owner = User::factory()->create(['role' => 'admin']);
        $firstKos = $owner->kos()->create(['name' => 'Kos Satu']);
        $secondKos = $owner->kos()->create(['name' => 'Kos Dua']);
        $firstKos->rooms()->create([
            'room_number' => '01',
            'type' => 'Standard',
            'price_per_month' => 700000,
        ]);
        $secondRoom = $secondKos->rooms()->create([
            'room_number' => '01',
            'type' => 'Deluxe',
            'price_per_month' => 1000000,
        ]);
        $otherOwnerKos = User::factory()->create(['role' => 'admin'])
            ->kos()->create(['name' => 'Kos Pemilik Lain']);
        $token = $owner->createToken('test')->plainTextToken;

        $this->withToken($token)->getJson('/api/v1/rooms')
            ->assertUnprocessable()
            ->assertJsonPath('message', 'Pilih kos melalui header X-Kos-Id.');

        $this->withToken($token)->withHeader('X-Kos-Id', (string) $firstKos->id)
            ->getJson('/api/v1/rooms')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.room_number', '01')
            ->assertJsonMissing(['type' => 'Deluxe']);

        $this->withToken($token)->withHeader('X-Kos-Id', (string) $firstKos->id)
            ->getJson('/api/v1/rooms/'.$secondRoom->id)
            ->assertNotFound();

        $this->withToken($token)->withHeader('X-Kos-Id', (string) $otherOwnerKos->id)
            ->getJson('/api/v1/rooms')
            ->assertForbidden();
    }
}
