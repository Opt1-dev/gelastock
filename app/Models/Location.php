<?php

namespace App\Models;

use App\Enums\LocationType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends Model
{
    protected $fillable = ['name', 'type', 'address', 'active'];

    protected function casts(): array
    {
        return [
            'type' => LocationType::class,
            'active' => 'boolean',
        ];
    }

    public function tubs(): HasMany
    {
        return $this->hasMany(Tub::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function isWarehouse(): bool
    {
        return $this->type === LocationType::Almacen;
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('active', true);
    }

    public function scopeStores(Builder $query): Builder
    {
        return $query->where('type', LocationType::Tienda->value);
    }

    public function scopeWarehouses(Builder $query): Builder
    {
        return $query->where('type', LocationType::Almacen->value);
    }
}
