<?php

namespace App\Services\LunarMissions;

use App\Models\LunarMission;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Contracts\LunarMissionInterface;

class LunarMissionService implements LunarMissionInterface
{
    private LunarMission $lunarMission;

    public function showFlight(): JsonResponse
    {
        $flights = LunarMission::withCount('crewMembers')->get();

        $flightsArray = $flights->map(function ($flight): array {
            $responseData = [
                'data' => [
                    'name' => $flight->name,
                    'crew_capacity' => $flight->crew_members_count,
                    'cosmonaut' => $flight->crewMembers->map(function ($member): array {
                        return [
                            'name' => $member->name,
                            'role' => $member->role,
                        ];
                    })->all(),
                    'launch_details' => [
                        'launch_date' => $flight->launch_date,
                        'launch_site' => [
                            'name' => $flight->launch_site_name,
                            'latitude' => $flight->launch_site_latitude,
                            'longitude' => $flight->launch_site_longitude,
                        ]
                    ],
                    'landing_details' => [
                        'landing_date' => $flight->landing_date,
                        'landing_site' => [
                            'name' => $flight->landing_site_name,
                            'latitude' => $flight->landing_site_latitude,
                            'longitude' => $flight->landing_site_longitude,
                        ]
                    ],
                ]
            ];

            return $responseData;
        })->all();

        return response()->json($flightsArray, 200);
    }

    public function showMission(): JsonResponse
    {
        $missions = LunarMission::with('crewMembers')->get();

        $missionsArray = $missions->map(function ($mission): array {
            $responseData = [
                'mission' => [
                    'name' => $mission->name,
                    'launch_details' => [
                        'launch_date' => $mission->launch_date,
                        'launch_site' => [
                            'name' => $mission->launch_site_name,
                            'location' => [
                                'latitude' => $mission->launch_site_latitude,
                                'longitude' => $mission->launch_site_longitude,
                            ]
                        ]
                    ],
                    'landing_details' => [
                        'landing_date' => $mission->landing_date,
                        'landing_site' => [
                            'name' => $mission->landing_site_name,
                            'coordinates' => [
                                'latitude' => $mission->landing_site_latitude,
                                'longitude' => $mission->landing_site_longitude,
                            ]
                        ]
                    ],
                    'spacecraft' => [
                        'command_module' => $mission->command_module,
                        'lunar_module' => $mission->lunar_module,
                        'crew' => $mission->crewMembers->map(function ($member): array {
                            return [
                                'name' => $member->name,
                                'role' => $member->role,
                            ];
                        })->all()
                    ]
                ]
            ];
            return $responseData;
        })->all();

        return response()->json($missionsArray, 200);
    }

    public function createMission(array $data): mixed
    {
        return DB::transaction(function () use ($data): JsonResponse {

            $lunarMission = LunarMission::query()->create([
                'name' => $data['name'],
                'launch_date' => $data['launch_details']['launch_date'],
                'landing_date' => $data['landing_details']['landing_date'] ?? null,
                'command_module' => $data['spacecraft']['commandModule'],
                'lunar_module' => $data['spacecraft']['lunarModule'],
                'launch_site_name' => $data['launch_details']['launch_site']['name'],
                'launch_site_latitude' => $data['launch_details']['launch_site']['location']['latitude'],
                'launch_site_longitude' => $data['launch_details']['launch_site']['location']['longitude'],
                'landing_site_name' => $data['landing_details']['landing_site']['name'] ?? null,
                'landing_site_latitude' => $data['landing_details']['landing_site']['coordinates']['latitude'] ?? null,
                'landing_site_longitude' => $data['landing_details']['landing_site']['coordinates']['longitude'] ?? null,
            ]);

            if (isset($data['spacecraft']['crew']) && is_array($data['spacecraft']['crew'])) {
                foreach ($data['spacecraft']['crew'] as $crewMemberData) {
                    $lunarMission->crewMembers()->create([
                        'name' => $crewMemberData['name'],
                        'role' => $crewMemberData['role']
                    ]);
                }
            }

            return \response()->json([
                'data' => [
                    'code' => 201,
                    'message' => 'Миссия добавлена'
                ]
            ], 201);
        });
    }

    public function updateMission(array $data): mixed
    {
        return DB::transaction(function () use ($data): JsonResponse {

            $this->lunarMission->update([
                'name' => $data['name'] ?? $this->lunarMission->name,
                'launch_date' => $data['launch_details']['launch_date'] ?? $this->lunarMission->launch_date,
                'landing_date' => $data['landing_details']['landing_date'] ?? $this->lunarMission->landing_date,
                'command_module' => $data['spacecraft']['commandModule'] ?? $this->lunarMission->command_module,
                'lunar_module' => $data['spacecraft']['lunarModule'] ?? $this->lunarMission->lunar_module,
                'launch_site_name' => $data['launch_details']['launch_site']['name'] ?? $this->lunarMission->launch_site_name,
                'launch_site_latitude' => $data['launch_details']['launch_site']['location']['latitude'] ?? $this->lunarMission->launch_site_latitude,
                'launch_site_longitude' => $data['launch_details']['launch_site']['location']['longitude'] ?? $this->lunarMission->launch_site_longitude,
                'landing_site_name' => $data['landing_details']['landing_site']['name'] ?? null,
                'landing_site_latitude' => $data['landing_details']['landing_site']['coordinates']['latitude'] ?? null,
                'landing_site_longitude' => $data['landing_details']['landing_site']['coordinates']['longitude'] ?? null,
            ]);

            if (isset($data['spacecraft']['crew']) && \is_array($data['spacecraft']['crew'])) {
                $this->lunarMission->crewMembers()->delete();

                foreach ($data['spacecraft']['crew'] as $crewMemberData) {
                    $this->lunarMission->crewMembers()->create([
                        'name' => $crewMemberData['name'],
                        'role' => $crewMemberData['role']
                    ]);
                }
            }

            return \response()->json([
                'data' => [
                    'code' => 200,
                    'message' => 'Миссия обновлена'
                ]
            ]);
        });
    }

    public function setLunarMission(LunarMission $lunarMission): self
    {
        $this->lunarMission = $lunarMission;
        return $this;
    }
}