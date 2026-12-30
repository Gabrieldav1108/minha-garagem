<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\CarPhoto;
use App\Repositories\CarPhotoRepository;
use App\Repositories\RepositoryException;
use App\Services\R2Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class CarPhotoController extends Controller
{
    private const string CONTENT_TYPE = 'image/jpeg';

    public function __construct(
        private readonly CarPhotoRepository $photos,
        private readonly R2Service $r2,
    ) {}

    public function show(Car $car, CarPhoto $photo): RedirectResponse
    {
        return redirect()->away($this->r2->viewUrl($photo->path, self::CONTENT_TYPE), headers: [
            'Cache-Control' => 'private, max-age='.(R2Service::VIEW_URL_MINUTES - 1) * 60,
        ]);
    }

    public function upload(Request $request, Car $car): JsonResponse
    {
        $request->validate(
            ['size' => ['required', 'integer', 'min:1', 'max:'.CarPhoto::MAX_SIZE]],
            ['size.max' => 'Cada foto deve ter no máximo 5 MB.'],
        );

        $path = "cars/{$car->id}/".Str::lower((string) Str::ulid()).'.jpg';

        return response()->json([
            'path' => $path,
            'url' => $this->r2->uploadUrl($path, self::CONTENT_TYPE),
            'headers' => ['Content-Type' => self::CONTENT_TYPE],
        ], 201);
    }

    public function store(Request $request, Car $car): RedirectResponse
    {
        $paths = $request->validate([
            'paths' => ['required', 'array', 'max:'.CarPhoto::MAX_PER_CAR],
            'paths.*' => ['required', 'string', 'distinct', "regex:#^cars/{$car->id}/[0-9a-z]{26}\.jpg$#D"],
        ])['paths'];

        $saved = $this->photos->listByCar($car)->pluck('path')->all();
        $new = array_values(array_diff($paths, $saved));

        if ($new === []) {
            return to_route('cars.show', $car);
        }

        if ($error = $this->rejection($new, count($saved))) {
            $this->discard($new);

            throw ValidationException::withMessages(['paths' => $error]);
        }

        try {
            $this->photos->createMany($car, $new);
        } catch (RepositoryException $e) {
            $this->discard($new);

            throw $e;
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => count($new) === 1 ? 'Foto salva.' : 'Fotos salvas.']);

        return to_route('cars.show', $car);
    }

    public function destroy(Car $car, CarPhoto $photo): RedirectResponse
    {
        $this->photos->delete($photo);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Foto removida.']);

        return to_route('cars.show', $car);
    }

    /** @param  list<string>  $paths */
    private function rejection(array $paths, int $savedCount): ?string
    {
        if ($savedCount + count($paths) > CarPhoto::MAX_PER_CAR) {
            return 'Cada carro pode ter no máximo '.CarPhoto::MAX_PER_CAR.' fotos.';
        }

        foreach ($paths as $path) {
            if (! $this->r2->exists($path)) {
                return 'Uma das fotos não chegou ao armazenamento. Tente de novo.';
            }

            if ($this->r2->size($path) > CarPhoto::MAX_SIZE) {
                return 'Cada foto deve ter no máximo 5 MB.';
            }
        }

        return null;
    }

    /** @param  list<string>  $paths */
    private function discard(array $paths): void
    {
        foreach ($paths as $path) {
            $this->r2->delete($path);
        }
    }
}
