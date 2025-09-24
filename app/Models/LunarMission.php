<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Scout\Searchable;

/**
 * @property int $id
 * @property string $name
 * @property string $launch_date
 * @property string|null $landing_date
 * @property string|null $command_module
 * @property string|null $lunar_module
 * @property string $launch_site_name
 * @property string $launch_site_latitude
 * @property string $launch_site_longitude
 * @property string|null $landing_site_name
 * @property string|null $landing_site_latitude
 * @property string|null $landing_site_longitude
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|LunarMission newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|LunarMission newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|LunarMission query()
 * @method static \Illuminate\Database\Eloquent\Builder|LunarMission whereCommandModule($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LunarMission whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LunarMission whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LunarMission whereLandingDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LunarMission whereLandingSiteLatitude($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LunarMission whereLandingSiteLongitude($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LunarMission whereLandingSiteName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LunarMission whereLaunchDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LunarMission whereLaunchSiteLatitude($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LunarMission whereLaunchSiteLongitude($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LunarMission whereLaunchSiteName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LunarMission whereLunarModule($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LunarMission whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LunarMission whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class LunarMission extends Model
{
    use HasFactory, Searchable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'launch_date',
        'landing_date',
        'command_module',
        'lunar_module',
        'launch_site_name',
        'launch_site_latitude',
        'launch_site_longitude',
        'landing_site_name',
        'landing_site_latitude',
        'landing_site_longitude'
    ];

    public function toSearchableArray(): array
    {
        return [
            'name' => $this->name,
            'launch_date' => $this->launch_date,
            'landing_date' => $this->landing_date,
            'landing_site_name' => $this->landing_site_name
        ];
    }

    public function crew(): HasMany
    {
        return $this->hasMany(CrewMember::class);
    }
}