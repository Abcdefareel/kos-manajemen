<?php

namespace App\Actions;

use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;

class SetAdminActiveState
{
    public function execute(User $actor, User $target, bool $isActive): void
    {
        DB::transaction(function () use ($actor, $target, $isActive): void {
            if (! $isActive && $actor->is($target)) {
                throw new AuthorizationException('Superadmin tidak dapat menonaktifkan akunnya sendiri.');
            }

            if ($target->isSuperadmin()) {
                if (! $isActive) {
                    $activeSuperadmins = User::query()
                        ->where('role', 'superadmin')
                        ->where('is_active', true)
                        ->lockForUpdate()
                        ->get(['id'])
                        ->count();

                    if ($activeSuperadmins <= 1) {
                        throw new AuthorizationException('Superadmin aktif terakhir tidak dapat dinonaktifkan.');
                    }
                }

                throw new AuthorizationException('Endpoint ini hanya dapat mengelola akun admin.');
            }

            if (! $target->isAdmin()) {
                throw (new ModelNotFoundException)->setModel(User::class, [$target->getKey()]);
            }

            $target->forceFill(['is_active' => $isActive])->save();

            if (! $isActive) {
                $target->tokens()->delete();
            }
        });
    }
}
