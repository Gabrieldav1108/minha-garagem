<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Repositories\CarRepository;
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
        private readonly CarRepository $cars,
        private readonly R2Service $r2,
    ) {}

    public function show(Car $car): RedirectResponse
    {
        abort_if($car->photo_path === null, 404);

        return redirect()->away($this->r2->viewUrl($car->photo_path, self::CONTENT_TYPE), headers: [
            'Cache-Control' => 'private, max-age='.(R2Service::VIEW_URL_MINUTES - 1) * 60,
        ]);
    }

    public function upload(Request $request, Car $car): JsonResponse
    {
        $request->validate(
            ['size' => ['required', 'integer', 'min:1', 'max:'.Car::PHOTO_MAX_SIZE]],
            ['size.max' => 'A foto deve ter no máximo 5 MB.'],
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
        $path = $request->validate([
            'path' => ['required', 'string', "regex:#^cars/{$car->id}/[0-9a-z]{26}\.jpg$#D"],
        ])['path'];

        $oldPhoto = $car->photo_path;

        if ($path === $oldPhoto) {
            return to_route('cars.show', $car);
        }

        if (! $this->r2->exists($path)) {
            throw ValidationException::withMessages(['path' => 'A foto ainda não chegou ao armazenamento.']);
        }

        if ($this->r2->size($path) > Car::PHOTO_MAX_SIZE) {
            $this->r2->delete($path);

            throw ValidationException::withMessages(['path' => 'A foto deve ter no máximo 5 MB.']);
        }

        try {
            $this->cars->update($car, ['photo_path' => $path]);
        } catch (RepositoryException $e) {
            $this->r2->delete($path);

            throw $e;
        }

        if ($oldPhoto) {
            $this->r2->delete($oldPhoto);
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Foto salva.']);

        return to_route('cars.show', $car);
    }

    public function destroy(Car $car): RedirectResponse
    {
        $photo = $car->photo_path;

        $this->cars->update($car, ['photo_path' => null]);

        if ($photo) {
            $this->r2->delete($photo);
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Foto removida.']);

        return to_route('cars.show', $car);
    }
}
