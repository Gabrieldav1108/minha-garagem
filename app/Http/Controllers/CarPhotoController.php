<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CarPhotoController extends Controller
{
    public function __invoke(Car $car): StreamedResponse
    {
        abort_unless($car->photo_path !== null && Storage::exists($car->photo_path), 404);

        return Storage::response($car->photo_path, headers: [
            'Cache-Control' => 'private, max-age=604800',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
