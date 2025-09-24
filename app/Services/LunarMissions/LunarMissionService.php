<?php

namespace App\Services\LunarMissions;

use App\Data\LunarMission\LunarMissionData;
use App\Models\LunarMission;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class LunarMissionService
{
    private LunarMission $lunarMission;

    public function showMission(): JsonResponse
    {
        $missions = LunarMission::with('crew')->get();

        $missionsArray = $missions->map(function ($mission) {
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
                        'crew' => $mission->crew->map(function ($member) {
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

    public function createMission(LunarMissionData $data): mixed
    {
        return DB::transaction(function () use ($data) {
            $missionData = $data->mission;

            $lunarMission = LunarMission::query()->create([
                'name' => $missionData->name,
                'launch_date' => $missionData->launch_details->launchDate,
                'landing_date' => $missionData->landing_details->landing_date ?? null,
                'command_module' => $missionData->spacecraft->commandModule,
                'lunar_module' => $missionData->spacecraft->lunarModule,
                'launch_site_name' => $missionData->launch_details->launch_site->name,
                'launch_site_latitude' => $missionData->launch_details->launch_site->location->latitude,
                'launch_site_longitude' => $missionData->launch_details->launch_site->location->longitude,
                'landing_site_name' => $missionData->landing_details->landing_site->name ?? null,
                'landing_site_latitude' => $missionData->landing_details->landing_site->coordinates->latitude ?? null,
                'landing_site_longitude' => $missionData->landing_details->landing_site->coordinates->longitude ?? null,
            ]);

            if (isset($missionData->spacecraft->crew) && \is_array($missionData->spacecraft->crew)) {
                foreach ($missionData->spacecraft->crew as $crewMemberData) {
                    $lunarMission->crew()->create([
                        'name' => $crewMemberData->name,
                        'role' => $crewMemberData->role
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

    public function updateMission(LunarMissionData $data): mixed
    {
        return DB::transaction(function () use ($data) {
            $missionData = $data->mission;

            LunarMission::query()->update([
                'name' => $missionData->name ?? $this->lunarMission->name,
                'launch_date' => $missionData->launch_details->launchDate ?? $this->lunarMission->launch_date,
                'landing_date' => $missionData->landing_details->landing_date ?? null,
                'command_module' => $missionData->spacecraft->commandModule ?? $this->lunarMission->command_module,
                'lunar_module' => $missionData->spacecraft->lunarModule ?? $this->lunarMission->lunar_module,
                'launch_site_name' => $missionData->launch_details->launch_site->name ?? $this->lunarMission->launch_site_name,
                'launch_site_latitude' => $missionData->launch_details->launch_site->location->latitude ?? $this->lunarMission->launch_site_latitude,
                'launch_site_longitude' => $missionData->launch_details->launch_site->location->longitude ?? $this->lunarMission->launch_site_longitude,
                'landing_site_name' => $missionData->landing_details->landing_site->name ?? null,
                'landing_site_latitude' => $missionData->landing_details->landing_site->coordinates->latitude ?? null,
                'landing_site_longitude' => $missionData->landing_details->landing_site->coordinates->longitude ?? null,
            ]);

            if (isset($missionData->spacecraft->crew) && \is_array($missionData->spacecraft->crew)) {
                $this->lunarMission->crew()->delete();

                foreach ($missionData->spacecraft->crew as $crewMemberData) {
                    $this->lunarMission->crew()->create([
                        'name' => $crewMemberData->name,
                        'role' => $crewMemberData->role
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