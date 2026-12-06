<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Batch extends Model
{
    protected $fillable = ['code', 'flavor_id', 'production_date', 'expiry_date', 'notes', 'created_by'];

    protected function casts(): array
    {
        return [
            'production_date' => 'date',
            'expiry_date' => 'date',
        ];
    }

    public function flavor(): BelongsTo
    {
        return $this->belongsTo(Flavor::class);
    }

    public function tubs(): HasMany
    {
        return $this->hasMany(Tub::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function isExpired(): bool
    {
        return $this->expiry_date->isBefore(today());
    }

    /** Genera un código de lote del tipo L-20261205-003. */
    public static function nextCode(\DateTimeInterface $productionDate): string
    {
        $prefix = 'L-'.$productionDate->format('Ymd').'-';
        $count = static::where('code', 'like', $prefix.'%')->count();

        return $prefix.str_pad((string) ($count + 1), 3, '0', STR_PAD_LEFT);
    }
}
