<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\CarPhoto;
use App\Models\Item;
use App\Models\User;
use App\Services\R2Service;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Factory;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class CarTest extends TestCase
{
    use RefreshDatabase;

    private const CODES = ['brand' => '26', 'model' => '8452', 'year' => '2019-5'];

    private function fakeFipe(string $price = 'R$ 66.369,00'): void
    {
        Http::preventStrayRequests();
        Http::fake([
            '*/cars/brands' => Http::response([['code' => '26', 'name' => 'Hyundai'], ['code' => '6', 'name' => 'Audi']]),
            '*/brands/26/models' => Http::response([['code' => '8452', 'name' => 'HB20 1 Million']]),
            '*/models/8452/years' => Http::response([['code' => '32000-5', 'name' => '32000 Flex'], ['code' => '2019-5', 'name' => '2019 Flex']]),
            '*/years/2019-5' => Http::response([
                'price' => $price, 'brand' => 'Hyundai', 'model' => 'HB20 1 Million', 'modelYear' => 2019,
                'fuel' => 'Flex', 'codeFipe' => '015158-0', 'referenceMonth' => 'dezembro de 2026',
            ]),
        ]);
    }

    public function test_guests_cannot_see_anything(): void
    {
        foreach ([route('garage'), route('cars.search'), route('cars.show', Car::factory()->create())] as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }

    public function test_search_walks_through_brand_model_and_year(): void
    {
        $this->fakeFipe();

        $this->actingAs(User::factory()->create())
            ->get(route('cars.search', self::CODES))
            ->assertInertia(fn (Assert $page) => $page
                ->component('cars/search')
                ->where('brands.0.name', 'Audi')
                ->where('years.0.name', 'Zero km Flex')
                ->where('vehicle.price', 'R$ 66.369,00')
                ->where('fipeError', null));
    }

    public function test_search_explains_api_failures_and_does_not_cache_them(): void
    {
        Http::fakeSequence()->push([], 429)->push([['code' => '26', 'name' => 'Hyundai']]);
        $this->actingAs(User::factory()->create());

        $this->get(route('cars.search'))->assertInertia(fn (Assert $page) => $page
            ->where('fipeError', fn (string $error) => str_contains($error, 'limite diário')));
        $this->get(route('cars.search'))->assertInertia(fn (Assert $page) => $page
            ->where('fipeError', null)->has('brands', 1));
    }

    public function test_codes_cannot_change_the_api_url(): void
    {
        $this->fakeFipe();

        $this->actingAs(User::factory()->create())
            ->post(route('cars.store'), ['brand' => '../x', 'model' => '1', 'year' => '1'])
            ->assertSessionHasErrors('year');

        Http::assertNothingSent();
        $this->assertDatabaseCount('cars', 0);
    }

    public function test_saves_a_car_for_the_logged_user(): void
    {
        $this->fakeFipe();
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('cars.store'), self::CODES)
            ->assertRedirect(route('cars.show', Car::sole()));

        $this->assertSame('HB20 1 Million', $user->cars()->sole()->model);
    }

    public function test_price_comes_from_the_api_and_follows_its_updates(): void
    {
        $car = Car::factory()->create();
        $this->actingAs($car->user);

        foreach (['R$ 66.369,00', 'R$ 65.000,00'] as $price) {
            Http::swap(new Factory);
            $this->fakeFipe($price);

            $this->get(route('cars.show', $car))->assertInertia(fn (Assert $page) => $page
                ->missing('fipe')
                ->loadDeferredProps(fn (Assert $page) => $page->where('fipe.vehicle.price', $price)));

            $this->travel(61)->minutes();
        }
    }

    public function test_car_page_works_when_fipe_is_down(): void
    {
        Http::fake(['*' => Http::response([], 500)]);
        $car = Car::factory()->create();

        $this->actingAs($car->user)->get(route('cars.show', $car))->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->loadDeferredProps(fn (Assert $page) => $page->where('fipe.vehicle', null)->has('fipe.error')));
    }

    public function test_updates_personal_data(): void
    {
        $car = Car::factory()->create();

        $this->actingAs($car->user)->patch(route('cars.update', $car), [
            'nickname' => 'Azulão', 'plate' => 'abc-1d23', 'color' => 'Azul', 'mileage' => '45000',
        ])->assertSessionHasNoErrors();

        $car->refresh();
        $this->assertSame(['Azulão', 'ABC1D23', 'Azul', 45000], [$car->nickname, $car->plate, $car->color, $car->mileage]);

        $this->patch(route('cars.update', $car), ['plate' => '123', 'mileage' => '-1'])
            ->assertSessionHasErrors(['plate', 'mileage']);
    }

    private function fakeBucket(): FilesystemAdapter
    {
        $disk = Storage::fake(R2Service::DISK);
        $disk->buildTemporaryUploadUrlsUsing(fn (string $path) => ['url' => "https://bucket.test/{$path}?envio", 'headers' => []]);
        $disk->buildTemporaryUrlsUsing(fn (string $path) => "https://bucket.test/{$path}?leitura");

        return $disk;
    }

    private function sendPhoto(Car $car, FilesystemAdapter $disk): string
    {
        $path = $this->postJson(route('cars.photos.upload', $car), ['size' => 5])->assertCreated()->json('path');
        $disk->put($path, 'bytes');

        return $path;
    }

    public function test_upload_url_is_signed_for_the_folder_of_the_car(): void
    {
        $this->fakeBucket();
        $car = Car::factory()->create();

        $response = $this->actingAs($car->user)->postJson(route('cars.photos.upload', $car), ['size' => 5])->assertCreated();

        $this->assertStringStartsWith("cars/{$car->id}/", $response->json('path'));
        $response->assertJson(['url' => "https://bucket.test/{$response->json('path')}?envio", 'headers' => ['Content-Type' => 'image/jpeg']]);
        $this->assertDatabaseCount('car_photos', 0);
    }

    public function test_adds_many_photos_and_lists_them_in_order(): void
    {
        $disk = $this->fakeBucket();
        $car = Car::factory()->create();
        $this->actingAs($car->user);

        $paths = [$this->sendPhoto($car, $disk), $this->sendPhoto($car, $disk)];
        $this->post(route('cars.photos.store', $car), ['paths' => $paths])->assertSessionHasNoErrors();
        $paths[] = $this->sendPhoto($car, $disk);
        $this->post(route('cars.photos.store', $car), ['paths' => [$paths[2]]])->assertSessionHasNoErrors();

        $photos = $car->photos()->get();
        $this->assertSame($paths, $photos->pluck('path')->all());

        $this->get(route('cars.show', $car))->assertInertia(fn (Assert $page) => $page
            ->has('photos', 3)
            ->where('photos.0.url', route('cars.photos.show', [$car, $photos[0]], false)));
        $this->get(route('garage'))->assertInertia(fn (Assert $page) => $page->has('cars.0.photos', 3));
        $this->get(route('cars.photos.show', [$car, $photos[1]]))->assertRedirect("https://bucket.test/{$paths[1]}?leitura");
    }

    public function test_confirming_a_saved_photo_again_keeps_it(): void
    {
        $disk = $this->fakeBucket();
        $car = Car::factory()->create();
        $this->actingAs($car->user);
        $path = $this->sendPhoto($car, $disk);

        $this->post(route('cars.photos.store', $car), ['paths' => [$path]])->assertSessionHasNoErrors();
        $this->post(route('cars.photos.store', $car), ['paths' => [$path]])->assertSessionHasNoErrors();

        $this->assertDatabaseCount('car_photos', 1);
        $disk->assertExists($path);
    }

    public function test_removes_only_the_chosen_photo(): void
    {
        $disk = $this->fakeBucket();
        $car = Car::factory()->create();
        [$removed, $kept] = CarPhoto::factory()->count(2)->for($car)->create();
        $disk->put($removed->path, 'bytes');
        $disk->put($kept->path, 'bytes');

        $this->actingAs($car->user)->delete(route('cars.photos.destroy', [$car, $removed]))->assertRedirect(route('cars.show', $car));

        $this->assertModelMissing($removed);
        $this->assertModelExists($kept);
        $disk->assertMissing($removed->path);
        $disk->assertExists($kept->path);
    }

    public function test_photos_are_isolated_by_user_and_by_car(): void
    {
        $disk = $this->fakeBucket();
        $photo = CarPhoto::factory()->create();
        $disk->put($photo->path, 'bytes');
        $ownCar = Car::factory()->create();
        $this->actingAs($ownCar->user);

        foreach ([$photo->car, $ownCar] as $car) {
            $this->get(route('cars.photos.show', [$car, $photo]))->assertNotFound();
            $this->delete(route('cars.photos.destroy', [$car, $photo]))->assertNotFound();
        }
        $this->postJson(route('cars.photos.upload', $photo->car), ['size' => 5])->assertNotFound();
        $this->post(route('cars.photos.store', $photo->car), ['paths' => [$photo->path]])->assertNotFound();
        $this->post(route('cars.photos.store', $ownCar), ['paths' => [$photo->path]])->assertSessionHasErrors('paths.0');

        $this->assertModelExists($photo);
        $disk->assertExists($photo->path);
    }

    public function test_photos_must_be_in_the_bucket(): void
    {
        $disk = $this->fakeBucket();
        $car = Car::factory()->create();
        $this->actingAs($car->user);
        $sent = $this->sendPhoto($car, $disk);

        $this->post(route('cars.photos.store', $car), ['paths' => [$sent, "cars/{$car->id}/".str_repeat('a', 26).'.jpg']])
            ->assertSessionHasErrors('paths');

        $this->assertDatabaseCount('car_photos', 0);
        $this->assertSame([], $disk->allFiles());
    }

    public function test_rejects_photos_that_are_too_big(): void
    {
        $disk = $this->fakeBucket();
        $car = Car::factory()->create();
        $this->actingAs($car->user);

        $this->postJson(route('cars.photos.upload', $car), ['size' => CarPhoto::MAX_SIZE + 1])->assertJsonValidationErrors('size');

        $path = $this->sendPhoto($car, $disk);
        $disk->put($path, str_repeat('a', CarPhoto::MAX_SIZE + 1));
        $this->post(route('cars.photos.store', $car), ['paths' => [$path]])->assertSessionHasErrors('paths');

        $disk->assertMissing($path);
        $this->assertDatabaseCount('car_photos', 0);
    }

    public function test_limits_the_number_of_photos(): void
    {
        $disk = $this->fakeBucket();
        $car = Car::factory()->create();
        CarPhoto::factory()->count(CarPhoto::MAX_PER_CAR)->for($car)->create();
        $this->actingAs($car->user);
        $path = $this->sendPhoto($car, $disk);

        $this->post(route('cars.photos.store', $car), ['paths' => [$path]])->assertSessionHasErrors('paths');

        $this->assertDatabaseCount('car_photos', CarPhoto::MAX_PER_CAR);
        $disk->assertMissing($path);
    }

    public function test_users_only_reach_their_own_cars(): void
    {
        $car = Car::factory()->create();
        $this->actingAs(User::factory()->create());

        $this->get(route('garage'))->assertInertia(fn (Assert $page) => $page->has('cars', 0));
        $this->get(route('cars.show', $car))->assertNotFound();
        $this->patch(route('cars.update', $car), ['nickname' => 'x'])->assertNotFound();
        $this->delete(route('cars.destroy', $car))->assertNotFound();
        $this->assertModelExists($car);
    }

    public function test_deleting_the_account_removes_cars_items_and_photos(): void
    {
        $disk = $this->fakeBucket();
        $disk->put('cars/1/a.jpg', 'bytes');
        $car = Car::factory()->has(CarPhoto::factory()->state(['path' => 'cars/1/a.jpg']), 'photos')->create();
        Item::factory()->for($car)->create();

        $this->actingAs($car->user)->delete(route('profile.destroy'), ['password' => 'password'])->assertSessionHasNoErrors();

        $this->assertDatabaseCount('cars', 0);
        $this->assertDatabaseCount('items', 0);
        $this->assertDatabaseCount('car_photos', 0);
        $disk->assertMissing('cars/1/a.jpg');
    }
}
