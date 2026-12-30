<?php

namespace App\Repositories;

use App\Models\Car;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use PDOException;

class CarRepository
{
    /** @return Collection<int, Car> */
    public function listForGarage(User $user): Collection
    {
        try {
            return DB::transaction(fn () => $user->cars()->with(['items', 'photos'])->latest('id')->get());
        } catch (PDOException $e) {
            throw new RepositoryException('Não foi possível carregar a garagem.', previous: $e);
        }
    }

    /** @param  array<string, mixed>  $attributes */
    public function create(User $user, array $attributes): Car
    {
        try {
            return DB::transaction(fn () => $user->cars()->create($attributes));
        } catch (PDOException $e) {
            throw new RepositoryException('Não foi possível salvar o carro. Tente de novo.', previous: $e);
        }
    }

    /** @param  array<string, mixed>  $attributes */
    public function update(Car $car, array $attributes): void
    {
        try {
            DB::transaction(fn () => $car->update($attributes));
        } catch (PDOException $e) {
            throw new RepositoryException('Não foi possível atualizar o carro. Tente de novo.', previous: $e);
        }
    }

    public function delete(Car $car): void
    {
        try {
            DB::transaction(fn () => $car->delete());
        } catch (PDOException $e) {
            throw new RepositoryException('Não foi possível remover o carro. Tente de novo.', previous: $e);
        }
    }
}
