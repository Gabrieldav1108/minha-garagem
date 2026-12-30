<?php

namespace App\Http\Resources;

use App\Models\CarPhoto;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin CarPhoto
 */
class CarPhotoResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'url' => route('cars.photos.show', ['car' => $this->car_id, 'photo' => $this->id], false),
        ];
    }
}
