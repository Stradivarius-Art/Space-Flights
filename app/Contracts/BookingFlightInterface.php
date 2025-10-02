<?php

namespace App\Contracts;

use Illuminate\Http\JsonResponse;

interface BookingFlightInterface {
    public function create(array $data): JsonResponse;
    public function show(): JsonResponse;
    public function booking(array $data): JsonResponse;
}