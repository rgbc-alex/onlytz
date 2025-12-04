<?php

namespace Tests\Feature\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;
use App\Models\User;
use App\Models\Position;
use App\Models\ComfortCategory;
use App\Models\Car;
use App\Models\Booking;
use App\Models\Driver;
use Carbon\Carbon;
use Laravel\Sanctum\Sanctum;

class CarAvailabilityApiTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    private $user;
    private $position;
    private $allowedCategory;
    private $disallowedCategory;
    private $allowedCar;
    private $disallowedCar;

    protected function setUp(): void
    {
        parent::setUp();

        // Создаем категории
        $this->allowedCategory = ComfortCategory::factory()->create(['name' => 'Бизнес']);
        $this->disallowedCategory = ComfortCategory::factory()->create(['name' => 'Эконом']);

        // Создаем должность и привязываем к ней разрешенную категорию
        $this->position = Position::factory()->create();
        $this->position->comfortCategories()->attach($this->allowedCategory);

        // Создаем пользователя
        $this->user = User::factory()->for($this->position)->create();

        // Создаем автомобили
        $this->allowedCar = Car::factory()->create([
            'model' => 'Toyota Camry',
            'comfort_category_id' => $this->allowedCategory->id,
        ]);

        $this->disallowedCar = Car::factory()->create([
            'comfort_category_id' => $this->disallowedCategory->id,
        ]);

        // Аутентифицируем пользователя для тестов
        Sanctum::actingAs($this->user);
    }

    #[Test] public function authenticated_user_can_get_available_cars()
    {
        $response = $this->getJson('/api/cars/available?start_time=2025-12-10T10:00:00&end_time=2025-12-10T12:00:00');

        $response->assertStatus(200)
                 ->assertJsonCount(1)
                 ->assertJsonFragment(['id' => $this->allowedCar->id]);
    }

    #[Test] public function user_sees_only_cars_in_allowed_comfort_categories()
    {
        $response = $this->getJson('/api/cars/available?start_time=2025-12-10T10:00:00&end_time=2025-12-10T12:00:00');

        $response->assertStatus(200)
                 ->assertJsonFragment(['id' => $this->allowedCar->id])
                 ->assertJsonMissing(['id' => $this->disallowedCar->id]);
    }

    #[Test] public function booked_car_is_not_in_available_list()
    {
        // Бронируем разрешенный автомобиль на пересекающееся время
        Booking::factory()->create([
            'car_id' => $this->allowedCar->id,
            'user_id' => $this->user->id,
            'start_time' => Carbon::parse('2025-12-10T09:00:00'),
            'end_time' => Carbon::parse('2025-12-10T11:00:00'),
        ]);

        $response = $this->getJson('/api/cars/available?start_time=2025-12-10T10:00:00&end_time=2025-12-10T12:00:00');

        $response->assertStatus(200)
                 ->assertJsonCount(0)
                 ->assertJsonMissing(['id' => $this->allowedCar->id]);
    }

    #[Test] public function can_filter_available_cars_by_model()
    {
        $anotherCar = Car::factory()->create([
            'model' => 'Lada Granta',
            'comfort_category_id' => $this->allowedCategory->id
        ]);

        $response = $this->getJson('/api/cars/available?start_time=2025-12-10T10:00:00&end_time=2025-12-10T12:00:00&model=Camry');

        $response->assertStatus(200)
                 ->assertJsonCount(1)
                 ->assertJsonFragment(['model' => $this->allowedCar->model])
                 ->assertJsonMissing(['model' => $anotherCar->model]);
    }

    #[Test] public function can_filter_available_cars_by_comfort_category()
    {
        $premiumCategory = ComfortCategory::factory()->create(['name' => 'Премиум']);
        $this->position->comfortCategories()->attach($premiumCategory);
        $premiumCar = Car::factory()->create(['comfort_category_id' => $premiumCategory->id]);

        $response = $this->getJson('/api/cars/available?start_time=2025-12-10T10:00:00&end_time=2025-12-10T12:00:00&comfort_category_id=' . $this->allowedCategory->id);

        $response->assertStatus(200)
                 ->assertJsonCount(1)
                 ->assertJsonFragment(['id' => $this->allowedCar->id])
                 ->assertJsonMissing(['id' => $premiumCar->id]);
    }

    #[Test] public function returns_validation_error_if_time_is_not_provided()
    {
        $this->getJson('/api/cars/available')
            ->assertStatus(422)
            ->assertJsonValidationErrors(['start_time', 'end_time']);
    }
}
