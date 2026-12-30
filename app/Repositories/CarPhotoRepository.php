<?php

namespace App\Repositories;

use App\Models\Car;
use App\Models\CarPhoto;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use PDOException;

class CarPhotoRepository
{
    /** @return Collection<int, CarPhoto> */
    public function listByCar(Car $car): Collection
    {
        try {
            return DB::transaction(fn () => $car->photos()->get());
        } catch (PDOException $e) {
            throw new RepositoryException('Não foi possível carregar as fotos.', previous: $e);
        }
    }

    /** @param  list<string>  $paths */
    public function createMany(Car $car, array $paths): void
    {
        try {
            DB::transaction(fn () => $car->photos()->createMany(
                array_map(fn (string $path) => ['path' => $path], $paths),
            ));
        } catch (PDOException $e) {
            throw new RepositoryException('Não foi possível salvar as fotos. Tente de novo.', previous: $e);
        }
    }

    public function delete(CarPhoto $photo): void
    {
        try {
            DB::transaction(fn () => $photo->delete());
        } catch (PDOException $e) {
            throw new RepositoryException('Não foi possível remover a foto. Tente de novo.', previous: $e);
        }
    }
}
