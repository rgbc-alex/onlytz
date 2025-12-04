<?php

namespace Tests\Feature\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;
use App\Models\User;
use App\Models\Position;
use App\Models\ComfortCategory;
use Carbon\Carbon;
use Laravel\Sanctum\Sanctum; // Добавлено для возможного использования, хотя не будет actingAs

class UnauthenticatedCarAvailabilityApiTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    // В этом тесте мы не будем вызывать Sanctum::actingAs() в setUp(),
    // чтобы убедиться, что запрос действительно не аутентифицирован.

    protected function setUp(): void
    {
        parent::setUp();
        // Убеждаемся, что база данных очищена и мигрирована для каждого теста
        // Для этого теста не нужна предустановленная аутентификация
        // но нам нужны некоторые данные, чтобы не получить 500 ошибок из-за отсутствия данных.

        // Создаем категории
        ComfortCategory::factory()->create(['name' => 'Бизнес']);
        ComfortCategory::factory()->create(['name' => 'Эконом']);

        // Создаем должность
        Position::factory()->create();

        // Создаем пользователя (без привязки к должности для этого теста, чтобы избежать ошибок)
        User::factory()->create();
    }

    #[Test] public function unauthenticated_user_cannot_get_available_cars()
    {
        $this->getJson('/api/cars/available?start_time=2025-12-10T10:00:00&end_time=2025-12-10T12:00:00')
            ->assertStatus(401);
    }
}
