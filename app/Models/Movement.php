<?php

namespace App\Models;

use App\Enums\MovementType;
use App\Enums\TubStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Movement extends Model
{
    protected $fillable = [
        'tub_id',
        'user_id',
        'type',
        'from_location_id',
        'to_location_id',
        'from_status',
        'to_status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'type' => MovementType::class,
            'from_status' => TubStatus::class,
            'to_status' => TubStatus::class,
        ];
    }

    public function tub(): BelongsTo
    {
        return $this->belongsTo(Tub::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function fromLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'from_location_id');
    }

    public function toLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'to_location_id');
    }
}
