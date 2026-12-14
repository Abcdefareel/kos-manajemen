<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TenantResource;
use App\Models\Tenant;
use App\Support\CurrentKos;
use App\Support\TenantPhotoValidation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class TenantController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);
        $search = trim($filters['search'] ?? '');

        $tenants = CurrentKos::query(Tenant::query())
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $term = '%'.$search.'%';
                    $query->where('name', 'like', $term)
                        ->orWhere('phone', 'like', $term)
                        ->orWhere('id_number', 'like', $term);
                });
            })
            ->orderBy('name')
            ->paginate($filters['per_page'] ?? 15);

        return TenantResource::collection($tenants);
    }

    public function store(Request $request): JsonResponse
    {
        if ($response = $this->oversizedPhotoResponse($request)) {
            return $response;
        }

        $data = $this->validatedData($request);
        $this->storePhoto($request, $data);
        $tenant = Tenant::create($data + ['kos_id' => CurrentKos::id()]);

        return (new TenantResource($tenant))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Tenant $tenant): TenantResource
    {
        CurrentKos::ensure($tenant);

        return new TenantResource($tenant);
    }

    public function update(Request $request, Tenant $tenant): TenantResource
    {
        CurrentKos::ensure($tenant);
        if ($request->hasFile('id_photo')) {
            $request->validate(['id_photo' => ['prohibited']], [
                'id_photo.prohibited' => 'Gunakan POST /tenants/{id}/id-photo untuk mengunggah foto.',
            ]);
        }

        $data = $this->validatedData($request, $tenant);
        $tenant->update($data);

        return new TenantResource($tenant->refresh());
    }

    public function uploadPhoto(Request $request, Tenant $tenant): JsonResponse
    {
        CurrentKos::ensure($tenant);
        if ($response = $this->oversizedPhotoResponse($request)) {
            return $response;
        }

        $data = $request->validate([
            'id_photo' => TenantPhotoValidation::rules(required: true),
            'sumber_foto' => ['nullable', Rule::in(['kamera', 'galeri'])],
        ], TenantPhotoValidation::messages() + [
            'sumber_foto.in' => 'Sumber foto harus kamera atau galeri.',
        ]);

        $newPhoto = $request->file('id_photo')->store('tenant-ids', 'local');
        if (! $newPhoto) {
            abort(500, 'Foto KTP gagal disimpan.');
        }

        $oldPhoto = $tenant->id_photo_path;
        // sumber_foto dilaporkan oleh klien dan tidak boleh dipakai untuk keputusan keamanan.
        $tenant->update([
            'id_photo_path' => $newPhoto,
            'sumber_foto' => $data['sumber_foto'] ?? null,
        ]);

        if ($oldPhoto) {
            $disk = Storage::disk('local');
            if ($disk->exists($oldPhoto) && ! $disk->delete($oldPhoto)) {
                abort(500, 'Foto KTP lama gagal dihapus.');
            }
        }

        $tenant->refresh();
        $resource = (new TenantResource($tenant))->resolve($request);
        $resource['has_id_photo'] = true;

        return response()->json(['data' => $resource]);
    }

    public function destroy(Tenant $tenant): JsonResponse|Response
    {
        CurrentKos::ensure($tenant);

        if ($tenant->bookings()->exists()) {
            return response()->json([
                'message' => 'Tenant tidak dapat dihapus karena memiliki riwayat booking.',
            ], 409);
        }

        $photo = $tenant->id_photo_path;
        $tenant->delete();
        if ($photo) {
            Storage::disk('local')->delete($photo);
        }

        return response()->noContent();
    }

    private function validatedData(Request $request, ?Tenant $tenant = null): array
    {
        $exitDateRules = ['nullable', 'date'];
        if ($request->filled('entry_date')) {
            $exitDateRules[] = 'after_or_equal:entry_date';
        }

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'id_number' => [
                'required',
                'string',
                'max:100',
                Rule::unique('tenants', 'id_number')
                    ->where(fn ($query) => $query->where('kos_id', CurrentKos::id()))
                    ->ignore($tenant),
            ],
            'entry_date' => ['nullable', 'date'],
            'exit_date' => $exitDateRules,
        ];

        if ($tenant === null) {
            $rules['id_photo'] = TenantPhotoValidation::rules();
            $rules['sumber_foto'] = ['nullable', Rule::in(['kamera', 'galeri'])];
        } else {
            $rules['sumber_foto'] = ['prohibited'];
        }

        return $request->validate($rules);
    }

    private function storePhoto(Request $request, array &$data): void
    {
        unset($data['id_photo']);

        if ($request->hasFile('id_photo')) {
            $photo = $request->file('id_photo')->store('tenant-ids', 'local');
            if (! $photo) {
                abort(500, 'Foto KTP gagal disimpan.');
            }

            $data['id_photo_path'] = $photo;
            // sumber_foto is client-reported metadata, never an authorization or trust signal.
        } else {
            unset($data['sumber_foto']);
        }
    }

    private function oversizedPhotoResponse(Request $request): ?JsonResponse
    {
        if (! TenantPhotoValidation::isTooLarge($request->file('id_photo'))) {
            return null;
        }

        return response()->json([
            'message' => 'Ukuran foto terlalu besar. Ukuran maksimal 2 MB.',
        ], 413);
    }
}
