<?php

namespace App\Http\Controllers;

use App\Actions\SetAdminActiveState;
use App\Models\Kos;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SuperadminController extends Controller
{
    public function admins(Request $request): View
    {
        $filters = $request->validate(['search' => ['nullable', 'string', 'max:100']]);
        $search = trim($filters['search'] ?? '');

        return view('superadmin.admins', [
            'admins' => User::query()
                ->where('role', 'admin')
                ->withCount('kos')
                ->when($search !== '', fn ($query) => $query->where(
                    fn ($query) => $query
                        ->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%')
                ))
                ->orderBy('name')
                ->paginate(15)
                ->withQueryString(),
            'search' => $search,
        ]);
    }

    public function kos(): View
    {
        return view('superadmin.kos', [
            'kosList' => Kos::query()->with('user:id,name,email')->orderBy('name')->paginate(15),
        ]);
    }

    public function updateAdminStatus(Request $request, User $user, SetAdminActiveState $setAdminActiveState): RedirectResponse
    {
        $data = $request->validate([
            'is_active' => ['required', 'boolean'],
        ]);

        $setAdminActiveState->execute($request->user(), $user, (bool) $data['is_active']);

        return back()->with('success', $data['is_active']
            ? 'Akun admin berhasil diaktifkan.'
            : 'Akun admin berhasil dinonaktifkan.');
    }
}
