<?php

namespace App\Http\Resources;

use App\Models\LunarMission;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin LunarMission
 */
class LunarMissionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'type' => 'Миссия',
            'name' => $this->name,
            'launch_date' => $this->launch_date,
            'landing_date' => $this->landing_date,
            'crew' => $this->whenLoaded('crewMembers', function () {
                return $this->crewMembers->map(fn($cm) => [
                    'name' => $cm->name,
                    'role' => $cm->role,
                ]);
            }),
            'landing_site' => $this->landing_site_name,
        ];
    }
}