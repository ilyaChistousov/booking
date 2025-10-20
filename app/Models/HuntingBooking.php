<?php

namespace App\Models;

use Database\Factories\HuntingBookingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property string $tour_name
 * @property string $hunter_name
 * @property int $guide_id
 * @property string $date
 * @property int $participants_count
 */
class HuntingBooking extends Model
{
    /** @use HasFactory<HuntingBookingFactory> */
    use HasFactory;

    protected $fillable = [
        'hunter_name',
        'tour_name',
        'guide_id',
        'date',
        'participants_count',
    ];

    public function guide(): BelongsTo
    {
        return $this->belongsTo(Guide::class);
    }

    public $timestamps = false;

    public static function guideBusy(int $guideId, string $date): bool
    {
        return static::query()
            ->where('guide_id', $guideId)
            ->whereDate('date', $date)
            ->exists();
    }
}
