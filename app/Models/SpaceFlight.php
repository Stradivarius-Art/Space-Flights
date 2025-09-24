<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @property int $id
 * @property string $flight_number
 * @property string $destination
 * @property string $launch_date
 * @property int $seats_available
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Booking> $bookings
 * @property-read int|null $bookings_count
 * @method static \Illuminate\Database\Eloquent\Builder|SpaceFlight newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|SpaceFlight newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|SpaceFlight query()
 * @method static \Illuminate\Database\Eloquent\Builder|SpaceFlight whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SpaceFlight whereDestination($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SpaceFlight whereFlightNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SpaceFlight whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SpaceFlight whereLaunchDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SpaceFlight whereSeatsAvailable($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SpaceFlight whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class SpaceFlight extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'flight_number',
        'destination',
        'launch_date',
        'seats_available'
    ];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
