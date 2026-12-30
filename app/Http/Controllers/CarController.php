<?php

namespace App\Http\Controllers;

use App\Enums\ItemCategory;
use App\Enums\Priority;
use App\Http\Requests\CarUpdateRequest;
use App\Http\Resources\CarPhotoResource;
use App\Http\Resources\CarResource;
use App\Http\Resources\ItemResource;
use App\Models\Car;
use App\Models\CarPhoto;
use App\Models\User;
use App\Repositories\CarPhotoRepository;
use App\Repositories\CarRepository;
use App\Repositories\ItemRepository;
use App\Services\FipeException;
use App\Services\FipeService;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class CarController extends Controller
{
    public function __construct(private readonly CarRepository $cars) {}

    public function index(#[CurrentUser] User $user): Response
    {
        $cars = $this->cars->listForGarage($user);

        return Inertia::render('garage', [
            'cars' => $cars->map(fn (Car $car) => [
                ...CarResource::make($car)->resolve(),
                'items' => ItemResource::collection($car->items)->resolve(),
                'photos' => CarPhotoResource::collection($car->photos)->resolve(),
            ]),
        ]);
    }

    public function store(Request $request, FipeService $fipe, #[CurrentUser] User $user): RedirectResponse
    {
        $codes = $request->validate([
            'brand' => ['required', 'string', 'max:20'],
            'model' => ['required', 'string', 'max:20'],
            'year' => ['required', 'string', 'max:20'],
        ]);

        try {
            $vehicle = $fipe->vehicle($codes['brand'], $codes['model'], $codes['year']);
        } catch (FipeException $e) {
            throw ValidationException::withMessages(['year' => $e->getMessage()]);
        }

        $car = $this->cars->create($user, [
            'brand_code' => $codes['brand'],
            'model_code' => $codes['model'],
            'year_code' => $codes['year'],
            'brand' => $vehicle['brand'],
            'model' => $vehicle['model'],
            'model_year' => $vehicle['modelYear'],
            'fuel' => $vehicle['fuel'],
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Carro salvo na garagem.']);

        return to_route('cars.show', $car);
    }

    public function show(Car $car, FipeService $fipe, ItemRepository $items, CarPhotoRepository $photos): Response
    {
        return Inertia::render('cars/show', [
            'car' => CarResource::make($car)->resolve(),
            'items' => ItemResource::collection($items->listByPriority($car))->resolve(),
            'photos' => CarPhotoResource::collection($photos->listByCar($car))->resolve(),
            'maxPhotos' => CarPhoto::MAX_PER_CAR,
            'categories' => array_map(
                fn (ItemCategory $category) => ['value' => $category->value, 'label' => $category->label()],
                ItemCategory::cases(),
            ),
            'priorities' => array_map(
                fn (Priority $priority) => ['value' => $priority->value, 'label' => $priority->label()],
                Priority::cases(),
            ),
            // A lista abre na hora; o preço chega depois, direto da API.
            'fipe' => Inertia::defer(function () use ($car, $fipe): array {
                try {
                    return ['vehicle' => $fipe->vehicle($car->brand_code, $car->model_code, $car->year_code), 'error' => null];
                } catch (FipeException $e) {
                    return ['vehicle' => null, 'error' => $e->getMessage()];
                }
            }),
        ]);
    }

    public function update(CarUpdateRequest $request, Car $car): RedirectResponse
    {
        $this->cars->update($car, $request->validated());

        return to_route('cars.show', $car);
    }

    public function destroy(Car $car): RedirectResponse
    {
        $this->cars->delete($car);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Carro removido da garagem.']);

        return to_route('garage');
    }
}
