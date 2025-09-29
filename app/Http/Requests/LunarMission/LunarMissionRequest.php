<?php

namespace App\Http\Requests\LunarMission;

use Illuminate\Foundation\Http\FormRequest;

class LunarMissionRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'mission.name' => 'required|string',
            'mission.launch_details.launch_date' => 'required|date',
            'mission.launch_details.launch_site.name' => 'required|string',
            'mission.launch_details.launch_site.location.latitude' => 'required|numeric',
            'mission.launch_details.launch_site.location.longitude' => 'required|numeric',
            'mission.landing_details.landing_date' => 'required|date',
            'mission.landing_details.landing_site.name' => 'required|string',
            'mission.landing_details.landing_site.coordinates.latitude' => 'required|numeric',
            'mission.landing_details.landing_site.coordinates.longitude' => 'required|numeric',
            'mission.spacecraft.command_module' => 'required|string',
            'mission.spacecraft.lunar_module' => 'required|string',
            'mission.spacecraft.crew' => 'required|array',
            'mission.spacecraft.crew.*.name' => 'required|string',
            'mission.spacecraft.crew.*.role' => 'required|string',
        ];
    }

    public function getMissionData(): array
    {
        $data = $this->validated();

        return [
            'name' => $data['mission']['name'],
            'launch_details' => [
                'launch_date' => $data['mission']['launch_details']['launch_date'],
                'launch_site' => [
                    'name' => $data['mission']['launch_details']['launch_site']['name'],
                    'location' => [
                        'latitude' => $data['mission']['launch_details']['launch_site']['location']['latitude'],
                        'longitude' => $data['mission']['launch_details']['launch_site']['location']['longitude'],
                    ],
                ],
            ],
            'landing_details' => [
                'landing_date' => $data['mission']['landing_details']['landing_date'] ?? null,
                'landing_site' => [
                    'name' => $data['mission']['landing_details']['landing_site']['name'] ?? null,
                    'coordinates' => [
                        'latitude' => $data['mission']['landing_details']['landing_site']['coordinates']['latitude'] ?? null,
                        'longitude' => $data['mission']['landing_details']['landing_site']['coordinates']['longitude'] ?? null,
                    ],
                ],
            ],
            'spacecraft' => [
                'commandModule' => $data['mission']['spacecraft']['command_module'],
                'lunarModule' => $data['mission']['spacecraft']['lunar_module'],
                'crew' => collect($data['mission']['spacecraft']['crew'])->map(function ($crewMember) {
                    return [
                        'name' => $crewMember['name'],
                        'role' => $crewMember['role'],
                    ];
                })->toArray(),
            ],
        ];
    }
}
