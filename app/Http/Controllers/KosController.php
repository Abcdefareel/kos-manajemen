<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KosController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $kosList = $user->isSuperadmin()
            ? Kos::query()->with('user')->orderBy('name')->get()
            : $user->kos()->with('user')->orderBy('name')->get();
        $activeKos = $kosList->firstWhere('id', (int) $request->session()->get('active_kos_id'));

        return view('kos.index', compact('kosList', 'activeKos'));
    }

    public function create(): View
    {
        abort_unless(request()->user()->isAdmin(), 403);

        return view('kos.form');
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);
        $data = $request->validate(['name' => ['required', 'string', 'max:255']]);
        $kos = $request->user()->kos()->create($data);
        $request->session()->put('active_kos_id', $kos->id);

        return redirect()->route('bookings.index')
            ->with('success', 'Kos berhasil ditambahkan dan sekarang aktif.');
    }

    public function activate(Request $request, int $kos): RedirectResponse
    {
        $activeKos = Kos::query()->whereKey($kos)->firstOrFail();
        abort_unless($request->user()->canAccessKos($activeKos), 403);
        $request->session()->put('active_kos_id', $activeKos->id);

        return redirect()->route('bookings.index')
            ->with('success', 'Kos aktif diubah menjadi '.$activeKos->name.'.');
    }
}
