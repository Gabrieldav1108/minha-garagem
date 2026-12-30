<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\Item;
use App\Models\User;
use App\Repositories\CarRepository;
use App\Repositories\RepositoryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use PDOException;
use Tests\TestCase;

class RepositoryFailureTest extends TestCase
{
    use RefreshDatabase;

    public function test_failed_write_is_rolled_back_and_explained_to_the_user(): void
    {
        $item = Item::factory()->create();
        Item::deleted(fn () => throw new PDOException('falha simulada'));

        $this->actingAs($item->car->user)
            ->from(route('cars.show', $item->car))
            ->delete(route('cars.items.destroy', [$item->car, $item]))
            ->assertRedirect(route('cars.show', $item->car))
            ->assertInertiaFlash('toast.type', 'error')
            ->assertInertiaFlash('toast.message', 'Não foi possível remover o item. Tente de novo.');

        $this->assertModelExists($item);
    }

    public function test_failed_read_returns_a_server_error(): void
    {
        $user = User::factory()->create();
        Schema::drop('items');
        Schema::drop('cars');

        $this->actingAs($user)->get(route('garage'))->assertServerError();
    }

    public function test_original_error_is_preserved(): void
    {
        $car = Car::factory()->create();
        $error = new PDOException('falha simulada');
        Car::updated(fn () => throw $error);

        try {
            app(CarRepository::class)->update($car, ['nickname' => 'x']);
            $this->fail('Deveria lançar RepositoryException.');
        } catch (RepositoryException $e) {
            $this->assertSame($error, $e->getPrevious());
        }
    }

    public function test_failed_update_keeps_the_old_photo_and_discards_the_new_one(): void
    {
        Storage::fake();
        $old = UploadedFile::fake()->image('a.jpg')->store('cars');
        $car = Car::factory()->create(['photo_path' => $old]);
        Car::updated(fn () => throw new PDOException('falha simulada'));

        $this->actingAs($car->user)
            ->patch(route('cars.update', $car), ['photo' => UploadedFile::fake()->image('b.jpg')])
            ->assertInertiaFlash('toast.type', 'error');

        $this->assertSame($old, $car->refresh()->photo_path);
        $this->assertSame([$old], Storage::allFiles());
    }

    public function test_failed_account_deletion_keeps_cars_and_photos(): void
    {
        Storage::fake();
        $car = Car::factory()->create(['photo_path' => UploadedFile::fake()->image('a.jpg')->store('cars')]);
        User::deleted(fn () => throw new PDOException('falha simulada'));

        $this->actingAs($car->user)->delete(route('profile.destroy'), ['password' => 'password']);

        $this->assertModelExists($car->user);
        $this->assertModelExists($car);
        Storage::assertExists($car->photo_path);
    }
}
