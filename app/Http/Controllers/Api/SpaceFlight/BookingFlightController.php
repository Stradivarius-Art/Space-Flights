<?php

namespace App\Http\Controllers\Api\SpaceFlight;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Data\SpaceFlight\BookingFlightData;
use App\Http\Requests\SpaceFlight\BookingFlightRequest;
use App\Services\SpaceFlights\BookingFlightService;

class BookingFlightController extends Controller
{
    public function __construct(
        private readonly BookingFlightService $service
    ) {}

    public function createSpaceMission(BookingFlightRequest $request): JsonResponse
    {
        return $this->service->create($request->toArray());
    }

    public function showSpaceMission(): JsonResponse
    {
        return $this->service->show();
    }

    public function bookingSpaceMission(BookingFlightRequest $request): JsonResponse
    {
        return $this->service->booking($request->toArray());
    }
}
