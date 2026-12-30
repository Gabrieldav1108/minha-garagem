<?php

namespace App\Http\Resources;

use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Car
 */
class CarResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'brand' => $this->brand,
            'model' => $this->model,
            'year' => $this->model_year === Car::ZERO_KM_YEAR ? 'Zero km' : (string) $this->model_year,
            'fuel' => $this->fuel,
            'nickname' => $this->nickname,
            'plate' => $this->plate,
            'color' => $this->color,
            'mileage' => $this->mileage,
            // O trecho do caminho muda a cada foto nova e evita a imagem antiga do cache.
            'photo_url' => $this->photo_path
                ? route('cars.photo.show', ['car' => $this->id, 'v' => substr(md5($this->photo_path), 0, 8)], false)
                : null,
        ];
    }
}
