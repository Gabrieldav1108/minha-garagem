<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\Item;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ItemTest extends TestCase
{
    use RefreshDatabase;

    private const DATA = [
        'name' => 'Jogo de pneus', 'category' => 'wheels', 'priority' => 1, 'quantity' => 4,
        'estimated_price' => '450,50', 'url' => 'https://loja.test/pneu', 'notes' => '185/60 R15',
    ];

    public function test_creates_and_updates_an_item(): void
    {
        $car = Car::factory()->create();
        $this->actingAs($car->user);

        $this->post(route('cars.items.store', $car), self::DATA)->assertRedirect(route('cars.show', $car));
        $item = $car->items()->sole();
        $this->assertSame([45050, 4], [$item->estimated_price_cents, $item->quantity]);

        $this->patch(route('cars.items.update', [$car, $item]), ['name' => 'Pneus', 'estimated_price' => null] + self::DATA)
            ->assertSessionHasNoErrors();
        $this->assertSame(['Pneus', null], [$item->refresh()->name, $item->estimated_price_cents]);
    }

    public function test_validates_an_item(): void
    {
        $car = Car::factory()->create();

        $this->actingAs($car->user)->post(route('cars.items.store', $car), [
            'name' => '', 'category' => 'x', 'priority' => 9, 'quantity' => 0,
            'estimated_price' => 'caro', 'url' => 'javascript:alert(1)',
        ])->assertSessionHasErrors(['name', 'category', 'priority', 'quantity', 'estimated_price', 'url']);
    }

    public function test_registers_and_undoes_a_purchase(): void
    {
        $item = Item::factory()->create();
        $route = [$item->car, $item];
        $this->actingAs($item->car->user);

        $this->post(route('cars.items.purchase.store', $route), [])->assertSessionHasErrors('paid_price');
        $this->post(route('cars.items.purchase.store', $route), ['paid_price' => '89,90'])->assertSessionHasNoErrors();
        $this->assertSame(8990, $item->refresh()->paid_price_cents);
        $this->assertNotNull($item->purchased_at);
        $this->assertSame(10000, $item->estimated_price_cents);

        $this->delete(route('cars.items.purchase.destroy', $route));
        $this->assertNull($item->refresh()->purchased_at);
        $this->assertNull($item->paid_price_cents);
    }

    public function test_lists_by_priority(): void
    {
        $car = Car::factory()->create();
        Item::factory()->for($car)->create(['priority' => 3, 'name' => 'depois']);
        Item::factory()->for($car)->create(['priority' => 1, 'name' => 'antes']);

        $this->actingAs($car->user)->get(route('cars.show', $car))
            ->assertInertia(fn (Assert $page) => $page->where('items.0.name', 'antes')->where('items.1.name', 'depois'));
    }

    public function test_items_are_isolated_by_user_and_by_car(): void
    {
        $item = Item::factory()->create();
        $ownCar = Car::factory()->create();

        $this->actingAs($ownCar->user);
        $this->delete(route('cars.items.destroy', [$item->car, $item]))->assertNotFound();
        $this->delete(route('cars.items.destroy', [$ownCar, $item]))->assertNotFound();
        $this->post(route('cars.items.store', $item->car), self::DATA)->assertNotFound();
        $this->assertModelExists($item);

        $this->actingAs($item->car->user)->delete(route('cars.items.destroy', [$item->car, $item]));
        $this->assertModelMissing($item);
    }
}
