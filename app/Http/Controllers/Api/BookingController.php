<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use App\Models\Room;
use App\Support\CurrentKos;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $rules = [
            'status' => ['nullable', 'in:dipesan,dibatalkan'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ];
        if ($request->filled('date_from') && $request->filled('date_to')) {
            $rules['date_to'][] = 'after_or_equal:date_from';
        }
        $filters = $request->validate($rules);

        $bookings = CurrentKos::query(Booking::query())
            ->with(['room', 'tenant'])
            ->when(isset($filters['status']), fn (Builder $query) => $query->where('status', $filters['status']))
            ->when(isset($filters['date_from']), fn (Builder $query) => $query->whereDate('start_date', '>=', $filters['date_from']))
            ->when(isset($filters['date_to']), fn (Builder $query) => $query->whereDate('start_date', '<=', $filters['date_to']))
            ->latest('start_date')
            ->latest('id')
            ->paginate($filters['per_page'] ?? 15);

        return BookingResource::collection($bookings);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $this->validatedData($request);

        $booking = DB::transaction(function () use ($data): Booking {
            $room = CurrentKos::query(Room::query())->whereKey($data['room_id'])->lockForUpdate()->firstOrFail();
            if ($room->status !== Room::STATUS_EMPTY) {
                throw ValidationException::withMessages([
                    'room_id' => ['Kamar sudah tidak kosong dan tidak dapat dibooking.'],
                ]);
            }

            $room->update(['status' => Room::STATUS_BOOKED]);

            return Booking::create($data + [
                'kos_id' => CurrentKos::id(),
                'status' => Booking::STATUS_BOOKED,
            ]);
        });

        return (new BookingResource($booking->load(['room', 'tenant'])))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Booking $booking): BookingResource
    {
        CurrentKos::ensure($booking);

        return new BookingResource($booking->load(['room', 'tenant']));
    }

    public function update(Request $request, Booking $booking): BookingResource
    {
        CurrentKos::ensure($booking);
        $data = $this->validatedData($request);

        DB::transaction(function () use ($booking, $data): void {
            $lockedBooking = CurrentKos::query(Booking::query())->whereKey($booking->id)->lockForUpdate()->firstOrFail();
            if ($lockedBooking->status !== Booking::STATUS_BOOKED) {
                throw ValidationException::withMessages([
                    'booking' => ['Booking yang dibatalkan tidak dapat diubah.'],
                ]);
            }

            $roomIds = collect([$lockedBooking->room_id, (int) $data['room_id']])->unique()->sort()->values();
            $rooms = CurrentKos::query(Room::query())->whereIn('id', $roomIds)->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $oldRoom = $rooms->get($lockedBooking->room_id);
            $newRoom = $rooms->get((int) $data['room_id']);

            if (! $newRoom || ($newRoom->id !== $oldRoom->id && $newRoom->status !== Room::STATUS_EMPTY)) {
                throw ValidationException::withMessages([
                    'room_id' => ['Kamar yang dipilih sudah tidak kosong.'],
                ]);
            }

            if ($newRoom->id !== $oldRoom->id) {
                $oldRoom->update(['status' => Room::STATUS_EMPTY]);
                $newRoom->update(['status' => Room::STATUS_BOOKED]);
            }

            $lockedBooking->update($data);
        });

        return new BookingResource($booking->fresh()->load(['room', 'tenant']));
    }

    public function cancel(Booking $booking): BookingResource
    {
        CurrentKos::ensure($booking);

        DB::transaction(function () use ($booking): void {
            $lockedBooking = CurrentKos::query(Booking::query())->whereKey($booking->id)->lockForUpdate()->firstOrFail();
            if ($lockedBooking->status === Booking::STATUS_CANCELLED) {
                return;
            }

            $room = CurrentKos::query(Room::query())->whereKey($lockedBooking->room_id)->lockForUpdate()->firstOrFail();
            $lockedBooking->update(['status' => Booking::STATUS_CANCELLED]);
            if ($room->status === Room::STATUS_BOOKED) {
                $room->update(['status' => Room::STATUS_EMPTY]);
            }
        });

        return new BookingResource($booking->fresh()->load(['room', 'tenant']));
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'room_id' => [
                'required',
                'integer',
                Rule::exists('rooms', 'id')->where(fn ($query) => $query->where('kos_id', CurrentKos::id())),
            ],
            'tenant_id' => [
                'required',
                'integer',
                Rule::exists('tenants', 'id')->where(fn ($query) => $query->where('kos_id', CurrentKos::id())),
            ],
            'start_date' => ['required', 'date'],
            'duration_months' => ['required', 'integer', 'min:1', 'max:120'],
            'down_payment' => ['required', 'integer', 'min:0'],
        ]);
    }
}
