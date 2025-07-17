<?php

namespace App\Application\Booking\Services;

use App\Application\Booking\DTOs\SeatMapDTO;
use App\Domain\Booking\Repositories\BookingRepositoryInterface;
use App\Domain\Seat\Repositories\SeatRepositoryInterface;
use App\Domain\Show\Repositories\ShowRepositoryInterface;
use Illuminate\Support\Facades\Log;

class BookingService
{
    public function __construct(
        private SeatRepositoryInterface $seatRepository,
        private BookingRepositoryInterface $bookingRepository,
        private ShowRepositoryInterface $showRepository
    ) {
    }

    /**
     * Get seat map for a specific show
     *
     * @param string $showId
     * @return array
     */
    public function getSeatMapForShow(string $showId): array
    {
        // Get the show to find the theater
        $show = $this->showRepository->findById($showId);
        if (!$show) {
            throw new \InvalidArgumentException("Show not found");
        }

        // Get all seats for the theater
        $theaterSeats = $this->seatRepository->getAllByTheaterId($show['theater_id']);

        // Get booked and locked seats
        $bookedSeatIds = $this->bookingRepository->getBookedSeatsByShowId($showId);
        $lockedSeatIds = $this->bookingRepository->getLockedSeatsByShowId($showId);

        // Create seat map with status information
        $seatMap = [];
        foreach ($theaterSeats as $seat) {
            $status = 'available';

            if (in_array($seat['id'], $bookedSeatIds)) {
                $status = 'booked';
            } elseif (in_array($seat['id'], $lockedSeatIds)) {
                $status = 'locked';
            }

            $seatMap[] = new SeatMapDTO(
                seat_id: $seat['id'],
                label: $seat['label'],
                row: $seat['row'],
                column: $seat['column'],
                category: $seat['category'],
                status: $status
            );
        }

        return array_map(fn(SeatMapDTO $seat) => $seat->toArray(), $seatMap);
    }
}

