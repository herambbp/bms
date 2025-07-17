<?php

namespace App\Http\Controllers\Api\V1;

use App\Application\Booking\Services\BookingService;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function __construct(
        private BookingService $bookingService
    ) {
    }

    /**
     * Get available seats for a show
     *
     * @param Request $request
     * @param string $id Show ID
     * @return JsonResponse
     */
    public function getAvailableSeats(Request $request, string $id): JsonResponse
    {
        try {
            $seatMap = $this->bookingService->getSeatMapForShow($id);

            return response()->json([
                'status' => 'success',
                'data' => [
                    'seats' => $seatMap
                ]
            ]);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while fetching the seat map'
            ], 500);
        }
    }
}
