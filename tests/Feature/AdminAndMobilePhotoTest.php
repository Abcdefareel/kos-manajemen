<?php

namespace Tests\Feature;

use App\Actions\SetAdminActiveState;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminAndMobilePhotoTest extends TestCase
{
    use RefreshDatabase;

    public function test_superadmin_endpoints_require_authentication_role_and_ability(): void
    {
        $this->getJson('/api/v1/superadmin/admins')->assertUnauthorized();

        $admin = User::factory()->create(['role' => 'admin']);
        $admin->kos()->create(['name' => 'Kos Mawar']);
        $adminToken = $admin->createToken('admin', ['rooms:manage'])->plainTextToken;
        $superadmin = User::factory()->create(['role' => 'superadmin']);
        $owner = User::factory()->create(['role' => 'admin']);
        $owner->kos()->create(['name' => 'Kos Melati']);

        $this->withToken($adminToken)->getJson('/api/v1/superadmin/admins')
            ->assertForbidden()
            ->assertJsonPath('message', 'Anda tidak memiliki izin untuk mengakses fitur ini.');

        auth()->forgetGuards();
        $withoutAbility = $superadmin->createToken('missing-ability', ['rooms:manage'])->plainTextToken;
        $this->withToken($withoutAbility)->getJson('/api/v1/superadmin/admins')->assertForbidden();

        auth()->forgetGuards();
        $superadminToken = $superadmin->createToken('superadmin', [
            'rooms:manage',
            'tenants:manage',
            'bookings:manage',
            'superadmin:manage',
        ])->plainTextToken;

        $this->withToken($superadminToken)->getJson('/api/v1/superadmin/admins?search='.$owner->email)
            ->assertOk()
            ->assertJsonPath('data.0.email', $owner->email)
            ->assertJsonPath('data.0.kos_count', 1);
        $this->withToken($superadminToken)->getJson('/api/v1/superadmin/kos?search=Melati')
            ->assertOk()
            ->assertJsonPath('data.0.owner.name', $owner->name);

    }

    public function test_superadmin_can_access_minimal_web_administration_pages(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get(route('superadmin.admins.index'))->assertForbidden();

        $superadmin = User::factory()->create(['role' => 'superadmin']);
        $this->assertTrue($superadmin->is_active);

        auth()->forgetGuards();
        $response = $this->actingAs($superadmin)->get(route('superadmin.admins.index'));
        $this->assertSame(200, $response->status(), $response->content());
        $this->get(route('superadmin.kos.index'))->assertOk();
    }

    public function test_admin_cannot_select_or_read_another_admins_kos_tenant_or_photo(): void
    {
        Storage::fake('local');
        $adminA = User::factory()->create(['role' => 'admin']);
        $kosA = $adminA->kos()->create(['name' => 'Kos A']);
        $adminB = User::factory()->create(['role' => 'admin']);
        $kosB = $adminB->kos()->create(['name' => 'Kos B']);
        $tenantB = Tenant::create([
            'kos_id' => $kosB->id,
            'name' => 'Penghuni B',
            'phone' => '0811111111',
            'id_number' => 'ID-B-001',
            'id_photo_path' => 'tenant-ids/private.jpg',
        ]);
        Storage::disk('local')->put($tenantB->id_photo_path, 'fake image content');
        $token = $adminA->createToken('admin')->plainTextToken;

        $this->withToken($token)->withHeader('X-Kos-Id', (string) $kosB->id)
            ->getJson('/api/v1/rooms')
            ->assertForbidden()
            ->assertJsonPath('message', 'Anda tidak memiliki akses ke kos ini.');
        $this->withToken($token)->withHeader('X-Kos-Id', (string) $kosA->id)
            ->getJson('/api/v1/tenants/'.$tenantB->id)
            ->assertNotFound();
        $this->withToken($token)->withHeader('X-Kos-Id', (string) $kosA->id)
            ->get('/api/v1/tenants/'.$tenantB->id.'/id-photo', ['Accept' => 'application/json'])
            ->assertNotFound();

        $this->actingAs($adminA)->post(route('kos.activate', $kosB))->assertForbidden();
    }

    public function test_disabling_admin_revokes_tokens_and_inactive_accounts_cannot_login(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $admin->kos()->create(['name' => 'Kos Nonaktif']);
        $adminToken = $admin->createToken('phone')->plainTextToken;
        $superadmin = User::factory()->create(['role' => 'superadmin']);
        $superadminToken = $superadmin->createToken('web', ['superadmin:manage'])->plainTextToken;

        $this->withToken($superadminToken)->patchJson('/api/v1/superadmin/admins/'.$admin->id.'/status', [
            'is_active' => false,
        ])->assertOk()
            ->assertJsonPath('data.is_active', false);

        $this->assertDatabaseCount('personal_access_tokens', 1);
        auth()->forgetGuards();
        $this->withToken($adminToken)->getJson('/api/v1/rooms')->assertUnauthorized();
        $this->postJson('/api/v1/auth/login', [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertForbidden()
            ->assertJsonPath('message', 'Akun ini tidak aktif.');
        auth()->forgetGuards();
        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->withToken($superadminToken)->patchJson('/api/v1/superadmin/admins/'.$superadmin->id.'/status', [
            'is_active' => false,
        ])->assertForbidden()
            ->assertJsonPath('message', 'Superadmin tidak dapat menonaktifkan akunnya sendiri.');
        $this->assertTrue($superadmin->fresh()->is_active);
    }

    public function test_api_login_issues_distinct_admin_and_superadmin_abilities(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $superadmin = User::factory()->create(['role' => 'superadmin']);

        $this->postJson('/api/v1/auth/login', [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertOk();
        $this->postJson('/api/v1/auth/login', [
            'email' => $superadmin->email,
            'password' => 'password',
        ])->assertOk();

        $this->assertNotContains('superadmin:manage', $admin->tokens()->firstOrFail()->abilities);
        $this->assertContains('superadmin:manage', $superadmin->tokens()->firstOrFail()->abilities);
    }

    public function test_mobile_photo_upload_validates_replaces_and_serves_private_photo(): void
    {
        Storage::fake('local');
        $admin = User::factory()->create(['role' => 'admin']);
        $kos = $admin->kos()->create(['name' => 'Kos Foto']);
        $tenant = Tenant::create([
            'kos_id' => $kos->id,
            'name' => 'Dina',
            'phone' => '08123456789',
            'id_number' => 'ID-FOTO-001',
        ]);
        $token = $admin->createToken('android')->plainTextToken;
        $endpoint = '/api/v1/tenants/'.$tenant->id.'/id-photo';

        $this->get($endpoint, ['Accept' => 'application/json'])->assertUnauthorized();
        $this->withToken($token)->post($endpoint, [], ['Accept' => 'application/json'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('id_photo');

        auth()->forgetGuards();
        $invalidTextFile = UploadedFile::fake()->createWithContent('script.jpg', '<?php echo "not an image";');
        $invalidTextResponse = $this->withToken($token)->post($endpoint, [
            'id_photo' => $invalidTextFile,
        ], ['Accept' => 'application/json']);
        $this->assertSame(422, $invalidTextResponse->status(), $invalidTextResponse->content());

        auth()->forgetGuards();
        $oversizedPhoto = $this->jpeg('large.jpg')->size(2049);
        $this->withToken($token)->post($endpoint, [
            'id_photo' => $oversizedPhoto,
        ], ['Accept' => 'application/json'])
            ->assertStatus(413)
            ->assertJsonPath('message', 'Ukuran foto terlalu besar. Ukuran maksimal 2 MB.');

        auth()->forgetGuards();
        $firstPhoto = $this->jpeg('camera.jpg')->size(100);
        $firstResponse = $this->withToken($token)->post($endpoint, [
            'id_photo' => $firstPhoto,
            'sumber_foto' => 'kamera',
        ], ['Accept' => 'application/json'])
            ->assertOk()
            ->assertJsonPath('data.has_id_photo', true)
            ->assertJsonPath('data.sumber_foto', 'kamera');
        $oldPath = $tenant->fresh()->id_photo_path;
        Storage::disk('local')->assertExists($oldPath);

        auth()->forgetGuards();
        $this->withToken($token)->get($endpoint, ['Accept' => 'application/json'])
            ->assertOk()
            ->assertHeader('Content-Type', 'image/jpeg')
            ->assertHeader('Cache-Control', 'no-store, private');

        auth()->forgetGuards();
        $secondPhoto = $this->jpeg('gallery.jpg')->size(120);
        $this->withToken($token)->post($endpoint, [
            'id_photo' => $secondPhoto,
            'sumber_foto' => 'galeri',
        ], ['Accept' => 'application/json'])
            ->assertOk()
            ->assertJsonPath('data.sumber_foto', 'galeri')
            ->assertJsonPath('data.has_id_photo', true);
        Storage::disk('local')->assertMissing($oldPath);
        Storage::disk('local')->assertExists($tenant->fresh()->id_photo_path);
        $this->assertStringContainsString('/api/v1/tenants/'.$tenant->id.'/id-photo', $firstResponse->json('data.id_photo_url'));
    }

    private function jpeg(string $name): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, base64_decode(
            '/9j/4AAQSkZJRgABAQAAAQABAAD/2wBDAP//////////////////////////////////////////////////////////////////////////////////////2wBDAf//////////////////////////////////////////////////////////////////////////////////////wAARCAABAAEDASIAAhEBAxEB/8QAFQABAQAAAAAAAAAAAAAAAAAAAAb/xAAUEAEAAAAAAAAAAAAAAAAAAAAA/9oADAMBAAIQAxAAAAH/xAAUEAEAAAAAAAAAAAAAAAAAAAAA/9oACAEBAAEFAqf/xAAUEQEAAAAAAAAAAAAAAAAAAAAA/9oACAEDAQE/AV//xAAUEQEAAAAAAAAAAAAAAAAAAAAA/9oACAECAQE/AV//xAAUEAEAAAAAAAAAAAAAAAAAAAAA/9oACAEBAAY/Ao//xAAUEAEAAAAAAAAAAAAAAAAAAAAA/9oACAEBAAE/IT//2Q=='
        ));
    }

    public function test_mobile_photo_upload_cannot_target_another_kos(): void
    {
        Storage::fake('local');
        $adminA = User::factory()->create(['role' => 'admin']);
        $kosA = $adminA->kos()->create(['name' => 'Kos Upload A']);
        $adminB = User::factory()->create(['role' => 'admin']);
        $kosB = $adminB->kos()->create(['name' => 'Kos Upload B']);
        $tenantB = Tenant::create([
            'kos_id' => $kosB->id,
            'name' => 'Tenant B',
            'phone' => '08123456789',
            'id_number' => 'ID-UPLOAD-B',
        ]);
        $token = $adminA->createToken('android')->plainTextToken;

        $this->withToken($token)->withHeader('X-Kos-Id', (string) $kosB->id)
            ->post('/api/v1/tenants/'.$tenantB->id.'/id-photo', [
                'id_photo' => $this->jpeg('private.jpg'),
            ], ['Accept' => 'application/json'])
            ->assertForbidden();
        $this->withToken($token)->withHeader('X-Kos-Id', (string) $kosA->id)
            ->post('/api/v1/tenants/'.$tenantB->id.'/id-photo', [
                'id_photo' => $this->jpeg('private.jpg'),
            ], ['Accept' => 'application/json'])
            ->assertNotFound();
    }

    public function test_oversized_api_post_returns_a_clear_413_response(): void
    {
        $response = $this->withServerVariables([
            'CONTENT_LENGTH' => (string) PHP_INT_MAX,
        ])->postJson('/api/v1/tenants/1/id-photo', []);

        $response->assertStatus(413)
            ->assertJsonPath('message', 'Ukuran request terlalu besar. Ukuran foto maksimal 2 MB.');
    }

    public function test_superadmin_cannot_disable_the_last_active_superadmin(): void
    {
        $actor = User::factory()->create(['role' => 'superadmin', 'is_active' => false]);
        $lastSuperadmin = User::factory()->create(['role' => 'superadmin']);

        try {
            app(SetAdminActiveState::class)->execute($actor, $lastSuperadmin, false);
            $this->fail('Last active superadmin should not be deactivated.');
        } catch (AuthorizationException $exception) {
            $this->assertSame('Superadmin aktif terakhir tidak dapat dinonaktifkan.', $exception->getMessage());
        }
    }
}
