<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Meal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RestaurantPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_homepage_shows_empty_message_and_auth_links_for_guests(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('No meals are currently available.');
        $response->assertSee('Login');
        $response->assertSee('Register');
        $response->assertDontSee('Dashboard');
    }

    public function test_unauthenticated_users_are_redirected_from_protected_routes(): void
    {
        $this->get('/categories')->assertRedirect('/login');
        $this->post('/categories', ['name' => 'Drinks'])->assertRedirect('/login');
        $this->get('/meals')->assertRedirect('/login');
        $this->post('/meals', ['category_id' => 1, 'name' => 'Tea', 'price' => 5])->assertRedirect('/login');
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_authenticated_user_can_manage_categories_and_meals_and_view_public_menu(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // Add categories
        $this->post('/categories', ['name' => 'Main Dishes'])->assertRedirect('/categories');
        $this->post('/categories', ['name' => 'Drinks'])->assertRedirect('/categories');

        $mainDishes = Category::where('name', 'Main Dishes')->firstOrFail();
        $drinks = Category::where('name', 'Drinks')->firstOrFail();

        // Validation check: non-existent category rejected
        $this->post('/meals', [
            'category_id' => 9999,
            'name' => 'Invalid Meal',
            'price' => 10,
        ])->assertSessionHasErrors('category_id');

        // Add meals
        $this->post('/meals', [
            'category_id' => $mainDishes->id,
            'name' => 'Grilled Chicken',
            'price' => 12.50,
        ])->assertRedirect('/meals');

        $this->post('/meals', [
            'category_id' => $drinks->id,
            'name' => 'Fresh Orange Juice',
            'price' => 4.00,
        ])->assertRedirect('/meals');

        // Public menu displays meals, categories, prices, and Dashboard link for logged-in user
        $homeResponse = $this->get('/');
        $homeResponse->assertOk();
        $homeResponse->assertSee('Dashboard');
        $homeResponse->assertSee('Grilled Chicken');
        $homeResponse->assertSee('Main Dishes');
        $homeResponse->assertSee('$12.50');
        $homeResponse->assertSee('Fresh Orange Juice');
        $homeResponse->assertSee('Drinks');
        $homeResponse->assertSee('$4.00');

        // Admin pages display created data
        $this->get('/dashboard')->assertOk()->assertSee('Manage Categories')->assertSee('Manage Meals');
        $this->get('/categories')->assertOk()->assertSee('Main Dishes')->assertSee('Drinks');
        $this->get('/meals')->assertOk()->assertSee('Grilled Chicken')->assertSee('Fresh Orange Juice');

        // Delete a meal
        $orangeJuice = Meal::where('name', 'Fresh Orange Juice')->firstOrFail();
        $this->delete("/meals/{$orangeJuice->id}")->assertRedirect('/meals');
        $this->assertDatabaseMissing('meals', ['id' => $orangeJuice->id]);

        // Delete a category cascades to its related meals
        $this->delete("/categories/{$mainDishes->id}")->assertRedirect('/categories');
        $this->assertDatabaseMissing('categories', ['id' => $mainDishes->id]);
        $this->assertDatabaseMissing('meals', ['name' => 'Grilled Chicken']);

        // Log out and confirm protected pages require authentication again
        $this->post('/logout')->assertRedirect('/');
        $this->get('/categories')->assertRedirect('/login');
        $this->get('/meals')->assertRedirect('/login');
    }

    public function test_category_name_is_required(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/categories', ['name' => ''])
            ->assertSessionHasErrors('name');
    }
}
