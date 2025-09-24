<?php

namespace App\Services\SpaceFlights;

use App\Models\SpaceFlight;
use Illuminate\Http\JsonResponse;
use App\Data\SpaceFlight\BookingFlightData;
use App\Models\Booking;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingFlightService
{
    public function create(BookingFlightData $data): JsonResponse
    {
        SpaceFlight::query()->create([
            'flight_number' => $data->flightNumber,
            'destination' => $data->destination,
            'launch_date' => $data->launchDate,
            'seats_available' => $data->seatsAvailable
        ]);

        return \response()->json([
            'data' => [
                'code' => 201,
                'message' => 'Космический полет создан'
            ]
        ], 201);
    }

    public function show(): JsonResponse
    {
        $spaceFlights = SpaceFlight::query()->get();


        $results = BookingFlightData::collect($spaceFlights);

        return \response()->json([
            'data' => $results
        ]);
    }

    public function booking(BookingFlightData $data): JsonResponse
    {
        $flightNumber = $data->flightNumber;
        $user = Auth()->user();

        try {
            $result = DB::transaction(function () use ($flightNumber, $user) {
                $spaceFlight = SpaceFlight::query()->where('flight_number', $flightNumber)->first();

                if (!$spaceFlight) {
                    throw new ModelNotFoundException('Модель не найдена');
                }

                if ($spaceFlight->seats_available <= 0) {
                    throw ValidationException::withMessages([
                        'flight_number' => ['На этом рейсе нет свободных мест.'],
                    ]);
                }

                $existingBooking = Booking::query()
                    ->where('user_id', $user->id)
                    ->where('space_flight_id', $spaceFlight->id)
                    ->first();

                if ($existingBooking) {
                    throw ValidationException::withMessages([
                        'flight_number' => ['Такая бронь уже существует']
                    ]);
                }

                Booking::query()->create([
                    'user_id' => $user->id,
                    'space_flight_id' => $spaceFlight->id,
                    'booking_date' => now()
                ]);

                $spaceFlight->decrement('seats_available');

                return [
                    'code' => 201,
                    'message' => 'Рейс забронирован'
                ];
            });

            return response()->json([
                'data' => $result
            ], 201);
        } catch (ValidationException $e) {
            throw $e;
        } catch (ModelNotFoundException $e) {
            return \response()->json([
                'message' => 'Not found'
            ], 404);
        }
    }
}