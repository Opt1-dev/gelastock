<?php

namespace App\Models;

use App\Enums\TubStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tub extends Model
{
    /** Prefijo del QR de cubeta. En el Sprint 2 se añadirá GS-B- para las cajas. */
    public const CODE_PREFIX = 'GS-C-';

    /** Alfabeto sin caracteres ambiguos (0/O, 1/I) para leerlo a mano si hace falta. */
    private const CODE_ALPHABET = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';

    protected $fillable = ['code', 'batch_id', 'location_id', 'status'];

    protected function casts(): array
    {
        return [
            'status' => TubStatus::class,
        ];
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function movements(): HasMany
    {
        return $this->hasMany(Movement::class)->latest('id');
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->whereIn('status', TubStatus::available());
    }

    /** Genera un código único del tipo GS-C-7K2M9QXA. */
    public static function generateCode(): string
    {
        do {
            $random = '';
            for ($i = 0; $i < 8; $i++) {
                $random .= self::CODE_ALPHABET[random_int(0, strlen(self::CODE_ALPHABET) - 1)];
            }
            $code = self::CODE_PREFIX.$random;
        } while (static::where('code', $code)->exists());

        return $code;
    }

    /** Comprueba si un texto leído del QR tiene formato de cubeta. */
    public static function isTubCode(string $code): bool
    {
        return (bool) preg_match('/^GS-C-[2-9A-HJ-NP-Z]{8}$/', $code);
    }
}
