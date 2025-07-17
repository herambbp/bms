<?php

namespace App\Domain\Booking\Repositories;

interface BookingRepositoryInterface
{
    /**
     * Get all booked seats for a specific show
     *
     * @param string $showId
     * @return array
     */
    public function getBookedSeatsByShowId(string $showId): array;

    /**
     * Get all locked seat IDs for a specific show
     *
     * @param string $showId
     * @return array
     */
    public function getLockedSeatsByShowId(string $showId): array;
}

