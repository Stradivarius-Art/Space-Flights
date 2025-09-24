<?php

namespace App\Http\Controllers\Api\SpaceFlight;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Data\SpaceFlight\BookingFlightData;
use App\Services\SpaceFlights\BookingFlightService;

class BookingFlightController extends Controller
{
    public function __construct(
        private readonly BookingFlightService $service
    ) {}

    public function createSpaceMission(BookingFlightData $data): JsonResponse
    {
        return $this->service->create($data);
    }

    public function showSpaceMission(): JsonResponse
    {
        return $this->service->show();
    }

    public function bookingSpaceMission(BookingFlightData $data): JsonResponse
    {
        return $this->service->booking($data);
    }
}