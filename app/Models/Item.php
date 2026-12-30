<?php

namespace App\Models;

use App\Enums\ItemCategory;
use App\Enums\Priority;
use Database\Factories\ItemFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $car_id
 * @property string $name
 * @property ItemCategory $category
 * @property Priority $priority
 * @property int $quantity
 * @property int|null $estimated_price_cents Preço estimado de uma unidade
 * @property int|null $paid_price_cents Total pago na compra
 * @property string|null $url
 * @property string|null $notes
 * @property Carbon|null $purchased_at
 */
#[Fillable([
    'name', 'category', 'priority', 'quantity', 'estimated_price_cents',
    'paid_price_cents', 'url', 'notes', 'purchased_at',
])]
class Item extends Model
{
    /** @use HasFactory<ItemFactory> */
    use HasFactory;

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'category' => ItemCategory::class,
            'priority' => Priority::class,
            'quantity' => 'integer',
            'estimated_price_cents' => 'integer',
            'paid_price_cents' => 'integer',
            'purchased_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<Car, $this> */
    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }
}
