<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Models\Tenant;
use App\Support\CurrentKos;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $rooms = CurrentKos::query(Room::query());

        return view('dashboard', [
            'emptyRoomCount' => (clone $rooms)->where('status', Room::STATUS_EMPTY)->count(),
            'bookedRoomCount' => (clone $rooms)->where('status', Room::STATUS_BOOKED)->count(),
            'occupiedRoomCount' => (clone $rooms)->where('status', Room::STATUS_OCCUPIED)->count(),
            'repairRoomCount' => (clone $rooms)->where('status', Room::STATUS_REPAIR)->count(),
            'tenantCount' => CurrentKos::query(Tenant::query())->count(),
            'activeBookingCount' => CurrentKos::query(Booking::query())
                ->where('status', Booking::STATUS_BOOKED)
                ->count(),
            'recentBookings' => CurrentKos::query(Booking::query())
                ->with(['room', 'tenant'])
                ->latest('start_date')
                ->latest('id')
                ->limit(5)
                ->get(),
        ]);
    }
}
