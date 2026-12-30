<?php

namespace App\Models;

use App\Services\R2Service;
use Database\Factories\CarFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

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
 * @property string|null $photo_path
 */
#[Fillable([
    'brand_code', 'model_code', 'year_code', 'brand', 'model', 'model_year', 'fuel',
    'nickname', 'plate', 'color', 'mileage', 'photo_path',
])]
class Car extends Model
{
    /** @use HasFactory<CarFactory> */
    use HasFactory;

    /** Ano que a FIPE usa para representar veículos zero quilômetro. */
    public const ZERO_KM_YEAR = 32000;

    public const int PHOTO_MAX_SIZE = 5 * 1024 * 1024;

    protected static function booted(): void
    {
        static::deleted(function (Car $car): void {
            if ($photo = $car->photo_path) {
                DB::afterCommit(fn () => app(R2Service::class)->delete($photo));
            }
        });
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
}
