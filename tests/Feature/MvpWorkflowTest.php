<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Room;
use App\Models\Tenant;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MvpWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $user = User::factory()->create(['role' => 'admin']);
        $kos = $user->kos()->create(['name' => 'Kos Test']);
        session(['active_kos_id' => $kos->id]);

        return $user;
    }

    private function room(array $attributes = []): Room
    {
        return Room::create($attributes + [
            'kos_id' => session('active_kos_id'),
            'room_number' => '01',
            'type' => 'Standard',
            'price_per_month' => 750000,
            'status' => Room::STATUS_EMPTY,
        ]);
    }

    private function tenant(array $attributes = []): Tenant
    {
        return Tenant::create($attributes + [
            'kos_id' => session('active_kos_id'),
            'name' => 'Budi Santoso',
            'phone' => '08123456789',
            'id_number' => '1234567890123456',
        ]);
    }

    public function test_private_pages_require_login_and_login_works(): void
    {
        $this->get(route('rooms.index'))->assertRedirect(route('login'));
        $user = $this->admin();

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('rooms.index'));
        $this->get(route('rooms.index'))->assertOk();
    }

    public function test_room_form_uses_a_regular_page_card_without_a_blurred_overlay(): void
    {
        $this->actingAs($this->admin())
            ->get(route('rooms.create'))
            ->assertOk()
            ->assertSee('mx-auto w-full max-w-2xl py-4 sm:py-8')
            ->assertDontSee('backdrop-blur');
    }

    public function test_other_roles_are_denied_and_logout_ends_the_session(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'tenant']))
            ->get(route('rooms.index'))
            ->assertForbidden();

        $this->actingAs($this->admin())
            ->post(route('logout'))
            ->assertRedirect(route('login'));
        $this->get(route('rooms.index'))->assertRedirect(route('login'));
    }

    public function test_room_crud_does_not_allow_status_updates_and_restricts_deletion(): void
    {
        $this->actingAs($this->admin());
        $room = $this->room();

        $this->put(route('rooms.update', $room), [
            'room_number' => '01',
            'type' => 'Deluxe',
            'price_per_month' => 900000,
            'status' => Room::STATUS_EMPTY,
        ])->assertRedirect(route('rooms.index'));
        $this->assertSame(Room::STATUS_EMPTY, $room->fresh()->status);

        $this->post(route('bookings.store'), [
            'room_id' => $room->id,
            'tenant_id' => $this->tenant()->id,
            'start_date' => '2026-12-01',
            'duration_months' => 3,
            'down_payment' => 100000,
        ])->assertRedirect(route('bookings.index'));

        $this->delete(route('rooms.destroy', $room))->assertSessionHas('error');
        $this->assertDatabaseHas('rooms', ['id' => $room->id]);
    }

    public function test_booking_lifecycle_updates_room_status_transactionally_and_prevents_double_booking(): void
    {
        $this->actingAs($this->admin());
        $room = $this->room();
        $tenant = $this->tenant();
        $payload = [
            'room_id' => $room->id,
            'tenant_id' => $tenant->id,
            'start_date' => '2026-12-01',
            'duration_months' => 3,
            'down_payment' => 250000,
        ];

        $this->post(route('bookings.store'), $payload)->assertRedirect(route('bookings.index'));
        $booking = Booking::firstOrFail();
        $this->assertSame(Room::STATUS_BOOKED, $room->fresh()->status);

        $this->from(route('bookings.create'))->post(route('bookings.store'), $payload)
            ->assertSessionHasErrors('room_id');
        $this->assertSame(1, Booking::count());

        $otherRoom = $this->room(['room_number' => '02']);
        $this->put(route('bookings.update', $booking), array_replace($payload, ['room_id' => $otherRoom->id]))
            ->assertRedirect(route('bookings.index'));
        $this->assertSame(Room::STATUS_EMPTY, $room->fresh()->status);
        $this->assertSame(Room::STATUS_BOOKED, $otherRoom->fresh()->status);

        $this->patch(route('bookings.cancel', $booking))->assertRedirect(route('bookings.index'));
        $this->assertSame(Booking::STATUS_CANCELLED, $booking->fresh()->status);
        $this->assertSame(Room::STATUS_EMPTY, $otherRoom->fresh()->status);
    }

    public function test_booking_search_and_filters_work(): void
    {
        $this->actingAs($this->admin());
        $room = $this->room();
        $tenant = $this->tenant();
        Booking::create([
            'kos_id' => session('active_kos_id'),
            'room_id' => $room->id,
            'tenant_id' => $tenant->id,
            'start_date' => '2026-12-01',
            'duration_months' => 2,
            'down_payment' => 50000,
            'status' => Booking::STATUS_BOOKED,
        ]);

        $this->get(route('bookings.index', ['search' => 'budi', 'status' => 'dipesan', 'date_from' => '2026-11-01']))
            ->assertOk()->assertSee('Budi Santoso');
        $this->get(route('bookings.index', ['search' => 'not-found']))->assertOk()->assertSee('Belum ada booking');
    }

    public function test_tenant_photo_is_stored_privately_and_requires_login(): void
    {
        Storage::fake('local');
        $this->actingAs($this->admin());

        $this->post(route('tenants.store'), [
            'name' => 'Siti Aminah',
            'phone' => '0811111111',
            'id_number' => '9876543210123456',
            'id_photo' => UploadedFile::fake()->createWithContent('ktp.jpg', base64_decode(
                '/9j/4AAQSkZJRgABAQAAAQABAAD/2wBDAP//////////////////////////////////////////////////////////////////////////////////////2wBDAf//////////////////////////////////////////////////////////////////////////////////////wAARCAABAAEDASIAAhEBAxEB/8QAFQABAQAAAAAAAAAAAAAAAAAAAAb/xAAUEAEAAAAAAAAAAAAAAAAAAAAA/9oADAMBAAIQAxAAAAH/xAAUEAEAAAAAAAAAAAAAAAAAAAAA/9oACAEBAAEFAqf/xAAUEQEAAAAAAAAAAAAAAAAAAAAA/9oACAEDAQE/AV//xAAUEQEAAAAAAAAAAAAAAAAAAAAA/9oACAECAQE/AV//xAAUEAEAAAAAAAAAAAAAAAAAAAAA/9oACAEBAAY/Ao//xAAUEAEAAAAAAAAAAAAAAAAAAAAA/9oACAEBAAE/IT//2Q=='
            )),
        ])->assertRedirect(route('tenants.index'));

        $tenant = Tenant::firstOrFail();
        Storage::disk('local')->assertExists($tenant->id_photo_path);
        $this->get(route('tenants.id-photo.preview', $tenant))
            ->assertOk()
            ->assertHeader('Content-Disposition', 'inline; filename="ktp-'.$tenant->id.'.jpg"')
            ->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->get(route('tenants.id-photo', $tenant))->assertOk();

        auth()->logout();
        $this->get(route('tenants.id-photo.preview', $tenant))->assertRedirect(route('login'));
        $this->get(route('tenants.id-photo', $tenant))->assertRedirect(route('login'));
    }

    public function test_tenant_exit_date_can_be_set_without_an_entry_date(): void
    {
        $this->actingAs($this->admin());

        $this->post(route('tenants.store'), [
            'name' => 'Siti Aminah',
            'phone' => '0811111111',
            'id_number' => '9876543210123456',
            'exit_date' => '2026-12-01',
        ])->assertRedirect(route('tenants.index'));

        $tenant = Tenant::where('id_number', '9876543210123456')->firstOrFail();
        $this->assertNull($tenant->entry_date);
        $this->assertSame('2026-12-01', $tenant->exit_date->format('Y-m-d'));
    }

    public function test_database_seeder_is_repeatable_and_creates_expected_accounts_and_rooms(): void
    {
        $environment = $this->setSeederEnvironment();
        try {
            $this->seed(DatabaseSeeder::class);
            $this->seed(DatabaseSeeder::class);
        } finally {
            $this->restoreEnvironment($environment);
        }

        $this->assertDatabaseCount('users', 2);
        $this->assertDatabaseCount('rooms', 20);
        $this->assertDatabaseHas('users', ['role' => 'superadmin']);
        $this->assertDatabaseHas('users', ['role' => 'admin']);
    }

    public function test_user_can_own_multiple_kos(): void
    {
        $owner = User::factory()->create(['role' => 'admin']);

        $owner->kos()->create(['name' => 'Kos Melati']);
        $owner->kos()->create(['name' => 'Kos Anggrek']);

        $this->assertCount(2, $owner->kos);
        $this->assertDatabaseHas('kos', ['user_id' => $owner->id, 'name' => 'Kos Melati']);
        $this->assertDatabaseHas('kos', ['user_id' => $owner->id, 'name' => 'Kos Anggrek']);
    }

    public function test_owner_registration_creates_an_admin_account_and_first_kos(): void
    {
        $this->get(route('register'))->assertOk()->assertSee('Nama kos pertama');

        $this->post(route('register.store'), [
            'name' => 'Dewi Pemilik',
            'email' => 'dewi@example.test',
            'kos_name' => 'Kos Melati',
            'password' => 'password-aman',
            'password_confirmation' => 'password-aman',
            'role' => 'superadmin',
        ])->assertRedirect(route('bookings.index'));

        $owner = User::where('email', 'dewi@example.test')->firstOrFail();
        $this->assertSame('admin', $owner->role);
        $this->assertDatabaseHas('kos', ['user_id' => $owner->id, 'name' => 'Kos Melati']);
        $this->assertAuthenticatedAs($owner);
        $this->get(route('rooms.index'))->assertOk();
    }

    public function test_owner_data_is_isolated_between_active_kos(): void
    {
        $owner = $this->admin();
        $firstKos = $owner->kos()->firstOrFail();
        $this->actingAs($owner);
        $firstRoom = $this->room();
        $this->get(route('kos.index'))->assertOk()->assertSee('Kos Test');
        $this->get(route('kos.create'))->assertOk();

        $this->post(route('kos.store'), ['name' => 'Kos Kedua'])->assertRedirect(route('bookings.index'));
        $secondKos = $owner->kos()->where('name', 'Kos Kedua')->firstOrFail();
        $this->post(route('rooms.store'), [
            'room_number' => '01',
            'type' => 'Deluxe',
            'price_per_month' => 1000000,
        ])->assertRedirect(route('rooms.index'));

        $this->get(route('rooms.index'))->assertOk()->assertSee('Deluxe');
        $this->assertDatabaseHas('rooms', ['id' => $firstRoom->id, 'kos_id' => $firstKos->id]);
        $this->assertDatabaseHas('rooms', ['room_number' => '01', 'kos_id' => $secondKos->id]);
        $this->get(route('rooms.edit', $firstRoom))->assertNotFound();
    }

    public function test_superadmin_can_select_a_property_without_being_its_owner(): void
    {
        $owner = User::factory()->create(['role' => 'admin']);
        $kos = $owner->kos()->create(['name' => 'Kos Pemilik']);
        $superadmin = User::factory()->create(['role' => 'superadmin']);

        $this->actingAs($superadmin)
            ->post(route('kos.activate', $kos))
            ->assertRedirect(route('bookings.index'));

        $this->get(route('rooms.index'))->assertOk();
    }

    public function test_admin_name_is_configurable_and_superadmin_name_remains_fixed(): void
    {
        $environment = $this->setSeederEnvironment();
        putenv('ADMIN_NAME=Pemilik Kos Melati');

        try {
            $this->seed(DatabaseSeeder::class);
        } finally {
            putenv('ADMIN_NAME');
            $this->restoreEnvironment($environment);
        }

        $this->assertDatabaseHas('users', ['role' => 'admin', 'name' => 'Pemilik Kos Melati']);
        $this->assertDatabaseHas('users', ['role' => 'superadmin', 'name' => 'Superadmin']);
    }

    private function setSeederEnvironment(): array
    {
        $keys = ['SUPERADMIN_EMAIL', 'SUPERADMIN_PASSWORD', 'ADMIN_EMAIL', 'ADMIN_PASSWORD'];
        $previous = [];

        foreach ($keys as $key) {
            $previous[$key] = getenv($key);
            putenv($key.'='.strtolower($key).'-test');
        }

        return $previous;
    }

    private function restoreEnvironment(array $environment): void
    {
        foreach ($environment as $key => $value) {
            putenv($value === false ? $key : $key.'='.$value);
        }
    }
}
