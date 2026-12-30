<?php

namespace App\Http\Controllers;

use App\Http\Requests\ItemRequest;
use App\Models\Car;
use App\Models\Item;
use App\Repositories\ItemRepository;
use Illuminate\Http\RedirectResponse;

class ItemController extends Controller
{
    public function __construct(private readonly ItemRepository $items) {}

    public function store(ItemRequest $request, Car $car): RedirectResponse
    {
        $this->items->create($car, $request->itemAttributes());

        return to_route('cars.show', $car);
    }

    public function update(ItemRequest $request, Car $car, Item $item): RedirectResponse
    {
        $this->items->update($item, $request->itemAttributes());

        return to_route('cars.show', $car);
    }

    public function destroy(Car $car, Item $item): RedirectResponse
    {
        $this->items->delete($item);

        return to_route('cars.show', $car);
    }
}
