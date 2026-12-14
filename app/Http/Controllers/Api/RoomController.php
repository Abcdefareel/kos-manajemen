<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\RoomResource;
use App\Models\Room;
use App\Support\CurrentKos;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\Rule;

class RoomController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $filters = $request->validate([
            'status' => ['nullable', Rule::in([
                Room::STATUS_EMPTY,
                Room::STATUS_BOOKED,
                Room::STATUS_OCCUPIED,
                Room::STATUS_REPAIR,
            ])],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $rooms = CurrentKos::query(Room::query())
            ->when(isset($filters['status']), fn ($query) => $query->where('status', $filters['status']))
            ->orderBy('room_number')
            ->paginate($filters['per_page'] ?? 15);

        return RoomResource::collection($rooms);
    }

    public function store(Request $request): JsonResponse
    {
        $room = Room::create($this->validatedData($request) + ['kos_id' => CurrentKos::id()]);

        return (new RoomResource($room->refresh()))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Room $room): RoomResource
    {
        CurrentKos::ensure($room);

        return new RoomResource($room);
    }

    public function update(Request $request, Room $room): RoomResource
    {
        CurrentKos::ensure($room);
        $room->update($this->validatedData($request, $room));

        return new RoomResource($room->refresh());
    }

    public function destroy(Room $room): JsonResponse|Response
    {
        CurrentKos::ensure($room);

        if ($room->bookings()->exists()) {
            return response()->json([
                'message' => 'Kamar tidak dapat dihapus karena memiliki riwayat booking.',
            ], 409);
        }

        $room->delete();

        return response()->noContent();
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
