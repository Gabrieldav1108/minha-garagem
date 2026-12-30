<?php

namespace App\Repositories;

use App\Models\Car;
use App\Models\Item;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use PDOException;

class ItemRepository
{
    /** @return Collection<int, Item> */
    public function listByPriority(Car $car): Collection
    {
        try {
            return DB::transaction(fn () => $car->items()->orderBy('priority')->orderBy('id')->get());
        } catch (PDOException $e) {
            throw new RepositoryException('Não foi possível carregar os itens.', previous: $e);
        }
    }

    /** @param  array<string, mixed>  $attributes */
    public function create(Car $car, array $attributes): Item
    {
        try {
            return DB::transaction(fn () => $car->items()->create($attributes));
        } catch (PDOException $e) {
            throw new RepositoryException('Não foi possível salvar o item. Tente de novo.', previous: $e);
        }
    }

    /** @param  array<string, mixed>  $attributes */
    public function update(Item $item, array $attributes): void
    {
        try {
            DB::transaction(fn () => $item->update($attributes));
        } catch (PDOException $e) {
            throw new RepositoryException('Não foi possível atualizar o item. Tente de novo.', previous: $e);
        }
    }

    public function delete(Item $item): void
    {
        try {
            DB::transaction(fn () => $item->delete());
        } catch (PDOException $e) {
            throw new RepositoryException('Não foi possível remover o item. Tente de novo.', previous: $e);
        }
    }
}
