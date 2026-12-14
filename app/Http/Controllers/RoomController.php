<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Support\CurrentKos;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(): View
    {
        return view('rooms.index', [
            'rooms' => CurrentKos::query(Room::query())
                ->with(['bookings' => fn ($query) => $query
                    ->where('status', Booking::STATUS_BOOKED)
                    ->with('tenant')
                    ->latest('start_date')
                    ->latest('id')])
                ->orderBy('room_number')
                ->paginate(15),
            'roomCount' => CurrentKos::query(Room::query())->count(),
            'availableRoomCount' => CurrentKos::query(Room::query())->where('status', Room::STATUS_EMPTY)->count(),
        ]);
    }

    public function create(): View
    {
        return view('rooms.form', ['room' => new Room()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Room::create($this->validatedData($request) + ['kos_id' => CurrentKos::id()]);

        return redirect()->route('rooms.index')->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function edit(Room $room): View
    {
        CurrentKos::ensure($room);
        return view('rooms.form', compact('room'));
    }

    public function update(Request $request, Room $room): RedirectResponse
    {
        CurrentKos::ensure($room);
        $room->update($this->validatedData($request, $room));

        return redirect()->route('rooms.index')->with('success', 'Data kamar berhasil diperbarui.');
    }

    public function destroy(Room $room): RedirectResponse
    {
        CurrentKos::ensure($room);

        if ($room->bookings()->exists()) {
            return back()->with('error', 'Kamar tidak dapat dihapus karena memiliki riwayat booking.');
        }

        $room->delete();

        return redirect()->route('rooms.index')->with('success', 'Kamar berhasil dihapus.');
    }

    private function validatedData(Request $request, ?Room $room = null): array
    {
        return $request->validate([
            'room_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('rooms', 'room_number')
                    ->where(fn ($query) => $query->where('kos_id', CurrentKos::id()))
                    ->ignore($room),
            ],
            'type' => ['required', 'string', 'max:100'],
            'price_per_month' => ['required', 'integer', 'min:0'],
            'facilities' => ['nullable', 'string', 'max:5000'],
        ]);
    }
}
