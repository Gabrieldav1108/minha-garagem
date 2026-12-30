<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use PDOException;

class UserRepository
{
    /** @param  array<string, mixed>  $attributes */
    public function create(array $attributes): User
    {
        try {
            return DB::transaction(fn () => User::create($attributes));
        } catch (PDOException $e) {
            throw new RepositoryException('Não foi possível criar a conta. Tente de novo.', previous: $e);
        }
    }

    /** @param  array<string, mixed>  $attributes */
    public function updateProfile(User $user, array $attributes): void
    {
        try {
            DB::transaction(function () use ($user, $attributes): void {
                $user->fill($attributes);

                if ($user->isDirty('email')) {
                    $user->email_verified_at = null;
                }

                $user->save();
            });
        } catch (PDOException $e) {
            throw new RepositoryException('Não foi possível atualizar o perfil. Tente de novo.', previous: $e);
        }
    }

    public function updatePassword(User $user, string $password): void
    {
        try {
            DB::transaction(fn () => $user->update(['password' => $password]));
        } catch (PDOException $e) {
            throw new RepositoryException('Não foi possível atualizar a senha. Tente de novo.', previous: $e);
        }
    }

    public function delete(User $user): void
    {
        try {
            DB::transaction(fn () => $user->delete());
        } catch (PDOException $e) {
            throw new RepositoryException('Não foi possível excluir a conta. Tente de novo.', previous: $e);
        }
    }
}
