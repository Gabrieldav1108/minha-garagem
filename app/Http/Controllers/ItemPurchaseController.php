<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Item;
use App\Repositories\ItemRepository;
use App\Support\Money;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ItemPurchaseController extends Controller
{
    public function __construct(private readonly ItemRepository $items) {}

    public function store(Request $request, Car $car, Item $item): RedirectResponse
    {
        $data = $request->validate(['paid_price' => ['required', 'string', 'regex:'.Money::PATTERN]]);

        $this->items->update($item, [
            'paid_price_cents' => Money::toCents($data['paid_price']),
            'purchased_at' => now(),
        ]);

        return to_route('cars.show', $car);
    }

    public function destroy(Car $car, Item $item): RedirectResponse
    {
        $this->items->update($item, ['paid_price_cents' => null, 'purchased_at' => null]);

        return to_route('cars.show', $car);
    }
}
