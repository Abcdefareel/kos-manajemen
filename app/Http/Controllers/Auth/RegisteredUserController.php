<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'kos_name' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        [$user, $kos] = DB::transaction(function () use ($data): array {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
            ]);
            $user->forceFill(['role' => 'admin'])->save();
            $kos = $user->kos()->create(['name' => $data['kos_name']]);

            return [$user, $kos];
        });

        Auth::guard('web')->login($user);
        $request->session()->regenerate();
        $request->session()->put('active_kos_id', $kos->id);

        return redirect()->route('bookings.index')
            ->with('success', 'Akun dan kos pertama berhasil dibuat.');
    }
}
