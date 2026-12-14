<?php

namespace App\Http\Controllers\Api;

use App\Actions\SetAdminActiveState;
use App\Http\Controllers\Controller;
use App\Models\Kos;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class SuperadminController extends Controller
{
    public function admins(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ], [
            'per_page.integer' => 'Jumlah data per halaman harus berupa angka.',
            'per_page.min' => 'Jumlah data per halaman minimal 1.',
            'per_page.max' => 'Jumlah data per halaman maksimal 100.',
        ]);
        $search = trim($filters['search'] ?? '');

        $admins = User::query()
            ->where('role', 'admin')
            ->withCount('kos')
            ->when($search !== '', function ($query) use ($search): void {
                $term = '%'.$search.'%';
                $query->where(fn ($query) => $query
                    ->where('name', 'like', $term)
                    ->orWhere('email', 'like', $term));
            })
            ->orderBy('name')
            ->paginate($filters['per_page'] ?? 15);

        return response()->json($this->pagination($admins, fn (User $admin): array => [
            'id' => $admin->id,
            'name' => $admin->name,
            'email' => $admin->email,
            'is_active' => $admin->is_active,
            'kos_count' => $admin->kos_count,
            'created_at' => $admin->created_at?->toISOString(),
        ]));
    }

    public function kos(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);
        $search = trim($filters['search'] ?? '');

        $kosList = Kos::query()
            ->with('user:id,name,email')
            ->when($search !== '', function ($query) use ($search): void {
                $term = '%'.$search.'%';
                $query->where('name', 'like', $term)
                    ->orWhereHas('user', fn ($query) => $query
                        ->where('name', 'like', $term)
                        ->orWhere('email', 'like', $term));
            })
            ->orderBy('name')
            ->paginate($filters['per_page'] ?? 15);

        return response()->json($this->pagination($kosList, fn (Kos $kos): array => [
            'id' => $kos->id,
            'name' => $kos->name,
            'owner' => [
                'id' => $kos->user->id,
                'name' => $kos->user->name,
                'email' => $kos->user->email,
            ],
        ]));
    }

    public function updateAdminStatus(Request $request, User $user, SetAdminActiveState $setAdminActiveState): JsonResponse
    {
        $data = $request->validate([
            'is_active' => ['required', 'boolean'],
        ], [
            'is_active.required' => 'Status aktif wajib diisi.',
            'is_active.boolean' => 'Status aktif harus bernilai true atau false.',
        ]);

        try {
            $setAdminActiveState->execute($request->user(), $user, (bool) $data['is_active']);
        } catch (AuthorizationException $exception) {
            return response()->json(['message' => $exception->getMessage()], 403);
        }

        return response()->json([
            'message' => $data['is_active'] ? 'Akun admin berhasil diaktifkan.' : 'Akun admin berhasil dinonaktifkan.',
            'data' => [
                'id' => $user->id,
                'is_active' => $user->fresh()->is_active,
            ],
        ]);
    }

    private function pagination(LengthAwarePaginator $paginator, callable $transform): array
    {
        return [
            'data' => collect($paginator->items())->map($transform)->values(),
            'links' => [
                'first' => $paginator->url(1),
                'last' => $paginator->url($paginator->lastPage()),
                'prev' => $paginator->previousPageUrl(),
                'next' => $paginator->nextPageUrl(),
            ],
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'from' => $paginator->firstItem(),
                'last_page' => $paginator->lastPage(),
                'path' => $paginator->path(),
                'per_page' => $paginator->perPage(),
                'to' => $paginator->lastItem(),
                'total' => $paginator->total(),
            ],
        ];
    }
}
