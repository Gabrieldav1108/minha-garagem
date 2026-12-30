<?php

namespace App\Models;

use Database\Factories\CarFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $user_id
 * @property string $brand_code
 * @property string $model_code
 * @property string $year_code
 * @property string $brand
 * @property string $model
 * @property int $model_year
 * @property string $fuel
 * @property string|null $nickname
 * @property string|null $plate
 * @property string|null $color
 * @property int|null $mileage
 */
#[Fillable([
    'brand_code', 'model_code', 'year_code', 'brand', 'model', 'model_year', 'fuel',
    'nickname', 'plate', 'color', 'mileage',
])]
class Car extends Model
{
    /** @use HasFactory<CarFactory> */
    use HasFactory;

    /** Ano que a FIPE usa para representar veículos zero quilômetro. */
    public const ZERO_KM_YEAR = 32000;

    protected static function booted(): void
    {
        static::deleting(fn (Car $car) => $car->photos()->get()->each->delete());
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['model_year' => 'integer', 'mileage' => 'integer'];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return HasMany<Item, $this> */
    public function items(): HasMany
    {
        return $this->hasMany(Item::class);
    }

    /** @return HasMany<CarPhoto, $this> */
    public function photos(): HasMany
    {
        return $this->hasMany(CarPhoto::class)->orderBy('id');
    }
}
