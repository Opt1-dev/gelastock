<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Flavor extends Model
{
    protected $fillable = ['name', 'allergens', 'color', 'min_stock', 'active'];

    protected function casts(): array
    {
        return [
            'min_stock' => 'integer',
            'active' => 'boolean',
        ];
    }

    public function batches(): HasMany
    {
        return $this->hasMany(Batch::class);
    }

    public function tubs(): HasManyThrough
    {
        return $this->hasManyThrough(Tub::class, Batch::class);
    }

    /** Alérgenos como array limpio. */
    public function allergenList(): array
    {
        if (blank($this->allergens)) {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', $this->allergens))));
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('active', true);
    }
}
