<?php

namespace App\Infrastructure\Booking\Repositories;

use App\Domain\Booking\Repositories\BookingRepositoryInterface;
use App\Infrastructure\Redis\RedisService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;

class BookingRepository implements BookingRepositoryInterface
{
    public function __construct(
        private RedisService $redisService
    ) {
    }
    /**
     * Get all booked seats for a specific show
     *
     * @param string $showId
     * @return array
     */
    public function getBookedSeatsByShowId(string $showId): array
    {
        $bookedSeats = DB::table('booking_seats')
            ->join('bookings', 'booking_seats.booking_id', '=', 'bookings.id')
            ->where('bookings.show_id', $showId)
            ->where('bookings.status', 'confirmed')
            ->select('booking_seats.seat_id')
            ->get()
            ->pluck('seat_id')
            ->toArray();

        return $bookedSeats;
    }

    /**
     * Get all locked seats for a specific show from Redis
     *
     * @param string $showId
     * @return array
     */
    public function getLockedSeatsByShowId(string $showId): array
    {
        return $this->redisService->getLockedSeatsByShowId($showId);
    }
}
