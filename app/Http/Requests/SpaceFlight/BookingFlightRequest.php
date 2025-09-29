<?php

namespace App\Http\Requests\SpaceFlight;

use Illuminate\Foundation\Http\FormRequest;

class BookingFlightRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'flight_number' => 'required|string',
            'destination' => 'nullable|string',
            'launch_date' => 'nullable|date',
            'seats_available' => 'nullable|integer'
        ];
    }
}