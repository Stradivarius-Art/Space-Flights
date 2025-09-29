<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @property int $id
 * @property string $name
 * @property string $role
 * @property int|null $lunar_mission_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\LunarMission|null $lunarMission
 * @method static \Illuminate\Database\Eloquent\Builder|CrewMember newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CrewMember newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CrewMember query()
 * @method static \Illuminate\Database\Eloquent\Builder|CrewMember whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrewMember whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrewMember whereLunarMissionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrewMember whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrewMember whereRole($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrewMember whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class CrewMember extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'role'
    ];

    public function lunarMission(): BelongsTo
    {
        return $this->belongsTo(LunarMission::class);
    }
}