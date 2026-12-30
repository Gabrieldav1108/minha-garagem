<?php

namespace App\Models;

use App\Services\R2Service;
use Database\Factories\CarPhotoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

/**
 * @property int $id
 * @property int $car_id
 * @property string $path
 */
#[Fillable(['path'])]
class CarPhoto extends Model
{
    /** @use HasFactory<CarPhotoFactory> */
    use HasFactory;

    public const int MAX_SIZE = 5 * 1024 * 1024;

    public const int MAX_PER_CAR = 10;

    protected static function booted(): void
    {
        static::deleted(function (CarPhoto $photo): void {
            DB::afterCommit(fn () => app(R2Service::class)->delete($photo->path));
        });
    }

    /** @return BelongsTo<Car, $this> */
    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }
}
